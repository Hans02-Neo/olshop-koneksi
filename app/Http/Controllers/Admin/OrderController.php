<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.product.media']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'tracking_number' => 'required_if:status,shipped|nullable|string|max:255',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Jika status menjadi shipped, update resi pengiriman
        if ($request->status === 'shipped' && $request->filled('tracking_number')) {
            $order->shipment()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'tracking_number' => $request->tracking_number,
                    'status' => 'shipped',
                    'shipped_at' => now(),
                ]
            );
        }

        // Kembalikan stok jika pesanan dibatalkan setelah pembayaran dikonfirmasi
        if ($request->status === 'cancelled' && in_array($oldStatus, ['processing', 'shipped', 'completed'])) {
            foreach ($order->items as $item) {
                $product = \App\Models\Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock_quantity', $item->quantity);
                }
            }
        }

        $order->user->notify(new \App\Notifications\OrderStatusChanged($order));

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
}
