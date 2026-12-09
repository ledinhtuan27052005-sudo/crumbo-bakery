<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Food;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DomainModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_food_ordering_config_contains_expected_statuses_and_transitions(): void
    {
        $orderStatuses = config('food_ordering.order_statuses');
        $paymentStatuses = config('food_ordering.payment_statuses');
        $foodStatuses = config('food_ordering.food_statuses');
        $transitions = config('food_ordering.allowed_order_transitions');

        $this->assertCount(7, $orderStatuses);
        $this->assertEquals(
            ['pending', 'confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'],
            array_keys($orderStatuses)
        );
        $this->assertCount(4, $paymentStatuses);
        $this->assertEquals(['unpaid', 'paid', 'refund_pending', 'refunded'], array_keys($paymentStatuses));
        $this->assertCount(3, $foodStatuses);
        $this->assertEquals(['available', 'out_of_stock', 'discontinued'], array_keys($foodStatuses));
        $this->assertSame([], $transitions['completed']);
        $this->assertSame([], $transitions['cancelled']);
    }

    public function test_food_effective_price_uses_sale_price_only_when_lower_than_price(): void
    {
        $cat = Category::create([
            'name' => 'Bánh Tart',
            'slug' => 'banh-tart',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $normal = Food::create([
            'category_id' => $cat->id,
            'name' => 'Tart Trứng',
            'slug' => 'tart-trung',
            'price' => 65000,
            'sale_price' => null,
            'food_status' => 'available',
        ]);
        $this->assertSame(65000.0, $normal->effectivePrice());

        $discounted = Food::create([
            'category_id' => $cat->id,
            'name' => 'Tart Dâu',
            'slug' => 'tart-dau',
            'price' => 85000,
            'sale_price' => 72000,
            'food_status' => 'available',
        ]);
        $this->assertSame(72000.0, $discounted->effectivePrice());

        $invalidSale = Food::create([
            'category_id' => $cat->id,
            'name' => 'Tart Cam',
            'slug' => 'tart-cam',
            'price' => 60000,
            'sale_price' => 70000,
            'food_status' => 'available',
        ]);
        $this->assertSame(60000.0, $invalidSale->effectivePrice());
    }

    public function test_coupon_validation_and_discount_calculations(): void
    {
        $percentCoupon = Coupon::create([
            'code' => 'SWEET10',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'max_discount_amount' => 35000,
            'min_order_amount' => 120000,
            'usage_limit' => 50,
            'used_count' => 0,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ]);

        // Below min_order_amount -> invalid & 0 discount
        $this->assertFalse($percentCoupon->isValid(100000));
        $this->assertSame(0.0, $percentCoupon->calculateDiscount(100000));

        // Within cap: 10% of 200k = 20k
        $this->assertTrue($percentCoupon->isValid(200000));
        $this->assertSame(20000.0, $percentCoupon->calculateDiscount(200000));

        // Exceeds max cap: 10% of 500k = 50k -> capped at 35k
        $this->assertSame(35000.0, $percentCoupon->calculateDiscount(500000));

        $fixedCoupon = Coupon::create([
            'code' => 'CRUMBO20',
            'discount_type' => 'fixed',
            'discount_value' => 20000,
            'min_order_amount' => 90000,
            'usage_limit' => 2,
            'used_count' => 2,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ]);

        // Exhausted usage limit
        $this->assertFalse($fixedCoupon->isValid(100000));

        $fixedCoupon->update(['used_count' => 0]);
        $this->assertTrue($fixedCoupon->isValid(90000));
        $this->assertSame(20000.0, $fixedCoupon->calculateDiscount(90000));

        // Expired coupon
        $expired = Coupon::create([
            'code' => 'EXPIRED1',
            'discount_type' => 'fixed',
            'discount_value' => 15000,
            'min_order_amount' => 0,
            'usage_limit' => 10,
            'used_count' => 0,
            'start_date' => now()->subMonths(2),
            'end_date' => now()->subDay(),
            'status' => 'active',
        ]);
        $this->assertFalse($expired->isValid(100000));
    }

    public function test_order_can_customer_cancel_only_when_pending(): void
    {
        $user = User::create([
            'full_name' => 'Khách Kiểm Thử',
            'email' => 'unit_khach@example.com',
            'phone' => '0911111111',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
            'status' => 'active',
        ]);

        $order = Order::create([
            'order_code' => 'ORD-UNIT-0001',
            'user_id' => $user->id,
            'recipient_name' => 'Khách Kiểm Thử',
            'phone' => '0911111111',
            'delivery_address' => 'Hà Nội',
            'delivery_type' => 'immediate',
            'subtotal' => 100000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 115000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
        ]);

        $this->assertTrue($order->canCustomerCancel());

        foreach (['confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'] as $status) {
            $order->order_status = $status;
            $this->assertFalse($order->canCustomerCancel(), "Expected canCustomerCancel() to be false for status {$status}");
        }
    }

    public function test_user_role_helpers_and_store_setting_get_value(): void
    {
        $admin = User::create([
            'full_name' => 'Admin Crumbo',
            'email' => 'admin_unit@example.com',
            'phone' => '0900000001',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $locked = User::create([
            'full_name' => 'Locked User',
            'email' => 'locked_unit@example.com',
            'phone' => '0900000002',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
            'status' => 'locked',
        ]);

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->is_active);
        $this->assertSame('Admin Crumbo', $admin->name);
        $this->assertFalse($locked->isAdmin());
        $this->assertFalse($locked->is_active);

        StoreSetting::create([
            'setting_key' => 'default_shipping_fee',
            'setting_value' => '15000',
        ]);
        $this->assertSame('15000', StoreSetting::getValue('default_shipping_fee'));
        $this->assertSame('180000', StoreSetting::getValue('free_shipping_min', '180000'));
    }
}
