<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function getSnapToken(Order $order): string
    {
        // Gunakan suffix timestamp pada order_id agar mencegah duplicate order_id rejection di Midtrans saat uji coba
        $midtransOrderId = $order->order_number . '-' . time();
        
        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
            ],
        ];

        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => substr($item->product_name, 0, 50),
            ];
        }
        $params['item_details'] = $itemDetails;

        try {
            $snapToken = Snap::getSnapToken($params);
            
            // Simpan mapping antara midtrans order_id (yang dikirim) dengan pesanan kita
            // Ini mempermudah kita melacak transaksi saat webhook masuk
            $payment = $order->payment()->firstOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => 'midtrans',
                    'amount' => $order->total_amount,
                    'status' => 'pending'
                ]
            );
            
            $payment->update([
                'snap_token' => $snapToken,
                'transaction_id' => $midtransOrderId // Kita simpan order ID Midtrans di sini
            ]);
            
            return $snapToken;
        } catch (\Exception $e) {
            throw new \Exception('Gagal mendapatkan token pembayaran: ' . $e->getMessage());
        }
    }
}
