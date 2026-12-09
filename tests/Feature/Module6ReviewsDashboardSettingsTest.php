<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module6ReviewsDashboardSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function seedActorsAndOrders(): array
    {
        $customer = User::create([
            'full_name' => 'Ngọc Lan',
            'email'     => 'ngoclan@example.com',
            'phone'     => '0933333333',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $otherCustomer = User::create([
            'full_name' => 'Khách Khác',
            'email'     => 'other@example.com',
            'phone'     => '0944444444',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $admin = User::create([
            'full_name' => 'Admin Crumbo',
            'email'     => 'admin_m6@example.com',
            'phone'     => '0901234567',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);

        $cat = Category::create(['name' => 'Bánh Sinh Nhật', 'slug' => 'banh-sinh-nhat', 'sort_order' => 1, 'status' => 'active']);
        $food = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Bánh Kem Dâu Pháp',
            'slug'        => 'banh-kem-dau-phap',
            'price'       => 220000,
            'food_status' => 'available',
        ]);

        $completedOrder = Order::create([
            'order_code'       => 'ORD-COMP-001',
            'user_id'          => $customer->id,
            'recipient_name'   => 'Ngọc Lan',
            'phone'            => '0933333333',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 220000,
            'shipping_fee'     => 0,
            'discount_amount'  => 0,
            'total_amount'     => 220000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);
        OrderItem::create([
            'order_id'   => $completedOrder->id,
            'food_id'    => $food->id,
            'food_name'  => $food->name,
            'price'      => 220000,
            'quantity'   => 1,
            'line_total' => 220000,
        ]);

        $pendingOrder = Order::create([
            'order_code'       => 'ORD-PEND-002',
            'user_id'          => $customer->id,
            'recipient_name'   => 'Ngọc Lan',
            'phone'            => '0933333333',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 220000,
            'shipping_fee'     => 0,
            'discount_amount'  => 0,
            'total_amount'     => 220000,
            'payment_method'   => 'cod',
            'payment_status'   => 'unpaid',
            'order_status'     => 'pending',
        ]);

        return [$customer, $otherCustomer, $admin, $food, $completedOrder, $pendingOrder];
    }

    // TC 83–86: Đánh giá 1–5 sao, chặn đơn chưa completed, chặn trùng lặp, Admin ẩn/hiện/phản hồi/xóa
    public function test_tc83_to_tc86_reviews_lifecycle_and_admin_moderation(): void
    {
        [$customer, $otherCustomer, $admin, $food, $completedOrder, $pendingOrder] = $this->seedActorsAndOrders();

        // TC 84: Chặn đánh giá đơn chưa hoàn tất (pending)
        $this->actingAs($customer)->post("/my-orders/{$pendingOrder->id}/reviews", [
            'food_id' => $food->id,
            'rating'  => 5,
            'comment' => 'Chưa nhận mà đánh giá',
        ])->assertSessionHas('error');
        $this->assertSame(0, Review::count());

        // IDOR: Khách khác cố đánh giá đơn của Ngọc Lan -> 403
        $this->actingAs($otherCustomer)->post("/my-orders/{$completedOrder->id}/reviews", [
            'food_id' => $food->id,
            'rating'  => 1,
            'comment' => 'Spam',
        ])->assertStatus(403);

        // TC 83: Gửi đánh giá 5 sao hợp lệ cho đơn completed
        $this->actingAs($customer)->post("/my-orders/{$completedOrder->id}/reviews", [
            'food_id' => $food->id,
            'rating'  => 5,
            'comment' => 'Bánh mềm mịn, dâu tươi ngọt lịm!',
        ])->assertSessionHas('success');

        $review = Review::first();
        $this->assertNotNull($review);
        $this->assertSame('visible', $review->status);

        // Xuất hiện trên trang chi tiết bánh
        $this->get('/menu/banh-kem-dau-phap')->assertStatus(200)->assertSee('Bánh mềm mịn, dâu tươi ngọt lịm!');

        // TC 85: Không cho đánh giá trùng lặp cùng món trong cùng đơn
        $this->actingAs($customer)->post("/my-orders/{$completedOrder->id}/reviews", [
            'food_id' => $food->id,
            'rating'  => 4,
            'comment' => 'Đánh giá lần 2',
        ])->assertSessionHas('error');
        $this->assertSame(1, Review::count());

        // TC 86: Admin kiểm duyệt — Ẩn đánh giá -> biến mất khỏi trang chi tiết bánh -> Hiện lại -> Xóa
        $this->actingAs($admin)->get('/admin/reviews?rating=5')->assertStatus(200)->assertSee('Bánh mềm mịn, dâu tươi ngọt lịm!');
        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle")->assertSessionHas('success');
        $this->assertSame('hidden', $review->fresh()->status);
        $this->get('/menu/banh-kem-dau-phap')->assertStatus(200)->assertDontSee('Bánh mềm mịn, dâu tươi ngọt lịm!');

        // Hiện lại + Phản hồi từ tiệm bánh
        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle")->assertSessionHas('success');
        $this->assertSame('visible', $review->fresh()->status);

        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle", [
            'action_type' => 'reply',
            'admin_reply' => 'Cảm ơn chị Lan đã ủng hộ CRUMBO!',
        ])->assertSessionHas('success');
        $this->assertStringContainsString('Cảm ơn chị Lan đã ủng hộ CRUMBO!', $review->fresh()->comment);

        // Xóa đánh giá
        $this->actingAs($admin)->delete("/admin/reviews/{$review->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    // TC 87–89: Admin Dashboard thống kê doanh thu, lọc khoảng ngày, Xuất CSV chuẩn UTF-8 BOM
    public function test_tc87_to_tc89_dashboard_metrics_date_filter_and_csv_export(): void
    {
        [$customer, $otherCustomer, $admin, $food, $completedOrder, $pendingOrder] = $this->seedActorsAndOrders();

        // TC 87: Dashboard hiển thị đúng doanh thu (chỉ tính completed = 220.000đ)
        $res = $this->actingAs($admin)->get('/admin/dashboard');
        $res->assertStatus(200);
        $this->assertSame(220000.0, $res->viewData('totalRevenue'));
        $this->assertSame(1, $res->viewData('completedOrdersCount'));
        $this->assertSame(1, $res->viewData('pendingOrdersCount'));

        // TC 88: Lọc theo khoảng ngày hợp lệ & từ chối khoảng ngày sai (from > to)
        $today = now()->toDateString();
        $this->actingAs($admin)->get("/admin/dashboard?from_date={$today}&to_date={$today}")
            ->assertStatus(200);

        $this->actingAs($admin)->get('/admin/dashboard?from_date=2026-12-31&to_date=2026-01-01')
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        // TC 89: Xuất báo cáo CSV có BOM UTF-8 & đầy đủ mã đơn hàng
        $csvRes = $this->actingAs($admin)->get('/admin/dashboard?export=csv');
        $csvRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $csvContent = $csvRes->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('ORD-COMP-001', $csvContent);
        $this->assertStringContainsString('ORD-PEND-002', $csvContent);
    }

    // TC 90: Cấu hình Giờ mở cửa, Phí giao hàng & Thông báo tiệm bánh
    public function test_tc90_admin_store_settings_update_and_validation(): void
    {
        [, , $admin] = $this->seedActorsAndOrders();

        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);

        // Giờ đóng cửa <= giờ mở cửa -> báo lỗi
        $this->actingAs($admin)->put('/admin/settings', [
            'store_name'            => 'CRUMBO Patisserie',
            'hotline'               => '0901234567',
            'address'               => '80 Trịnh Văn Bô',
            'open_time'             => '20:00',
            'close_time'            => '08:00',
            'is_temporarily_closed' => '0',
            'default_shipping_fee'  => 15000,
            'free_shipping_min'     => 180000,
        ])->assertSessionHasErrors(['close_time']);

        // Lưu hợp lệ
        $this->actingAs($admin)->put('/admin/settings', [
            'store_name'            => 'CRUMBO Flagship',
            'hotline'               => '0909888777',
            'address'               => '80 Trịnh Văn Bô, Hà Nội',
            'open_time'             => '08:00',
            'close_time'            => '21:30',
            'is_temporarily_closed' => '0',
            'default_shipping_fee'  => 20000,
            'free_shipping_min'     => 200000,
        ])->assertRedirect(route('admin.settings'));

        $this->assertSame('CRUMBO Flagship', StoreSetting::getValue('store_name'));
        $this->assertSame('08:00', StoreSetting::getValue('open_time'));
        $this->assertSame('21:30', StoreSetting::getValue('close_time'));
        $this->assertSame('20000', StoreSetting::getValue('default_shipping_fee'));
        $this->assertSame('200000', StoreSetting::getValue('free_shipping_min'));
    }

    // TC 91–94: Kiểm tra cấu trúc giao diện (Navbar Client tinh gọn, Sidebar Admin, không còn thanh demo 18 giao diện)
    public function test_tc91_to_tc94_ui_navigation_and_admin_layout_smoke(): void
    {
        [$customer, , $admin] = $this->seedActorsAndOrders();

        // Client navbar tinh gọn (TC 94)
        $homeGuest = $this->get('/');
        $homeGuest->assertStatus(200)
            ->assertSee('Bread & Home')
            ->assertSee('Pastry Menu')
            ->assertDontSee('Xem nhanh 18 Giao diện');

        // Admin layout renders cleanly across all admin screens (TC 91–93)
        foreach (['/admin/dashboard', '/admin/categories', '/admin/foods', '/admin/orders', '/admin/orders/kanban', '/admin/coupons', '/admin/reviews', '/admin/users', '/admin/settings'] as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
