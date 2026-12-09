<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module4And5OrdersVnpayRefundTest extends TestCase
{
    use RefreshDatabase;

    private function seedOrderFixture(string $paymentMethod = 'cod', string $paymentStatus = 'unpaid', string $orderStatus = 'pending'): array
    {
        $customer1 = User::create([
            'full_name' => 'Khách Một',
            'email'     => 'khach1_' . uniqid() . '@example.com',
            'phone'     => '0911111111',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $customer2 = User::create([
            'full_name' => 'Khách Hai',
            'email'     => 'khach2_' . uniqid() . '@example.com',
            'phone'     => '0922222222',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $admin = User::create([
            'full_name' => 'Admin Crumbo',
            'email'     => 'admin_' . uniqid() . '@example.com',
            'phone'     => '0901234567',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);

        $cat = Category::create(['name' => 'Bánh Ngọt', 'slug' => 'banh-ngot-' . uniqid(), 'sort_order' => 1, 'status' => 'active']);
        $food = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Tiramisu Cổ Điển',
            'slug'        => 'tiramisu-' . uniqid(),
            'price'       => 95000,
            'food_status' => 'available',
        ]);

        $coupon = Coupon::create([
            'code'             => 'CP' . strtoupper(substr(uniqid(), -6)),
            'discount_type'    => 'fixed',
            'discount_value'   => 15000,
            'min_order_amount' => 50000,
            'usage_limit'      => 10,
            'used_count'       => 1,
            'start_date'       => now()->subDay(),
            'end_date'         => now()->addMonth(),
            'status'           => 'active',
        ]);

        $order = Order::create([
            'order_code'       => 'ORD-TEST-' . strtoupper(substr(uniqid(), -5)),
            'user_id'          => $customer1->id,
            'coupon_id'        => $coupon->id,
            'recipient_name'   => 'Khách Một',
            'phone'            => '0911111111',
            'delivery_address' => '123 Cầu Giấy, Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 190000,
            'shipping_fee'     => 0,
            'discount_amount'  => 15000,
            'total_amount'     => 175000,
            'payment_method'   => $paymentMethod,
            'payment_status'   => $paymentStatus,
            'order_status'     => $orderStatus,
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'food_id'    => $food->id,
            'food_name'  => $food->name,
            'price'      => 95000,
            'quantity'   => 2,
            'note'       => 'Ít ngọt',
            'line_total' => 190000,
        ]);

        Payment::create([
            'order_id'       => $order->id,
            'payment_method' => $paymentMethod,
            'amount'         => 175000,
            'status'         => $paymentStatus,
        ]);

        return [$customer1, $customer2, $admin, $order, $coupon];
    }

    // TC 65–70: Theo dõi đơn, IDOR 403, hủy đơn pending, chặn hủy không lý do & chặn hủy khi đã xác nhận
    public function test_tc65_to_tc70_customer_order_tracking_idor_and_conditional_cancel(): void
    {
        [$customer1, $customer2, $admin, $order, $coupon] = $this->seedOrderFixture();

        // TC 65 & 66: Khách 1 xem danh sách & chi tiết đơn của mình
        $this->actingAs($customer1)->get('/my-orders?status=pending')->assertStatus(200)->assertSee($order->order_code);
        $this->actingAs($customer1)->get("/my-orders/{$order->id}")->assertStatus(200)->assertSee('Ít ngọt');

        // TC 67: Khách 2 cố xem / hủy đơn của Khách 1 -> 403 Forbidden (chống IDOR)
        $this->actingAs($customer2)->get("/my-orders/{$order->id}")->assertStatus(403);
        $this->actingAs($customer2)->get("/orders/{$order->id}/success")->assertStatus(403);
        $this->actingAs($customer2)->post("/my-orders/{$order->id}/cancel", ['cancel_reason' => 'Hack'])->assertStatus(403);

        // TC 69: Hủy đơn không nhập lý do -> lỗi validation
        $this->actingAs($customer1)->post("/my-orders/{$order->id}/cancel", ['cancel_reason' => ''])
            ->assertSessionHasErrors(['cancel_reason']);

        // TC 70: Chặn hủy khi đơn đã chuyển sang confirmed
        $order->update(['order_status' => 'confirmed']);
        $this->actingAs($customer1)->post("/my-orders/{$order->id}/cancel", ['cancel_reason' => 'Đổi ý'])
            ->assertSessionHas('error');
        $this->assertSame('confirmed', $order->fresh()->order_status);

        // TC 68: Đưa về pending -> khách hủy thành công + lưu lý do + hoàn lượt dùng coupon
        $order->update(['order_status' => 'pending']);
        $this->actingAs($customer1)->post("/my-orders/{$order->id}/cancel", ['cancel_reason' => 'Đặt nhầm địa chỉ nhận bánh'])
            ->assertRedirect(route('orders.show', $order->id));

        $order->refresh();
        $this->assertSame('cancelled', $order->order_status);
        $this->assertSame('Đặt nhầm địa chỉ nhận bánh', $order->cancel_reason);
        $this->assertSame('customer', $order->cancelled_by);
        $this->assertSame(0, (int) $coupon->fresh()->used_count);
    }

    // TC 71–76: Admin tìm đơn, Kanban, chuyển 7 bước tuần tự, COD completed -> paid, Admin hủy & In hóa đơn
    public function test_tc71_to_tc76_admin_order_workflow_kanban_invoice_and_cancel(): void
    {
        [$customer1, $customer2, $admin, $order] = $this->seedOrderFixture('cod', 'unpaid', 'pending');

        // TC 71 & 72: Tìm kiếm & Bảng Kanban 4 cột
        $this->actingAs($admin)->get('/admin/orders?keyword=' . $order->order_code)->assertStatus(200)->assertSee($order->order_code);
        $this->actingAs($admin)->get('/admin/orders/kanban')->assertStatus(200)->assertSee($order->order_code);

        // TC 76: In phiếu bếp & hóa đơn Shipper
        $this->actingAs($admin)->get("/admin/orders/{$order->id}/invoice")
            ->assertStatus(200)
            ->assertSee($order->order_code)
            ->assertSee('Ít ngọt');

        // TC 73: Chuyển tuần tự 6 bước pending -> confirmed -> preparing -> ready_to_ship -> shipping -> completed
        foreach (['confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed'] as $step) {
            $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", [
                'to_status' => $step,
                'note'      => 'Bước ' . $step,
            ])->assertSessionHas('success');
            $this->assertSame($step, $order->fresh()->order_status);
        }

        // TC 74a: Khi đơn COD đạt completed -> tự động chuyển payment_status sang paid
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('paid', $order->payment->fresh()->status);

        // Khóa tuyệt đối đơn đã completed: không cho chuyển ngược hoặc hủy
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", ['to_status' => 'shipping'])
            ->assertSessionHas('error');
        $this->assertSame('completed', $order->fresh()->order_status);

        // TC 74b: Admin hủy đơn mới (bắt buộc có lý do)
        [, , , $order2] = $this->seedOrderFixture('cod', 'unpaid', 'confirmed');
        $this->actingAs($admin)->patch("/admin/orders/{$order2->id}/status", ['to_status' => 'cancelled', 'note' => ''])
            ->assertSessionHas('error');
        $this->actingAs($admin)->patch("/admin/orders/{$order2->id}/status", [
            'to_status' => 'cancelled',
            'note'      => 'Khách gọi điện báo hủy',
        ])->assertSessionHas('success');

        $this->assertSame('cancelled', $order2->fresh()->order_status);
        $this->assertSame('admin', $order2->fresh()->cancelled_by);
        $this->assertSame('Khách gọi điện báo hủy', $order2->fresh()->cancel_reason);
    }

    // TC 77–82: Cổng thanh toán VNPay, hủy giao dịch, tự động refund_pending khi hủy đơn đã trả tiền, Admin xác nhận refunded
    public function test_tc77_to_tc82_vnpay_gateway_cancel_and_refund_lifecycle(): void
    {
        [$customer1, $customer2, $admin, $order] = $this->seedOrderFixture('vnpay', 'unpaid', 'pending');

        // TC 77: Mở màn hình cổng thanh toán VNPay
        $this->actingAs($customer1)->get("/payment/vnpay/{$order->id}")
            ->assertStatus(200)
            ->assertSee($order->order_code);

        // TC 79: Khách hủy giao dịch VNPay (vnp_ResponseCode = 24) -> giữ unpaid
        $this->actingAs($customer1)->post("/payment/vnpay-return/{$order->id}", ['vnp_ResponseCode' => '24'])
            ->assertRedirect(route('orders.success', $order->id))
            ->assertSessionHas('error');
        $this->assertSame('unpaid', $order->fresh()->payment_status);

        // TC 78: Khách thanh toán VNPay thành công (vnp_ResponseCode = 00) -> paid + mã GD VNP...
        $this->actingAs($customer1)->post("/payment/vnpay-return/{$order->id}", ['vnp_ResponseCode' => '00'])
            ->assertRedirect(route('orders.success', $order->id))
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertStringStartsWith('VNP', (string) $order->payment->fresh()->transaction_code);

        // TC 80: Hủy đơn hàng đã thanh toán VNPay -> tự động chuyển payment_status sang refund_pending
        $this->actingAs($customer1)->post("/my-orders/{$order->id}/cancel", [
            'cancel_reason' => 'Khách bận đột xuất',
        ])->assertRedirect(route('orders.show', $order->id));

        $this->assertSame('cancelled', $order->fresh()->order_status);
        $this->assertSame('refund_pending', $order->fresh()->payment_status);
        $this->assertSame('refund_pending', $order->payment->fresh()->status);

        // TC 81: Admin xác nhận đã hoàn tiền -> chuyển refund_pending -> refunded
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/refund", [
            'refund_note' => 'Đã chuyển khoản hoàn đủ 175.000đ qua Vietcombank',
        ])->assertSessionHas('success');

        $this->assertSame('refunded', $order->fresh()->payment_status);
        $this->assertSame('refunded', $order->payment->fresh()->status);

        // Không cho hoàn tiền lần 2
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/refund")->assertSessionHas('error');

        // TC 82: Không cho bấm hoàn tiền đối với đơn đã hủy mà chưa thu tiền (COD unpaid cancelled)
        [, , , $unpaidCancelled] = $this->seedOrderFixture('cod', 'unpaid', 'cancelled');
        $this->actingAs($admin)->patch("/admin/orders/{$unpaidCancelled->id}/refund")->assertSessionHas('error');
        $this->assertSame('unpaid', $unpaidCancelled->fresh()->payment_status);
    }
}
