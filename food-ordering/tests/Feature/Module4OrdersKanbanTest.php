<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Tests\TestCase;

class Module4OrdersKanbanTest extends TestCase
{
    public function test_guest_is_redirected_from_order_and_kanban_routes(): void
    {
        $this->get('/my-orders')->assertRedirect(route('login'));
        $this->get('/admin/orders')->assertRedirect(route('login'));
        $this->get('/admin/orders/kanban')->assertRedirect(route('login'));
        $this->get('/admin/orders/1/invoice')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_orders_kanban_or_invoice(): void
    {
        $customer = new User([
            'full_name' => 'Khach Hang Test',
            'email' => 'customer-test@example.com',
            'role' => 'customer',
            'status' => 'active',
        ]);
        $customer->id = 999;

        $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
        $this->actingAs($customer)->get('/admin/orders/kanban')->assertForbidden();
        $this->actingAs($customer)->get('/admin/orders/1/invoice')->assertForbidden();
    }

    public function test_order_can_customer_cancel_only_when_pending_or_confirmed(): void
    {
        $cancellable = ['pending', 'confirmed'];
        $nonCancellable = ['preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'];

        foreach ($cancellable as $status) {
            $order = new Order(['order_status' => $status]);
            $this->assertTrue($order->canCustomerCancel(), "Status '{$status}' should be cancellable by customer.");
        }

        foreach ($nonCancellable as $status) {
            $order = new Order(['order_status' => $status]);
            $this->assertFalse($order->canCustomerCancel(), "Status '{$status}' must not be cancellable by customer.");
        }
    }

    public function test_order_lifecycle_config_contains_seven_statuses_and_locked_terminals(): void
    {
        $statuses = config('food_ordering.order_statuses');
        $transitions = config('food_ordering.allowed_order_transitions');

        $this->assertCount(7, $statuses);
        $this->assertSame(
            ['pending', 'confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'],
            array_keys($statuses)
        );
        $this->assertSame([], $transitions['completed']);
        $this->assertSame([], $transitions['cancelled']);
    }

    public function test_order_accessor_aliases_return_expected_fields(): void
    {
        $order = new Order([
            'recipient_name' => 'Đinh Chi',
            'phone' => '0912345678',
            'delivery_address' => '123 Cầu Giấy, Hà Nội',
            'delivery_type' => 'immediate',
        ]);

        $this->assertSame('Đinh Chi', $order->receiver_name);
        $this->assertSame('0912345678', $order->receiver_phone);
        $this->assertSame('123 Cầu Giấy, Hà Nội', $order->shipping_address);
        $this->assertSame('immediate', $order->delivery_time_type);
    }
}
