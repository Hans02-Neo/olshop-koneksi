<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Address;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EndToEndCheckoutTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Buat role admin jika belum ada
        Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    }

    public function test_end_to_end_checkout_to_shipped()
    {
        // 1. Setup User and Product
        $user = User::factory()->create();
        $address = Address::create([
            'user_id' => $user->id,
            'recipient_name' => 'John Doe',
            'phone' => '081234567890',
            'province' => 'Jawa Tengah',
            'city' => 'Semarang',
            'district' => 'Semarang Tengah',
            'subdistrict' => 'Pendrikan Kidul',
            'postal_code' => '50131',
            'address_line' => 'Jl. Pemuda No. 123',
            'is_default' => true,
        ]);

        $category = \App\Models\Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'sku' => 'TEST-001',
            'price' => 50000,
            'stock_quantity' => 10,
            'weight_grams' => 500,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        // 2. Add product to cart
        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // 3. Process Checkout
        $response = $this->post(route('checkout.process'), [
            'address_id' => $address->id,
            'shipping_courier' => 'jne',
            'shipping_service' => 'REG',
            'shipping_cost' => 15000,
            'notes' => 'Tolong packing aman',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check order created
        $order = Order::where('user_id', $user->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(115000, $order->total_amount); // 50000 * 2 + 15000
        $this->assertCount(1, $order->items);
        
        // Stok belum berkurang
        $product->refresh();
        $this->assertEquals(10, $product->stock_quantity);

        // 4. Simulate Midtrans Webhook (Payment Success)
        // Set payment manually to simulate payment creation
        $payment = $order->payment()->create([
            'transaction_id' => $order->order_number . '-' . time(),
            'amount' => $order->total_amount,
            'status' => 'pending',
            'payment_type' => 'bank_transfer',
            'payment_method' => 'midtrans',
        ]);

        $serverKey = config('services.midtrans.server_key');
        $statusCode = '200';
        $grossAmount = number_format($order->total_amount, 2, '.', '');
        $signature = hash('sha512', $payment->transaction_id . $statusCode . $grossAmount . $serverKey);

        $response = $this->postJson(route('midtrans.webhook'), [
            'order_id' => $payment->transaction_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
        ]);

        $response->assertStatus(200);

        // Check order processing
        $order->refresh();
        $this->assertEquals('processing', $order->status);

        // Check stok berkurang
        $product->refresh();
        $this->assertEquals(8, $product->stock_quantity); // 10 - 2

        // 5. Admin updates status to shipped
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('slug', 'admin')->first());

        $this->actingAs($admin);
        
        $response = $this->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipped',
            'tracking_number' => 'RESI123456789',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('shipped', $order->status);

        $this->assertDatabaseHas('shipments', [
            'order_id' => $order->id,
            'tracking_number' => 'RESI123456789',
            'status' => 'shipped',
        ]);
    }
}
