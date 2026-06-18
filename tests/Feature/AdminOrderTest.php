<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Buat role admin jika belum ada
        Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    }

    public function test_admin_can_update_order_to_shipped_with_tracking_number()
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('slug', 'admin')->first());

        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-TEST-123',
            'status' => 'processing',
            'total_amount' => 50000,
            'shipping_address' => 'Test Address',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipped',
            'tracking_number' => 'RESI123456789',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
        ]);

        $this->assertDatabaseHas('shipments', [
            'order_id' => $order->id,
            'tracking_number' => 'RESI123456789',
            'status' => 'shipped',
        ]);
    }

    public function test_updating_to_shipped_fails_without_tracking_number()
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('slug', 'admin')->first());

        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-TEST-124',
            'status' => 'processing',
            'total_amount' => 50000,
            'shipping_address' => 'Test Address',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipped',
        ]);

        $response->assertSessionHasErrors('tracking_number');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing', // Should not change
        ]);
    }
}
