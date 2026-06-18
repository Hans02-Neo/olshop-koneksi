<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $sessionKey = 'shopping_cart';

    public function getCart()
    {
        return Session::get($this->sessionKey, []);
    }

    public function add($productId, $quantity = 1)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity < $quantity) {
            throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersisa: {$product->stock_quantity}");
        }

        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($product->stock_quantity < $newQuantity) {
                throw new \Exception("Stok produk '{$product->name}' tidak mencukupi untuk penambahan ini. Tersisa: {$product->stock_quantity}");
            }
            $cart[$productId]['quantity'] = $newQuantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'weight_grams' => $product->weight_grams ?? 0,
                'image' => $product->getFirstMediaUrl('products'),
                'slug' => $product->slug,
            ];
        }

        Session::put($this->sessionKey, $cart);
        return $cart;
    }

    public function update($productId, $quantity)
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $product = Product::findOrFail($productId);
                if ($product->stock_quantity < $quantity) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersisa: {$product->stock_quantity}");
                }
                $cart[$productId]['quantity'] = $quantity;
            }
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }

    public function remove($productId)
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }

    public function clear()
    {
        Session::forget($this->sessionKey);
    }

    public function getTotal()
    {
        $cart = $this->getCart();
        return array_reduce($cart, function ($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    }

    public function getItemCount()
    {
        $cart = $this->getCart();
        return array_reduce($cart, function ($count, $item) {
            return $count + $item['quantity'];
        }, 0);
    }

    public function getTotalWeight()
    {
        $cart = $this->getCart();
        return array_reduce($cart, function ($weight, $item) {
            $itemWeight = $item['weight_grams'] ?? 0;
            return $weight + ($itemWeight * $item['quantity']);
        }, 0);
    }
}
