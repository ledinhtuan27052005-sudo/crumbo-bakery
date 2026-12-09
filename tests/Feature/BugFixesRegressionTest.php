<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Food;
use App\Models\FoodOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BugFixesRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function seedBasics(): array
    {
        StoreSetting::create(['setting_key' => 'open_time', 'setting_value' => '00:00']);
        StoreSetting::create(['setting_key' => 'close_time', 'setting_value' => '23:59']);
        StoreSetting::create(['setting_key' => 'is_temporarily_closed', 'setting_value' => '0']);
        StoreSetting::create(['setting_key' => 'default_shipping_fee', 'setting_value' => '15000']);
        StoreSetting::create(['setting_key' => 'free_shipping_min', 'setting_value' => '180000']);

        $customer = User::create([
            'full_name' => 'Khách Kiểm Thử',
            'email'     => 'qa_user@example.com',
            'phone'     => '0912345678',
            'password'  => Hash::make('password'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $admin = User::create([
            'full_name' => 'Admin Kiểm Thử',
            'email'     => 'qa_admin@example.com',
            'phone'     => '0901234567',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);
        $cat = Category::create(['name' => 'Bánh Kem', 'slug' => 'banh-kem', 'sort_order' => 1, 'status' => 'active']);
        $foodA = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Bánh Kem A',
            'slug'        => 'banh-kem-a',
            'price'       => 120000,
            'food_status' => 'available',
        ]);
        $foodB = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Bánh Kem B',
            'slug'        => 'banh-kem-b',
            'price'       => 100000,
            'food_status' => 'available',
        ]);

        return [$customer, $admin, $cat, $foodA, $foodB];
    }

    public function test_address_concatenated_length_over_255_returns_validation_error_not_500(): void
    {
        [$customer] = $this->seedBasics();

        $res = $this->actingAs($customer)->post('/profile/addresses', [
            'receiver_name'  => 'Nguyễn Văn A',
            'receiver_phone' => '0912345678',
            'address_line'   => str_repeat('a', 220),
            'ward'           => str_repeat('b', 30),
            'district'       => str_repeat('c', 30),
            'city'           => 'Hà Nội',
        ]);

        $res->assertSessionHasErrors(['address_line']);
        $this->assertDatabaseCount('addresses', 0);
    }

    public function test_admin_food_option_length_matches_db_schema(): void
    {
        [, $admin, , $foodA] = $this->seedBasics();

        $res = $this->actingAs($admin)->post("/admin/foods/{$foodA->id}/options", [
            'option_group' => str_repeat('G', 65),
            'option_name'  => str_repeat('N', 110),
            'extra_price'  => 10000,
        ]);

        $res->assertSessionHasErrors(['option_group', 'option_name']);
        $this->assertDatabaseCount('food_options', 0);
    }

    public function test_newsletter_does_not_return_exhausted_or_expired_coupons(): void
    {
        Coupon::create([
            'code'             => 'EXHAUSTED1',
            'discount_type'    => 'fixed',
            'discount_value'   => 20000,
            'min_order_amount' => 50000,
            'usage_limit'      => 1,
            'used_count'       => 1,
            'start_date'       => now()->subDay(),
            'end_date'         => now()->addMonth(),
            'status'           => 'active',
        ]);

        $res = $this->postJson('/newsletter', [
            'contact'     => 'valid.qa@example.com',
            'birth_month' => 12,
        ]);

        $res->assertStatus(200)
            ->assertJson(['ok' => true, 'codes' => []]);
    }

    public function test_cart_blocks_foreign_options_and_duplicate_size_selection(): void
    {
        [$customer, , , $foodA, $foodB] = $this->seedBasics();

        $size1 = FoodOption::create(['food_id' => $foodA->id, 'option_group' => 'Size', 'option_name' => 'Size 16cm', 'extra_price' => 0]);
        $size2 = FoodOption::create(['food_id' => $foodA->id, 'option_group' => 'Size', 'option_name' => 'Size 20cm', 'extra_price' => 95000]);
        $foreignOpt = FoodOption::create(['food_id' => $foodB->id, 'option_group' => 'Topping', 'option_name' => 'Topping của B', 'extra_price' => 5000]);

        // Option thuộc món khác -> bị chặn
        $this->actingAs($customer)->post('/cart/add', [
            'food_id' => $foodA->id,
            'options' => [$foreignOpt->id],
        ])->assertSessionHas('error');

        // Chọn cùng lúc 2 Size -> bị chặn
        $this->actingAs($customer)->post('/cart/add', [
            'food_id' => $foodA->id,
            'options' => [$size1->id, $size2->id],
        ])->assertSessionHas('error');

        // Chọn 1 Size hợp lệ -> thành công
        $this->actingAs($customer)->post('/cart/add', [
            'food_id' => $foodA->id,
            'options' => ['size_size' => $size2->id],
        ])->assertRedirect(route('cart.index'));
    }

    public function test_checkout_blocks_out_of_stock_cart_item_and_invalid_direct_coupon(): void
    {
        [$customer, , , $foodA] = $this->seedBasics();

        $this->actingAs($customer)->post('/cart/add', ['food_id' => $foodA->id, 'quantity' => 1]);

        // Gửi mã giảm giá sai trực tiếp tại POST /checkout -> phải chặn lỗi, không đặt đơn 0đ giảm giá
        $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Khách A',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => 'Hà Nội',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'cod',
            'coupon_code'        => 'MA_KHONG_TON_TAI',
        ])->assertSessionHas('error');
        $this->assertSame(0, Order::count());

        // Admin đổi bánh trong giỏ sang hết hàng -> checkout phải chặn
        $foodA->update(['food_status' => 'out_of_stock']);
        $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Khách A',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => 'Hà Nội',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'cod',
        ])->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_customer_and_admin_cancel_restore_coupon_usage_for_reuse(): void
    {
        [$customer, $admin, , $foodA] = $this->seedBasics();

        $coupon = Coupon::create([
            'code'             => 'REUSE20',
            'discount_type'    => 'fixed',
            'discount_value'   => 20000,
            'min_order_amount' => 50000,
            'usage_limit'      => 10,
            'used_count'       => 0,
            'start_date'       => now()->subDay(),
            'end_date'         => now()->addMonth(),
            'status'           => 'active',
        ]);

        // Đặt đơn 1 dùng REUSE20 -> khách tự hủy -> phải dùng lại được!
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $foodA->id, 'quantity' => 1]);
        $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Khách A',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => 'Hà Nội',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'cod',
            'coupon_code'        => 'REUSE20',
        ]);

        $order1 = Order::firstOrFail();
        $this->assertSame(1, (int) $coupon->fresh()->used_count);
        $this->assertTrue($coupon->hasUserUsed($customer->id));

        $this->actingAs($customer)->post("/my-orders/{$order1->id}/cancel", ['cancel_reason' => 'Đổi ý']);
        $this->assertSame(0, (int) $coupon->fresh()->used_count);
        $this->assertFalse($coupon->hasUserUsed($customer->id));

        // Đặt lại đơn 2 dùng lại REUSE20 -> thành công -> Admin hủy -> hoàn lại lượt & quyền dùng
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $foodA->id, 'quantity' => 1]);
        $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Khách A',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => 'Hà Nội',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'cod',
            'coupon_code'        => 'REUSE20',
        ]);
        $order2 = Order::orderByDesc('id')->firstOrFail();
        $this->assertSame(1, (int) $coupon->fresh()->used_count);

        $this->actingAs($admin)->patch("/admin/orders/{$order2->id}/status", [
            'to_status' => 'cancelled',
            'note'      => 'Hết nguyên liệu',
        ])->assertSessionHas('success');

        $this->assertSame(0, (int) $coupon->fresh()->used_count);
        $this->assertSame(0, CouponUsage::count());
    }

    public function test_review_blocks_food_not_in_order(): void
    {
        [$customer, , , $foodA, $foodB] = $this->seedBasics();

        $order = Order::create([
            'order_code'       => 'ORD-REV-001',
            'user_id'          => $customer->id,
            'recipient_name'   => 'Khách A',
            'phone'            => '0912345678',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 120000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 135000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);
        OrderItem::create([
            'order_id'   => $order->id,
            'food_id'    => $foodA->id,
            'food_name'  => $foodA->name,
            'price'      => 120000,
            'quantity'   => 1,
            'line_total' => 120000,
        ]);

        // Đánh giá foodB (không nằm trong đơn) -> phải bị chặn
        $this->actingAs($customer)->post("/my-orders/{$order->id}/reviews", [
            'food_id' => $foodB->id,
            'rating'  => 1,
            'comment' => 'Review khống',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_locked_customer_active_session_is_immediately_logged_out(): void
    {
        [$customer] = $this->seedBasics();
        $customer->update(['status' => 'locked']);

        $this->actingAs($customer)->get('/profile')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_menu_reverse_price_range_displays_warning(): void
    {
        $this->seedBasics();

        $this->get('/menu?min_price=200000&max_price=50000')
            ->assertStatus(200)
            ->assertSee('Khoảng giá không hợp lệ');
    }

    public function test_non_numeric_order_and_cart_ids_return_404_not_500(): void
    {
        [$customer, $admin] = $this->seedBasics();

        $this->actingAs($customer)->get('/my-orders/null')->assertStatus(404);
        $this->actingAs($customer)->get('/orders/abc/success')->assertStatus(404);
        $this->actingAs($customer)->delete('/cart/items/abc')->assertStatus(404);

        $this->actingAs($admin)->get('/admin/orders/abc')->assertStatus(404);
        $this->actingAs($admin)->get('/admin/orders/abc/invoice')->assertStatus(404);
    }

    public function test_dashboard_malformed_date_returns_redirect_error_and_csv_neutralizes_formulas(): void
    {
        [$customer, $admin] = $this->seedBasics();

        $this->actingAs($admin)->get('/admin/dashboard?to_date=abc')
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($admin)->get('/admin/dashboard?from_date=2026-02-30')
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        Order::create([
            'order_code'       => 'ORD-CSV-001',
            'user_id'          => $customer->id,
            'recipient_name'   => '=CMD|calc',
            'phone'            => '0912345678',
            'delivery_address' => '+SUM(A1:A2)',
            'delivery_type'    => 'immediate',
            'subtotal'         => 100000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 115000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);

        $csv = $this->actingAs($admin)->get('/admin/dashboard?export=csv')->streamedContent();
        $this->assertStringContainsString("'=CMD|calc", $csv);
        $this->assertStringContainsString("'+SUM(A1:A2)", $csv);
    }

    public function test_cart_note_and_newsletter_length_limits_prevent_sql_500(): void
    {
        [$customer, , , $foodA] = $this->seedBasics();

        // Newsletter email dài 158 ký tự -> 422 thay vì 500
        $longEmail = 'qa@' . str_repeat('sub.', 38) . 'com';
        $this->postJson('/newsletter', ['contact' => $longEmail])->assertStatus(422);

        // Cart update item_note > 255 ký tự -> validation error thay vì 500
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $foodA->id, 'quantity' => 1]);
        $item = \App\Models\CartItem::firstOrFail();

        $this->actingAs($customer)->patch('/cart/update', [
            'quantities' => [$item->id => 1],
            'item_notes' => [$item->id => str_repeat('x', 300)],
        ])->assertSessionHasErrors(["item_notes.{$item->id}"]);
    }

    public function test_admin_food_symbol_only_name_and_empty_review_reply_and_coupon_toggle(): void
    {
        [$customer, $admin, $cat, $foodA] = $this->seedBasics();

        // Món chỉ có ký tự đặc biệt -> báo lỗi slug rỗng
        $this->actingAs($admin)->post('/admin/foods', [
            'name'        => '!!!',
            'category_id' => $cat->id,
            'price'       => 50000,
            'food_status' => 'available',
        ])->assertSessionHasErrors(['name']);

        // Review: bấm Gửi phản hồi để trống KHÔNG được ẩn đánh giá
        $order = Order::create([
            'order_code'       => 'ORD-RV-002',
            'user_id'          => $customer->id,
            'recipient_name'   => 'Khách A',
            'phone'            => '0912345678',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 120000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 135000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);
        $review = \App\Models\Review::create([
            'user_id'  => $customer->id,
            'food_id'  => $foodA->id,
            'order_id' => $order->id,
            'rating'   => 5,
            'comment'  => 'Rất ngon!',
            'status'   => 'visible',
        ]);

        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle", [
            'action_type' => 'reply',
            'admin_reply' => '   ',
        ])->assertSessionHas('error');
        $this->assertSame('visible', $review->fresh()->status);

        // Coupon toggle active <-> inactive & hiển thị đúng trạng thái Hết lượt / Đang tắt
        $coupon = Coupon::create([
            'code'             => 'TOGGLE10',
            'discount_type'    => 'fixed',
            'discount_value'   => 10000,
            'min_order_amount' => 50000,
            'usage_limit'      => 1,
            'used_count'       => 1,
            'start_date'       => now()->subDay(),
            'end_date'         => now()->addMonth(),
            'status'           => 'active',
        ]);

        $this->actingAs($admin)->get('/admin/coupons')->assertStatus(200)->assertSee('Hết lượt');
        $this->actingAs($admin)->patch("/admin/coupons/{$coupon->id}/toggle")->assertSessionHas('success');
        $this->assertSame('inactive', $coupon->fresh()->status);
        $this->actingAs($admin)->get('/admin/coupons')->assertStatus(200)->assertSee('Đang tắt');

        // Invoice đồng bộ store_name & store_phone từ StoreSetting
        StoreSetting::updateOrCreate(['setting_key' => 'store_name'], ['setting_value' => 'CRUMBO Custom Name']);
        StoreSetting::updateOrCreate(['setting_key' => 'store_phone'], ['setting_value' => '0999888777']);
        $this->actingAs($admin)->get("/admin/orders/{$order->id}/invoice")
            ->assertStatus(200)
            ->assertSee('CRUMBO Custom Name')
            ->assertSee('0999888777');
    }
}
