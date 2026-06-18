<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function uploadProof(Order $order, $file)
    {
        $path = $file->store('payments', 'public');

        return Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'manual_transfer',
                'status'         => 'pending',
                'amount'         => $order->total_amount,
                'proof_image'    => $path,
            ]
        );
    }

    public function confirmPayment(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment->update([
                'status'       => 'confirmed',
                'confirmed_at' => now(),
            ]);

            $order = $payment->order;
            $order->update([
                'status'  => 'processing',
                'paid_at' => now(),
            ]);

            // Kurangi stok HANYA setelah pembayaran dikonfirmasi (sesuai TDD & ERD)
            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    if ($product->stock_quantity < $item->quantity) {
                        throw new \Exception("Stok produk '{$product->name}' tidak mencukupi untuk pesanan ini. Sisa stok: {$product->stock_quantity}");
                    }
                    $product->decrement('stock_quantity', $item->quantity);
                }
            }

            // Kirim notifikasi ke customer
            $order->user->notify(new \App\Notifications\OrderStatusChanged($order));
        });

        return $payment->fresh();
    }

    public function rejectPayment(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);

        // Notifikasi ke customer bahwa pembayaran ditolak
        $payment->order->user->notify(new \App\Notifications\OrderStatusChanged($payment->order));

        return $payment;
    }
}
