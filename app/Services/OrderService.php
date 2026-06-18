<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function placeOrder(array $data)
    {
        $cart = $this->cartService->getCart();

        if (empty($cart)) {
            throw new \Exception('Keranjang belanja kosong.');
        }

        $total = $this->cartService->getTotal();

        return DB::transaction(function () use ($cart, $total, $data) {
            // Validasi stok sebelum membuat order
            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);
                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersisa: {$product->stock_quantity}");
                }
            }

            $shippingCost = $data['shipping_cost'] ?? 0;
            $grandTotal = $total + $shippingCost;

            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => 'ORD-' . strtoupper(Str::random(10)),
                'status'           => 'pending',
                'total_amount'     => $grandTotal,
                'shipping_address' => $data['shipping_address'],
                'notes'            => $data['notes'] ?? null,
            ]);

            // Buat record Shipment
            if (isset($data['shipping_courier']) && isset($data['shipping_service'])) {
                $order->shipment()->create([
                    'courier'       => $data['shipping_courier'],
                    'service'       => $data['shipping_service'],
                    'shipping_cost' => $shippingCost,
                    'status'        => 'pending',
                ]);
            }

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'         => $order->id,
                    'product_id'       => $item['id'],
                    'product_name'     => $item['name'],
                    'quantity'         => $item['quantity'],
                    'price'            => $item['price'],
                ]);
                // CATATAN: Stok TIDAK dikurangi di sini.
                // Stok dikurangi HANYA setelah payment dikonfirmasi (sesuai TDD & ERD).
            }

            $this->cartService->clear();

            return $order;
        });
    }
}
