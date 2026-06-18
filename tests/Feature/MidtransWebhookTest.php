<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class MidtransWebhookTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock server key
        Config::set('services.midtrans.server_key', 'mock_server_key');
    }

    public function test_webhook_rejects_invalid_signature()
    {
        $payload = [
            'order_id' => 'ORDER-123-12345678',
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'signature_key' => 'invalid_signature_key',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
        ];

        $response = $this->postJson('/midtrans/webhook', $payload);

        $response->assertStatus(403);
        $response->assertJson(['message' => 'Invalid signature key']);
    }

    public function test_webhook_handles_settlement_and_reduces_stock()
    {
        $user = User::factory()->create();

        $category = \App\Models\Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'description' => 'Test Description',
            'price' => 10000,
            'stock_quantity' => 10,
            'weight_grams' => 1000,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORDER-123',
            'status' => 'pending',
            'total_amount' => 10000,
            'shipping_address' => 'Test Address',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Test Product',
            'price' => 10000,
            'quantity' => 2,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'ORDER-123-12345678',
            'payment_method' => 'midtrans',
            'status' => 'pending',
            'amount' => 10000,
        ]);

        $signatureKey = hash('sha512', 'ORDER-123-12345678' . '200' . '10000.00' . 'mock_server_key');

        $payload = [
            'order_id' => 'ORDER-123-12345678',
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'signature_key' => $signatureKey,
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
        ];

        $response = $this->postJson('/midtrans/webhook', $payload);
        $response->assertStatus(200);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'confirmed',
            'payment_type' => 'bank_transfer',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 8, // 10 - 2
        ]);
    }

    public function test_webhook_handles_cancel_status()
    {
        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORDER-124',
            'status' => 'pending',
            'total_amount' => 5000,
            'shipping_address' => 'Test Address',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'ORDER-124-12345678',
            'payment_method' => 'midtrans',
            'status' => 'pending',
            'amount' => 5000,
        ]);

        $signatureKey = hash('sha512', 'ORDER-124-12345678' . '200' . '5000.00' . 'mock_server_key');

        $payload = [
            'order_id' => 'ORDER-124-12345678',
            'status_code' => '200',
            'gross_amount' => '5000.00',
            'signature_key' => $signatureKey,
            'transaction_status' => 'cancel',
            'payment_type' => 'credit_card',
        ];

        $response = $this->postJson('/midtrans/webhook', $payload);
        $response->assertStatus(200);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'rejected',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);
    }
}
