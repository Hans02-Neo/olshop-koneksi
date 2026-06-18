<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();
        
        Log::info('Midtrans Webhook Payload: ', $payload);

        $serverKey = config('services.midtrans.server_key');
        
        // Verifikasi Signature Key Midtrans
        $signatureKey = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey);

        if ($signatureKey !== $payload['signature_key']) {
            Log::warning('Midtrans Signature Key Mismatch');
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $transactionStatus = $payload['transaction_status'];
        $paymentType = $payload['payment_type'];
        $orderId = $payload['order_id'];
        $fraudStatus = $payload['fraud_status'] ?? null;

        // Cari payment berdasarkan transaction_id yang kita set (karena kita tambah suffix timestamp)
        $payment = Payment::where('transaction_id', $orderId)->first();

        if (!$payment) {
            Log::warning("Payment with transaction_id {$orderId} not found.");
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $order = $payment->order;

        DB::transaction(function () use ($payment, $order, $transactionStatus, $paymentType, $fraudStatus) {
            $payment->update([
                'payment_type' => $paymentType,
            ]);

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $payment->update(['status' => 'pending']);
                } else if ($fraudStatus == 'accept') {
                    $this->handleSuccessPayment($payment, $order);
                }
            } else if ($transactionStatus == 'settlement') {
                $this->handleSuccessPayment($payment, $order);
            } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                $payment->update(['status' => 'rejected']);
                $order->update(['status' => 'cancelled']);
                // Kirim notifikasi jika perlu
                // $order->user->notify(new \App\Notifications\OrderStatusChanged($order));
            } else if ($transactionStatus == 'pending') {
                $payment->update(['status' => 'pending']);
            }
        });

        return response()->json(['message' => 'Webhook handled successfully']);
    }

    protected function handleSuccessPayment(Payment $payment, Order $order)
    {
        // Cegah eksekusi berulang jika sudah confirmed
        if ($payment->status === 'confirmed') {
            return;
        }

        $payment->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        $order->update([
            'status' => 'processing',
            'paid_at' => now(),
        ]);

        // Auto-Stock Reduction
        foreach ($order->items as $item) {
            $product = Product::lockForUpdate()->find($item->product_id);
            if ($product) {
                if ($product->stock_quantity >= $item->quantity) {
                    $product->decrement('stock_quantity', $item->quantity);
                } else {
                    Log::error("Stok produk {$product->name} tidak cukup saat settlement order {$order->id}");
                }
            }
        }

        // Kirim notifikasi ke customer
        if (class_exists(\App\Notifications\OrderStatusChanged::class)) {
            $order->user->notify(new \App\Notifications\OrderStatusChanged($order));
        }
    }
}
