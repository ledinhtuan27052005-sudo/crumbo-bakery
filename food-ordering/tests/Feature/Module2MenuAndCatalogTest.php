<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Food;
use App\Models\FoodOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Module2MenuAndCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'full_name' => 'Admin Bakery',
            'email'     => 'admin_m2@example.com',
            'phone'     => '0901234567',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'status'    => 'active',
        ]);
    }

    private function seedCatalog(): array
    {
        $cat1 = Category::create(['name' => 'Bánh Croissant', 'slug' => 'banh-croissant', 'sort_order' => 1, 'status' => 'active']);
        $cat2 = Category::create(['name' => 'Bánh Tart', 'slug' => 'banh-tart', 'sort_order' => 2, 'status' => 'active']);

        $f1 = Food::create([
            'category_id' => $cat1->id,
            'name'        => 'Croissant Bơ Pháp',
            'slug'        => 'croissant-bo-phap',
            'description' => 'Giòn rụm thơm bơ Pháp',
            'price'       => 55000,
            'food_status' => 'available',
            'is_featured' => true,
        ]);
        $f2 = Food::create([
            'category_id' => $cat2->id,
            'name'        => 'Matcha Tart Kem Tươi',
            'slug'        => 'matcha-tart-kem-tuoi',
            'description' => 'Trà xanh Nhật Bản thanh mát',
            'price'       => 95000,
            'sale_price'  => 75000,
            'food_status' => 'available',
            'is_featured' => false,
        ]);
        $f3 = Food::create([
            'category_id' => $cat2->id,
            'name'        => 'Tart Dâu Hoàng Gia',
            'slug'        => 'tart-dau-hoang-gia',
            'description' => 'Dâu Đà Lạt tươi ngon',
            'price'       => 130000,
            'food_status' => 'out_of_stock',
            'is_featured' => false,
        ]);

        return [$cat1, $cat2, $f1, $f2, $f3];
    }

    // TC 23–25: Trang chủ hiển thị danh mục & sản phẩm
    public function test_tc23_to_tc25_home_page_renders_successfully(): void
    {
        $this->seedCatalog();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Croissant Bơ Pháp')
            ->assertSee('Matcha Tart Kem Tươi');
    }

    // TC 26–31: Trang thực đơn — tìm kiếm, lọc danh mục, khoảng giá, sắp xếp
    public function test_tc26_to_tc31_menu_search_filters_and_sorting(): void
    {
        [$cat1, $cat2, $f1, $f2, $f3] = $this->seedCatalog();

        // TC 26: Full menu
        $this->get('/menu')->assertStatus(200)->assertSee('Croissant Bơ Pháp')->assertSee('Matcha Tart Kem Tươi');

        // TC 27: Tìm theo từ khóa
        $this->get('/menu?keyword=Croissant')
            ->assertStatus(200)
            ->assertSee('Croissant Bơ Pháp')
            ->assertDontSee('Matcha Tart Kem Tươi');

        // TC 28: Lọc theo danh mục slug
        $this->get('/menu?category=banh-tart')
            ->assertStatus(200)
            ->assertSee('Matcha Tart Kem Tươi')
            ->assertDontSee('Croissant Bơ Pháp');

        // TC 29: Lọc theo khoảng giá preset (under_60, 60_100, over_100)
        $this->get('/menu?price_range=60_100')
            ->assertStatus(200)
            ->assertSee('Matcha Tart Kem Tươi')
            ->assertDontSee('Croissant Bơ Pháp')
            ->assertDontSee('Tart Dâu Hoàng Gia');

        $this->get('/menu?price_range=under_60')
            ->assertStatus(200)
            ->assertSee('Croissant Bơ Pháp')
            ->assertDontSee('Matcha Tart Kem Tươi');

        $this->get('/menu?price_range=over_100')
            ->assertStatus(200)
            ->assertSee('Tart Dâu Hoàng Gia')
            ->assertDontSee('Croissant Bơ Pháp');

        // TC 30: Sắp xếp tăng dần / giảm dần
        $this->get('/menu?sort=price_asc')
            ->assertStatus(200)
            ->assertSeeInOrder(['Croissant Bơ Pháp', 'Matcha Tart Kem Tươi', 'Tart Dâu Hoàng Gia']);

        $this->get('/menu?sort=price_desc')
            ->assertStatus(200)
            ->assertSeeInOrder(['Tart Dâu Hoàng Gia', 'Matcha Tart Kem Tươi', 'Croissant Bơ Pháp']);
    }

    // TC 32 & 33: Chi tiết món bánh, tùy chọn, đánh giá visible vs hidden, 404 slug sai
    public function test_tc32_tc33_food_detail_shows_options_visible_reviews_and_404_on_missing(): void
    {
        [$cat1, $cat2, $f1, $f2] = $this->seedCatalog();
        $user = $this->createAdmin();

        FoodOption::create([
            'food_id'      => $f2->id,
            'option_group' => 'Kích cỡ',
            'option_name'  => 'Size 20cm',
            'extra_price'  => 120000,
        ]);

        $order = Order::create([
            'order_code'       => 'ORD-REV-001',
            'user_id'          => $user->id,
            'recipient_name'   => 'Test',
            'phone'            => '0901234567',
            'delivery_address' => 'Hà Nội',
            'delivery_type'    => 'immediate',
            'subtotal'         => 75000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 90000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);

        Review::create([
            'user_id'  => $user->id,
            'food_id'  => $f2->id,
            'order_id' => $order->id,
            'rating'   => 5,
            'comment'  => 'Vị trà xanh siêu thơm ngon!',
            'status'   => 'visible',
        ]);

        $this->get('/menu/matcha-tart-kem-tuoi')
            ->assertStatus(200)
            ->assertSee('Size 20cm')
            ->assertSee('Vị trà xanh siêu thơm ngon!')
            ->assertSee('Tart Dâu Hoàng Gia'); // related food in same category

        $this->get('/menu/khong-ton-tai-slug')->assertStatus(404);
    }

    // TC 34–37: Admin CRUD Danh mục & chặn xóa danh mục còn món bánh
    public function test_tc34_to_tc37_admin_category_crud_and_restrict_delete(): void
    {
        $admin = $this->createAdmin();
        [$cat1] = $this->seedCatalog();

        // TC 34: Thêm danh mục mới
        $this->actingAs($admin)->post('/admin/categories', [
            'name'        => 'Bánh Trung Thu Pháp',
            'description' => 'Bộ sưu tập mùa thu',
            'sort_order'  => 3,
            'status'      => 'active',
        ])->assertRedirect(route('admin.categories.index'));

        $newCat = Category::where('slug', 'banh-trung-thu-phap')->first();
        $this->assertNotNull($newCat);

        // TC 35: Sửa danh mục
        $this->actingAs($admin)->put("/admin/categories/{$newCat->id}", [
            'name'        => 'Bánh Trung Thu Cao Cấp',
            'description' => 'Mô tả đã sửa',
            'sort_order'  => 1,
            'status'      => 'active',
        ])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $newCat->id, 'name' => 'Bánh Trung Thu Cao Cấp']);

        // TC 36: Không cho xóa danh mục đang có bánh bên trong
        $this->actingAs($admin)->delete("/admin/categories/{$cat1->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat1->id]);

        // TC 37: Xóa danh mục trống thành công
        $this->actingAs($admin)->delete("/admin/categories/{$newCat->id}")
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $newCat->id]);
    }

    // TC 38–46: Admin Quản lý Món bánh, giá KM < giá gốc, Options, Xóa mềm khi có lịch sử đơn
    public function test_tc38_to_tc46_admin_food_crud_options_and_history_protection(): void
    {
        $admin = $this->createAdmin();
        [$cat1, $cat2, $f1] = $this->seedCatalog();

        // TC 38: Tìm & lọc món bánh trong Admin
        $this->actingAs($admin)
            ->get('/admin/foods?keyword=Croissant&food_status=available')
            ->assertStatus(200)
            ->assertSee('Croissant Bơ Pháp');

        // TC 39: Đổi nhanh trạng thái sang out_of_stock
        $this->actingAs($admin)->patch("/admin/foods/{$f1->id}/status", [
            'food_status' => 'out_of_stock',
        ])->assertSessionHas('success');
        $this->assertSame('out_of_stock', $f1->fresh()->food_status);

        // TC 43: Báo lỗi khi sale_price >= price
        $this->actingAs($admin)->post('/admin/foods', [
            'name'        => 'Bánh Lỗi Giá',
            'category_id' => $cat1->id,
            'price'       => 50000,
            'sale_price'  => 65000,
            'food_status' => 'available',
        ])->assertSessionHasErrors(['sale_price']);

        // TC 42: Thêm món bánh mới thành công
        $this->actingAs($admin)->post('/admin/foods', [
            'name'        => 'Bánh Mousse Xoài',
            'category_id' => $cat1->id,
            'price'       => 85000,
            'sale_price'  => 75000,
            'food_status' => 'available',
            'description' => 'Xoài cát Hòa Lộc thơm ngọt',
        ])->assertRedirect(route('admin.foods.index'));

        $newFood = Food::where('name', 'Bánh Mousse Xoài')->first();
        $this->assertNotNull($newFood);

        // TC 44: Sửa món bánh
        $this->actingAs($admin)->put("/admin/foods/{$newFood->id}", [
            'name'        => 'Bánh Mousse Xoài Hoàng Kim',
            'category_id' => $cat2->id,
            'price'       => 90000,
            'sale_price'  => 80000,
            'food_status' => 'available',
            'description' => 'Cập nhật mới',
        ])->assertRedirect(route('admin.foods.index'));
        $this->assertDatabaseHas('foods', ['id' => $newFood->id, 'name' => 'Bánh Mousse Xoài Hoàng Kim']);

        // TC 45: Thêm & Xóa tùy chọn kích cỡ/phụ kiện
        $this->actingAs($admin)->post("/admin/foods/{$newFood->id}/options", [
            'option_group' => 'Kích cỡ',
            'option_name'  => 'Size 20cm',
            'extra_price'  => 120000,
        ])->assertSessionHas('success');
        $opt = FoodOption::where('food_id', $newFood->id)->first();
        $this->assertNotNull($opt);

        $this->actingAs($admin)->delete("/admin/foods/options/{$opt->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('food_options', ['id' => $opt->id]);

        // TC 46a: Xóa món chưa từng có đơn hàng -> xóa vĩnh viễn
        $this->actingAs($admin)->delete("/admin/foods/{$newFood->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('foods', ['id' => $newFood->id]);

        // TC 46b: Xóa món đã từng có trong order_items -> chuyển sang discontinued để bảo vệ hóa đơn cũ
        $order = Order::create([
            'order_code'       => 'ORD-PROTECT-01',
            'user_id'          => $admin->id,
            'recipient_name'   => 'A',
            'phone'            => '0901234567',
            'delivery_address' => 'HN',
            'delivery_type'    => 'immediate',
            'subtotal'         => 55000,
            'shipping_fee'     => 15000,
            'discount_amount'  => 0,
            'total_amount'     => 70000,
            'payment_method'   => 'cod',
            'payment_status'   => 'paid',
            'order_status'     => 'completed',
        ]);
        OrderItem::create([
            'order_id'   => $order->id,
            'food_id'    => $f1->id,
            'food_name'  => $f1->name,
            'price'      => 55000,
            'quantity'   => 1,
            'line_total' => 55000,
        ]);

        $this->actingAs($admin)->delete("/admin/foods/{$f1->id}")->assertSessionHas('error');
        $this->assertSame('discontinued', $f1->fresh()->food_status);
    }

    // Kiểm tra endpoint đăng ký nhận ưu đãi Newsletter
    public function test_newsletter_validation_and_schema_check(): void
    {
        // Validation sai định dạng email/SĐT -> 422
        $this->postJson('/newsletter', ['contact' => 'invalid-text'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        // Validation tháng sinh không hợp lệ -> 422
        $this->postJson('/newsletter', ['contact' => 'test@example.com', 'birth_month' => 15])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        // Kiểm tra bảng newsletter_subscribers đã tồn tại và POST /newsletter hoạt động đầy đủ
        $this->assertTrue(
            Schema::hasTable('newsletter_subscribers'),
            'Phát hiện thiếu bảng newsletter_subscribers trong migration 2026_11_13_000001_create_food_ordering_tables.php (HomeController::subscribeNewsletter đang query bảng này).'
        );

        // Đăng ký hợp lệ bằng Email + tháng sinh -> 200 & lưu DB
        $this->postJson('/newsletter', ['contact' => 'cake.lover@example.com', 'birth_month' => 8])
            ->assertStatus(200)
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['ok', 'message', 'codes']);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'contact'     => 'cake.lover@example.com',
            'birth_month' => 8,
        ]);

        // Đăng ký trùng contact -> updateOrInsert cập nhật tháng sinh không lỗi trùng khóa
        $this->postJson('/newsletter', ['contact' => 'cake.lover@example.com', 'birth_month' => 12])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'contact'     => 'cake.lover@example.com',
            'birth_month' => 12,
        ]);
        $this->assertSame(1, \Illuminate\Support\Facades\DB::table('newsletter_subscribers')->where('contact', 'cake.lover@example.com')->count());

        // Đăng ký hợp lệ bằng Số điện thoại không có birth_month -> 200
        $this->postJson('/newsletter', ['contact' => '0912345678'])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'contact'     => '0912345678',
            'birth_month' => null,
        ]);
    }
}
