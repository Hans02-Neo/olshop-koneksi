<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Payment;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $query = Payment::with('order.user')->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    public function confirm(Payment $payment)
    {
        $this->paymentService->confirmPayment($payment);
        return redirect()->back()->with('success', 'Payment confirmed successfully!');
    }

    public function reject(Payment $payment)
    {
        $this->paymentService->rejectPayment($payment);
        return redirect()->back()->with('success', 'Payment rejected.');
    }
}
