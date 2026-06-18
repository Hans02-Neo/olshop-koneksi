<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function showConfirmation(Order $order)
    {
        Gate::authorize('view', $order);
        
        $snapToken = null;
        $isDummy = false;
        $errorMessage = null;

        try {
            // Get or create snap token
            $payment = $order->payment;
            
            if ($payment && $payment->snap_token) {
                $snapToken = $payment->snap_token;
            } else {
                $snapToken = $this->midtransService->getSnapToken($order);
            }
        } catch (\Exception $e) {
            $snapToken = 'DUMMY_SNAP_TOKEN';
            $isDummy = true;
            $errorMessage = $e->getMessage();
        }
        
        return view('shop.payment-confirmation', compact('order', 'snapToken', 'isDummy', 'errorMessage'));
    }

    public function simulatePayment(Order $order)
    {
        Gate::authorize('view', $order);
        
        // Cari atau buat objek pembayaran
        $payment = $order->payment()->firstOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'manual_transfer',
                'amount' => $order->total_amount,
                'status' => 'pending'
            ]
        );

        // Konfirmasi pembayaran via PaymentService
        app(\App\Services\PaymentService::class)->confirmPayment($payment);

        return redirect()->route('orders.show', $order)->with('success', 'Simulasi Pembayaran Berhasil! Pesanan sekarang diproses.');
    }
}
