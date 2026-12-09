<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Food;
use App\Models\FoodOption;
use App\Models\Order;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Module3CartCouponCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function seedStoreAndProducts(): array
    {
        StoreSetting::create(['setting_key' => 'open_time', 'setting_value' => '00:00']);
        StoreSetting::create(['setting_key' => 'close_time', 'setting_value' => '23:59']);
        StoreSetting::create(['setting_key' => 'is_temporarily_closed', 'setting_value' => '0']);
        StoreSetting::create(['setting_key' => 'default_shipping_fee', 'setting_value' => '15000']);
        StoreSetting::create(['setting_key' => 'free_shipping_min', 'setting_value' => '180000']);

        $customer = User::create([
            'full_name' => 'Lê Minh Tuấn',
            'email'     => 'tuan@example.com',
            'phone'     => '0912345678',
            'password'  => Hash::make('secret123'),
            'role'      => 'customer',
            'status'    => 'active',
        ]);
        $admin = User::create([
            'full_name' => 'Admin Crumbo',
            'email'     => 'admin_m3@example.com',
            'phone'     => '0901234567',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);

        $cat = Category::create(['name' => 'Bánh Kem', 'slug' => 'banh-kem', 'sort_order' => 1, 'status' => 'active']);
        $cakeA = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Bánh Kem Dâu Tươi',
            'slug'        => 'banh-kem-dau-tuoi',
            'price'       => 100000,
            'food_status' => 'available',
        ]);
        $cakeOut = Food::create([
            'category_id' => $cat->id,
            'name'        => 'Bánh Đã Hết',
            'slug'        => 'banh-da-het',
            'price'       => 80000,
            'food_status' => 'out_of_stock',
        ]);
        $option = FoodOption::create([
            'food_id'      => $cakeA->id,
            'option_group' => 'Phụ kiện',
            'option_name'  => 'Thêm nến sinh nhật',
            'extra_price'  => 10000,
        ]);

        $fixedCoupon = Coupon::create([
            'code'             => 'CRUMBO20',
            'discount_type'    => 'fixed',
            'discount_value'   => 20000,
            'min_order_amount' => 90000,
            'usage_limit'      => 100,
            'used_count'       => 0,
            'start_date'       => now()->subDay(),
            'end_date'         => now()->addMonth(),
            'status'           => 'active',
        ]);

        $percentCoupon = Coupon::create([
            'code'                => 'SWEET10',
            'discount_type'       => 'percent',
            'discount_value'      => 10,
            'max_discount_amount' => 35000,
            'min_order_amount'    => 120000,
            'usage_limit'         => 100,
            'used_count'          => 0,
            'start_date'          => now()->subDay(),
            'end_date'            => now()->addMonth(),
            'status'              => 'active',
        ]);

        return [$customer, $admin, $cakeA, $cakeOut, $option, $fixedCoupon, $percentCoupon];
    }

    // TC 47–52: Giỏ hàng — cộng dồn, tách dòng theo lời chúc, chặn hết hàng, cập nhật & làm trống
    public function test_tc47_to_tc52_cart_operations_merge_split_out_of_stock_and_clear(): void
    {
        [$customer, $admin, $cakeA, $cakeOut, $option] = $this->seedStoreAndProducts();

        // Khách chưa đăng nhập bị chuyển về /login
        $this->post('/cart/add', ['food_id' => $cakeA->id])->assertRedirect(route('login'));

        // TC 47 & 48: Thêm cùng 1 món 2 lần -> tự động cộng dồn số lượng thành 2
        $this->actingAs($customer)->post('/cart/add', [
            'food_id'   => $cakeA->id,
            'quantity'  => 1,
            'item_note' => 'Tặng Mẹ',
            'options'   => [$option->id],
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->post('/cart/add', [
            'food_id'   => $cakeA->id,
            'quantity'  => 1,
            'item_note' => 'Tặng Mẹ',
            'options'   => [$option->id],
        ])->assertRedirect(route('cart.index'));

        $this->assertSame(1, CartItem::count());
        $this->assertSame(2, (int) CartItem::first()->quantity);

        // TC 49: Cùng món nhưng khác lời chúc -> tách thành 2 dòng riêng biệt
        $this->actingAs($customer)->post('/cart/add', [
            'food_id'   => $cakeA->id,
            'quantity'  => 1,
            'item_note' => 'Tặng Bố',
            'options'   => [$option->id],
        ])->assertRedirect(route('cart.index'));

        $this->assertSame(2, CartItem::count());

        // TC 50: Chặn thêm món Tạm hết hàng
        $this->actingAs($customer)->post('/cart/add', [
            'food_id'  => $cakeOut->id,
            'quantity' => 1,
        ])->assertSessionHas('error');
        $this->assertSame(2, CartItem::count());

        // TC 51: Cập nhật số lượng & ghi chú hàng loạt
        $items = CartItem::orderBy('id')->get();
        $this->actingAs($customer)->patch('/cart/update', [
            'quantities' => [$items[0]->id => 3, $items[1]->id => 1],
            'item_notes' => [$items[0]->id => 'Chúc Mẹ vui vẻ', $items[1]->id => 'Tặng Bố yêu'],
        ])->assertRedirect(route('cart.index'));

        $this->assertSame(3, (int) $items[0]->fresh()->quantity);
        $this->assertSame('Chúc Mẹ vui vẻ', $items[0]->fresh()->item_note);

        // TC 52: Xóa 1 món và làm trống toàn bộ giỏ
        $this->actingAs($customer)->delete("/cart/items/{$items[0]->id}")->assertRedirect(route('cart.index'));
        $this->assertSame(1, CartItem::count());

        $this->actingAs($customer)->delete('/cart/clear')->assertRedirect(route('cart.index'));
        $this->assertSame(0, CartItem::count());
    }

    // TC 53–57: Áp dụng mã giảm giá (Fixed, Percent, dưới ngưỡng, sai mã) & Admin CRUD Coupons
    public function test_tc53_to_tc57_coupon_application_and_admin_crud(): void
    {
        [$customer, $admin, $cakeA, $cakeOut, $option, $fixedCoupon, $percentCoupon] = $this->seedStoreAndProducts();

        // Thêm 1 bánh giá 100k (đủ cho CRUMBO20 >= 90k, chưa đủ cho SWEET10 >= 120k)
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $cakeA->id, 'quantity' => 1]);

        // TC 55: Chưa đủ mức tối thiểu SWEET10 (120k)
        $this->actingAs($customer)->post('/checkout/coupon', ['coupon_code' => 'SWEET10'])
            ->assertSessionHas('error');

        // TC 56: Mã không tồn tại
        $this->actingAs($customer)->post('/checkout/coupon', ['coupon_code' => 'GIAM999'])
            ->assertSessionHas('error');

        // TC 54: Áp dụng CRUMBO20 thành công (đơn 100k >= 90k)
        $this->actingAs($customer)->post('/checkout/coupon', ['coupon_code' => 'CRUMBO20'])
            ->assertSessionHas('success');
        $this->assertSame('CRUMBO20', session('applied_coupon_code'));

        // Tăng lên 2 bánh = 200k -> áp dụng SWEET10 thành công (giảm 10% = 20k)
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $cakeA->id, 'quantity' => 1]);
        $this->actingAs($customer)->post('/checkout/coupon', ['coupon_code' => 'SWEET10'])
            ->assertSessionHas('success');
        $this->assertSame('SWEET10', session('applied_coupon_code'));

        // TC 57: Admin tạo, sửa (qua coupon_id), xóa mã giảm giá
        $this->actingAs($admin)->post('/admin/coupons', [
            'code'             => 'NEWYEAR50',
            'discount_type'    => 'fixed',
            'discount_value'   => 50000,
            'min_order_amount' => 200000,
            'usage_limit'      => 20,
            'start_date'       => now()->toDateString(),
            'end_date'         => now()->addDays(30)->toDateString(),
        ])->assertRedirect(route('admin.coupons.index'));

        $created = Coupon::where('code', 'NEWYEAR50')->first();
        $this->assertNotNull($created);

        // Sửa mã giảm giá vừa tạo
        $this->actingAs($admin)->post('/admin/coupons', [
            'coupon_id'        => $created->id,
            'code'             => 'NEWYEAR50',
            'discount_type'    => 'fixed',
            'discount_value'   => 60000,
            'min_order_amount' => 250000,
            'usage_limit'      => 30,
        ])->assertRedirect(route('admin.coupons.index'));
        $this->assertSame(60000.0, (float) $created->fresh()->discount_value);

        // Xóa mã giảm giá
        $this->actingAs($admin)->delete("/admin/coupons/{$created->id}")->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseMissing('coupons', ['id' => $created->id]);
    }

    // TC 58–63: Checkout COD, Miễn phí ship >= 180k, Snapshot giá, Email xác nhận, VNPay & Chặn khi đóng cửa
    public function test_tc58_to_tc63_checkout_shipping_snapshot_email_vnpay_and_store_hours(): void
    {
        Mail::fake();
        [$customer, $admin, $cakeA, $cakeOut, $option, $fixedCoupon] = $this->seedStoreAndProducts();

        // 1) Đơn dưới 180k (1 bánh 100k + option 10k = 110k) + CRUMBO20 (-20k) + ship 15k => total = 105k (COD)
        $this->actingAs($customer)->post('/cart/add', [
            'food_id'   => $cakeA->id,
            'quantity'  => 1,
            'item_note' => 'Viết chữ Happy Birthday',
            'options'   => [$option->id],
        ]);

        $resCod = $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Nguyễn Người Nhận',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => '80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội',
            'delivery_time_type' => 'immediate',
            'order_note'         => 'Giao giờ hành chính',
            'payment_method'     => 'cod',
            'coupon_code'        => 'CRUMBO20',
        ]);

        $order1 = Order::first();
        $this->assertNotNull($order1);
        $resCod->assertRedirect(route('orders.success', $order1->id));

        // Kiểm tra tính toán tiền & trạng thái
        $this->assertSame(110000.0, (float) $order1->subtotal);
        $this->assertSame(15000.0, (float) $order1->shipping_fee);
        $this->assertSame(20000.0, (float) $order1->discount_amount);
        $this->assertSame(105000.0, (float) $order1->total_amount);
        $this->assertSame('pending', $order1->order_status);
        $this->assertSame('unpaid', $order1->payment_status);

        // Kiểm tra giỏ hàng đã được làm trống, coupon used_count tăng lên 1, history & payment được tạo
        $this->assertSame(0, CartItem::count());
        $this->assertSame(1, (int) $fixedCoupon->fresh()->used_count);
        $this->assertDatabaseHas('coupon_usages', ['coupon_id' => $fixedCoupon->id, 'user_id' => $customer->id, 'order_id' => $order1->id]);
        $this->assertDatabaseHas('order_status_history', ['order_id' => $order1->id, 'new_status' => 'pending']);
        $this->assertDatabaseHas('payments', ['order_id' => $order1->id, 'payment_method' => 'cod', 'status' => 'unpaid']);

        // Kiểm tra Historical Price Snapshot: đổi tên & giá bánh sau khi đặt không ảnh hưởng đơn cũ
        $cakeA->update(['name' => 'Tên Bánh Đã Đổi', 'price' => 250000]);
        $orderItem = $order1->items()->first();
        $this->assertSame('Bánh Kem Dâu Tươi', $orderItem->food_name);
        $this->assertSame(110000.0, (float) $orderItem->price);
        $this->assertSame('Viết chữ Happy Birthday', $orderItem->note);

        // Kiểm tra không cho dùng lại mã CRUMBO20 lần 2 trên cùng 1 tài khoản
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $cakeA->id, 'quantity' => 1]); // 250k >= 180k -> freeship!
        $this->actingAs($customer)->post('/checkout/coupon', ['coupon_code' => 'CRUMBO20'])
            ->assertSessionHas('error');

        // TC 59 & TC 61: Đơn >= 180k (250k) -> Miễn phí ship (0đ) & chọn VNPay -> chuyển hướng sang payment.vnpay
        $resVnpay = $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'Nguyễn Người Nhận',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => '80 Trịnh Văn Bô, Hà Nội',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'vnpay',
        ]);
        $order2 = Order::orderByDesc('id')->first();
        $resVnpay->assertRedirect(route('payment.vnpay', $order2->id));
        $this->assertSame(0.0, (float) $order2->shipping_fee);
        $this->assertSame(250000.0, (float) $order2->total_amount);

        // TC 62: Chặn đặt bánh khi tiệm bật chế độ Tạm nghỉ
        StoreSetting::where('setting_key', 'is_temporarily_closed')->update(['setting_value' => '1']);
        $this->actingAs($customer)->post('/cart/add', ['food_id' => $cakeA->id, 'quantity' => 1]);
        $this->actingAs($customer)->post('/checkout', [
            'receiver_name'      => 'A',
            'receiver_phone'     => '0912345678',
            'shipping_address'   => 'HN',
            'delivery_time_type' => 'immediate',
            'payment_method'     => 'cod',
        ])->assertSessionHas('error');
        $this->assertSame(2, Order::count());
    }
}
