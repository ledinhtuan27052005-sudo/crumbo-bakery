<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffRoleRbacTest extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndOrder(): array
    {
        $admin = User::create([
            'full_name' => 'Admin Chủ Tiệm',
            'email'     => 'admin_rbac@crumbo.vn',
            'phone'     => '0901234567',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);
        $staff = User::create([
            'full_name' => 'Nhân Viên Bếp 1',
            'email'     => 'staff_rbac@crumbo.vn',
            'phone'     => '0909888111',
            'password'  => Hash::make('password'),
            'role'      => 'staff',
            'status'    => 'active',
        ]);
        $customer = User::create([
            'full_name' => 'Khách Hàng 1',
            'email'     => 'cust_rbac@example.com',
            'phone'     => '0912345678',
            'password'  => Hash::make('password'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);

        $cat = Category::create(['name' => 'Bánh Ngọt', 'slug' => 'banh-ngot', 'sort_order' => 1, 'status' => 'active']);
        $food = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Croissant Bơ Pháp',
            'slug'        => 'croissant-bo-phap',
            'price'       => 65000,
            'food_status' => 'available',
        ]);

        $order = Order::create([
            'order_code'       => 'ORD-STAFF-0001',
            'user_id'          => $customer->id,
            'recipient_name'   => 'Khách Hàng 1',
            'phone'            => '0912345678',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 65000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 80000,
            'payment_method'   => 'vnpay',
            'payment_status'   => 'refund_pending',
            'order_status'     => 'pending',
        ]);
        OrderItem::create([
            'order_id'   => $order->id,
            'food_id'    => $food->id,
            'food_name'  => $food->name,
            'price'      => 65000,
            'quantity'   => 1,
            'line_total' => 65000,
        ]);
        Payment::create([
            'order_id'       => $order->id,
            'payment_method' => 'vnpay',
            'amount'         => 80000,
            'status'         => 'refund_pending',
        ]);

        return [$admin, $staff, $customer, $cat, $food, $order];
    }

    public function test_staff_login_redirects_to_kanban_board(): void
    {
        [, $staff] = $this->seedRolesAndOrder();

        $this->post('/login', [
            'email'    => $staff->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.orders.kanban'));

        $this->assertAuthenticatedAs($staff);
        $this->assertTrue($staff->isStaff());
        $this->assertTrue($staff->canAccessBackoffice());
        $this->assertFalse($staff->isAdmin());
    }

    public function test_staff_can_manage_orders_kanban_invoice_and_food_stock_status(): void
    {
        [, $staff, , , $food, $order] = $this->seedRolesAndOrder();

        $this->actingAs($staff)->get('/admin/orders/kanban')->assertStatus(200)->assertSee('STAFF');
        $this->actingAs($staff)->get('/admin/orders')->assertStatus(200)->assertSee($order->order_code);
        $this->actingAs($staff)->get("/admin/orders/{$order->id}")->assertStatus(200)->assertSee('Chỉ')->assertSee('Admin');
        $this->actingAs($staff)->get("/admin/orders/{$order->id}/invoice")->assertStatus(200)->assertSee($order->order_code);

        // Staff chuyển trạng thái đơn & hệ thống ghi nhận changed_by = staff->id
        $this->actingAs($staff)->patch("/admin/orders/{$order->id}/status", [
            'to_status' => 'confirmed',
            'note'      => 'Nhân viên bếp xác nhận nhận đơn',
        ])->assertSessionHas('success');

        $this->assertSame('confirmed', $order->fresh()->order_status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id'   => $order->id,
            'new_status' => 'confirmed',
            'changed_by' => $staff->id,
        ]);

        // Staff xem danh sách món và đổi trạng thái tồn kho
        $this->actingAs($staff)->get('/admin/foods')->assertStatus(200)->assertDontSee('Thêm hàng hóa vào Menu');
        $this->actingAs($staff)->patch("/admin/foods/{$food->id}/status", [
            'food_status' => 'out_of_stock',
        ])->assertSessionHas('success');
        $this->assertSame('out_of_stock', $food->fresh()->food_status);
    }

    public function test_staff_is_blocked_403_from_admin_only_routes_and_customer_blocked_from_staff_routes(): void
    {
        [, $staff, $customer, $cat, $food, $order] = $this->seedRolesAndOrder();

        // Staff bị chặn 403 toàn bộ khu vực riêng của Admin
        $this->actingAs($staff)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($staff)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($staff)->put('/admin/settings', [])->assertStatus(403);
        $this->actingAs($staff)->get('/admin/categories')->assertStatus(403);
        $this->actingAs($staff)->post('/admin/categories', ['name' => 'Hack'])->assertStatus(403);
        $this->actingAs($staff)->get('/admin/foods/create')->assertStatus(403);
        $this->actingAs($staff)->get("/admin/foods/{$food->id}/edit")->assertStatus(403);
        $this->actingAs($staff)->delete("/admin/foods/{$food->id}")->assertStatus(403);
        $this->actingAs($staff)->patch("/admin/orders/{$order->id}/refund")->assertStatus(403);
        $this->actingAs($staff)->get('/admin/coupons')->assertStatus(403);
        $this->actingAs($staff)->get('/admin/reviews')->assertStatus(403);
        $this->actingAs($staff)->get('/admin/users')->assertStatus(403);
        $this->actingAs($staff)->post('/admin/users', [])->assertStatus(403);

        // Customer vẫn bị chặn 403 ở cả khu vực Staff
        $this->actingAs($customer)->get('/admin/orders/kanban')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/orders')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/foods')->assertStatus(403);
        $this->actingAs($customer)->patch("/admin/foods/{$food->id}/status", ['food_status' => 'out_of_stock'])->assertStatus(403);
    }

    public function test_admin_can_create_staff_toggle_role_and_lock_staff_account(): void
    {
        [$admin, $staff, $customer] = $this->seedRolesAndOrder();

        // Admin tạo tài khoản Staff mới
        $this->actingAs($admin)->post('/admin/users', [
            'full_name' => 'Nhân Viên Bếp 2',
            'email'     => 'staff2@crumbo.vn',
            'phone'     => '0908777666',
            'password'  => 'secret123',
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'staff2@crumbo.vn',
            'role'  => 'staff',
            'status'=> 'active',
        ]);

        // Admin nâng Customer lên Staff rồi hạ về Customer
        $this->actingAs($admin)->patch("/admin/users/{$customer->id}/role", ['role' => 'staff'])
            ->assertSessionHas('success');
        $this->assertSame('staff', $customer->fresh()->role);

        $this->actingAs($admin)->patch("/admin/users/{$customer->id}/role", ['role' => 'customer'])
            ->assertSessionHas('success');
        $this->assertSame('customer', $customer->fresh()->role);

        // Không thể đổi vai trò của Admin
        $this->actingAs($admin)->patch("/admin/users/{$admin->id}/role", ['role' => 'staff'])
            ->assertSessionHas('error');
        $this->assertSame('admin', $admin->fresh()->role);

        // Admin khóa tài khoản Staff -> Staff mất quyền và bị đăng xuất ngay
        $this->actingAs($admin)->patch("/admin/users/{$staff->id}/toggle")
            ->assertSessionHas('success');
        $this->assertSame('locked', $staff->fresh()->status);

        $this->actingAs($staff->fresh())->get('/admin/orders/kanban')->assertRedirect('/login');
        $this->assertGuest();
    }
}
