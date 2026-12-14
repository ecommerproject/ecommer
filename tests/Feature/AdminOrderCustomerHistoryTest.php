<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderCustomerHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_fetch_customer_current_and_previous_orders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $previous = Order::create([
            'order_number' => 'ORD-2026-1001',
            'customer_name' => 'Ny Net9',
            'customer_email' => 'netny2004@gmail.com',
            'customer_phone' => '071 450 4547',
            'shipping_address' => 'Phnom Penh',
            'total_amount' => 12.50,
            'payment_method' => 'Bakong KHQR',
            'payment_status' => 'paid',
            'order_status' => 'delivered',
            'items' => [
                ['name' => 'Vitamin C Serum', 'price' => 12.50, 'quantity' => 1],
            ],
        ]);

        $current = Order::create([
            'order_number' => 'ORD-2026-5426',
            'customer_name' => 'Ny Net9',
            'customer_email' => 'netny2004@gmail.com',
            'customer_phone' => '0714504547',
            'shipping_address' => 'Store Pickup',
            'total_amount' => 0.20,
            'payment_method' => 'ABA PAY (KHQR)',
            'payment_status' => 'pending',
            'order_status' => 'processing',
            'items' => [
                ['name' => 'Glow Hydrating Serum 30ml', 'price' => 0.20, 'quantity' => 1],
            ],
        ]);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.orders.customer-history', $current));

        $response->assertOk()
            ->assertJsonPath('customer.name', 'Ny Net9')
            ->assertJsonPath('summary.total_orders', 2)
            ->assertJsonPath('summary.paid_orders', 1)
            ->assertJsonPath('summary.total_spent', 12.5)
            ->assertJsonPath('current_order.order_number', 'ORD-2026-5426')
            ->assertJsonPath('previous_orders.0.order_number', 'ORD-2026-1001');
    }
}
