<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Module1AuthProfileAddressTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'full_name' => 'Nguyễn Văn Khách',
            'email'     => 'khach' . uniqid() . '@example.com',
            'phone'     => '09' . str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT),
            'password'  => Hash::make('password123'),
            'role'      => 'customer',
            'status'    => 'active',
        ], $overrides));
    }

    // TC 1: Đăng ký tài khoản mới thành công với CAPTCHA đúng
    public function test_tc01_customer_can_register_with_valid_captcha(): void
    {
        $getRes = $this->get('/register');
        $getRes->assertStatus(200);
        $captcha = session('captcha_code');
        $this->assertNotEmpty($captcha);

        $res = $this->post('/register', [
            'name'                  => 'Trần Minh Anh',
            'phone'                 => '0912345678',
            'email'                 => 'minhanh@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'captcha'               => $captcha,
        ]);

        $res->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email'     => 'minhanh@example.com',
            'phone'     => '0912345678',
            'full_name' => 'Trần Minh Anh',
            'role'      => 'customer',
            'status'    => 'active',
        ]);
    }

    // TC 2: Không cho đăng ký trùng Email hoặc Số điện thoại
    public function test_tc02_register_blocks_duplicate_email_and_phone(): void
    {
        $this->createUser([
            'email' => 'dup@example.com',
            'phone' => '0901234567',
        ]);

        $this->get('/register');
        $captcha = session('captcha_code');

        $res = $this->post('/register', [
            'name'                  => 'Người Trùng',
            'phone'                 => '0901234567',
            'email'                 => 'dup@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'captcha'               => $captcha,
        ]);

        $res->assertSessionHasErrors(['email', 'phone']);
        $this->assertGuest();
    }

    // TC 3 & TC 4: Đăng ký thất bại khi mật khẩu ngắn, không khớp, sai CAPTCHA, hoặc bỏ trống
    public function test_tc03_tc04_register_validation_and_wrong_captcha(): void
    {
        $this->get('/register');
        $captcha = session('captcha_code');

        // Mật khẩu ngắn + không khớp
        $resShort = $this->post('/register', [
            'name'                  => 'Test',
            'phone'                 => '0987654321',
            'email'                 => 'short@example.com',
            'password'              => '123',
            'password_confirmation' => '456',
            'captcha'               => $captcha,
        ]);
        $resShort->assertSessionHasErrors(['password']);

        // Sai CAPTCHA
        $resWrongCaptcha = $this->post('/register', [
            'name'                  => 'Test',
            'phone'                 => '0987654321',
            'email'                 => 'wrongcap@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'captcha'               => 'ZZZZZ',
        ]);
        $resWrongCaptcha->assertSessionHasErrors(['captcha']);

        // Bỏ trống các trường bắt buộc
        $resEmpty = $this->post('/register', []);
        $resEmpty->assertSessionHasErrors(['name', 'phone', 'email', 'password', 'captcha']);
    }

    // TC 5, 6, 7, 8, 9, 10: Đăng nhập khách/admin, sai mật khẩu, tài khoản bị khóa, đăng xuất
    public function test_tc05_to_tc10_login_logout_and_locked_account_handling(): void
    {
        $customer = $this->createUser([
            'email'    => 'khach1@example.com',
            'password' => Hash::make('khach123'),
            'role'     => 'customer',
        ]);
        $admin = $this->createUser([
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
        $locked = $this->createUser([
            'email'    => 'locked@example.com',
            'password' => Hash::make('secret123'),
            'status'   => 'locked',
        ]);

        // TC 8: Sai mật khẩu
        $this->post('/login', ['email' => $customer->email, 'password' => 'wrongpass'])
            ->assertSessionHas('error');
        $this->assertGuest();

        // TC 9: Tài khoản bị khóa
        $this->post('/login', ['email' => $locked->email, 'password' => 'secret123'])
            ->assertSessionHas('error');
        $this->assertGuest();

        // TC 5 & TC 6: Khách hàng đăng nhập -> về Trang chủ, menu không chứa link admin
        $this->post('/login', ['email' => $customer->email, 'password' => 'khach123'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($customer);
        $this->get('/')->assertStatus(200)->assertDontSee('/admin/dashboard');

        // TC 10: Đăng xuất
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        // TC 7: Admin đăng nhập -> vào admin.dashboard
        $this->post('/login', ['email' => $admin->email, 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    // TC 11, 12, 13: Bảo mật phân quyền Guest / Customer / Admin
    public function test_tc11_to_tc13_rbac_and_auth_guards(): void
    {
        // TC 11 & 12: Guest bị chuyển về /login
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/my-orders')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');

        // TC 13: Customer vào trang Admin -> 403 Forbidden
        $customer = $this->createUser(['role' => 'customer']);
        $this->actingAs($customer)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/foods')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/users')->assertStatus(403);

        // Tài khoản đang bị khóa mà truy cập route có RoleMiddleware -> logout & redirect
        $lockedAdmin = $this->createUser(['role' => 'admin', 'status' => 'locked']);
        $this->actingAs($lockedAdmin)->get('/admin/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC 14, 15, 16: Cập nhật hồ sơ & Đổi mật khẩu
    public function test_tc14_to_tc16_profile_update_and_change_password(): void
    {
        $user = $this->createUser([
            'full_name' => 'Tên Cũ',
            'phone'     => '0911222333',
            'password'  => Hash::make('oldpass123'),
        ]);

        // TC 14: Cập nhật họ tên & SĐT
        $this->actingAs($user)
            ->put('/profile', ['name' => 'Tên Mới Đẹp', 'phone' => '0988777666'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id'        => $user->id,
            'full_name' => 'Tên Mới Đẹp',
            'phone'     => '0988777666',
        ]);

        // TC 16: Đổi mật khẩu sai mật khẩu hiện tại
        $this->actingAs($user)
            ->put('/profile/password', [
                'current_password'          => 'saimatkhau',
                'new_password'              => 'newpass123',
                'new_password_confirmation' => 'newpass123',
            ])
            ->assertSessionHas('error');

        // TC 15: Đổi mật khẩu thành công
        $this->actingAs($user)
            ->put('/profile/password', [
                'current_password'          => 'oldpass123',
                'new_password'              => 'newpass123',
                'new_password_confirmation' => 'newpass123',
            ])
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('newpass123', $user->password));
    }

    // TC 17, 18, 19, 20: Sổ địa chỉ CRUD + Bảo vệ IDOR chéo người dùng
    public function test_tc17_to_tc20_address_book_crud_and_idor_protection(): void
    {
        $user1 = $this->createUser();
        $user2 = $this->createUser();

        // TC 17: Thêm địa chỉ đầu tiên -> tự động is_default = true
        $this->actingAs($user1)->post('/profile/addresses', [
            'receiver_name'  => 'Nguyễn A',
            'receiver_phone' => '0912345678',
            'address_line'   => '123 Trịnh Văn Bô',
            'district'       => 'Nam Từ Liêm',
            'city'           => 'Hà Nội',
        ])->assertSessionHas('success');

        $addr1 = Address::where('user_id', $user1->id)->first();
        $this->assertNotNull($addr1);
        $this->assertTrue((bool) $addr1->is_default);

        // Thêm địa chỉ thứ 2 -> is_default = false
        $this->actingAs($user1)->post('/profile/addresses', [
            'receiver_name'  => 'Nguyễn B',
            'receiver_phone' => '0987654321',
            'address_line'   => '456 Cầu Giấy, Hà Nội',
        ])->assertSessionHas('success');

        $addr2 = Address::where('user_id', $user1->id)->where('id', '!=', $addr1->id)->first();
        $this->assertFalse((bool) $addr2->is_default);

        // TC 18: Sửa địa chỉ
        $this->actingAs($user1)->put("/profile/addresses/{$addr2->id}", [
            'receiver_name'  => 'Nguyễn B Đã Sửa',
            'receiver_phone' => '0987654322',
            'address_line'   => '999 Mỹ Đình, Hà Nội',
        ])->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('addresses', [
            'id'             => $addr2->id,
            'recipient_name' => 'Nguyễn B Đã Sửa',
            'address_line'   => '999 Mỹ Đình, Hà Nội',
        ]);

        // TC 19: Đặt địa chỉ 2 làm mặc định
        $this->actingAs($user1)->patch("/profile/addresses/{$addr2->id}/default")
            ->assertSessionHas('success');
        $this->assertFalse((bool) $addr1->fresh()->is_default);
        $this->assertTrue((bool) $addr2->fresh()->is_default);

        // IDOR: User 2 cố sửa/đặt mặc định/xóa địa chỉ của User 1 -> 403
        $this->actingAs($user2)->patch("/profile/addresses/{$addr2->id}/default")->assertStatus(403);
        $this->actingAs($user2)->delete("/profile/addresses/{$addr2->id}")->assertStatus(403);

        // TC 20: Xóa địa chỉ mặc định -> địa chỉ còn lại tự động thành mặc định
        $this->actingAs($user1)->delete("/profile/addresses/{$addr2->id}")
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('addresses', ['id' => $addr2->id]);
        $this->assertTrue((bool) $addr1->fresh()->is_default);
    }

    // TC 21 & TC 22: Admin tìm kiếm và khóa/mở khóa tài khoản khách hàng
    public function test_tc21_tc22_admin_user_search_and_lock_unlock(): void
    {
        $admin = $this->createUser(['role' => 'admin', 'full_name' => 'Admin Chủ Tiệm']);
        $customer = $this->createUser(['full_name' => 'Phạm Thu Hà', 'email' => 'thuha@example.com']);

        // TC 21: Tìm kiếm theo tên
        $this->actingAs($admin)
            ->get('/admin/users?keyword=Thu+Hà')
            ->assertStatus(200)
            ->assertSee('Phạm Thu Hà');

        // TC 22: Khóa & mở khóa tài khoản khách
        $this->actingAs($admin)->patch("/admin/users/{$customer->id}/toggle")->assertSessionHas('success');
        $this->assertSame('locked', $customer->fresh()->status);

        $this->actingAs($admin)->patch("/admin/users/{$customer->id}/toggle")->assertSessionHas('success');
        $this->assertSame('active', $customer->fresh()->status);

        // Không thể tự khóa Admin
        $this->actingAs($admin)->patch("/admin/users/{$admin->id}/toggle")->assertSessionHas('error');
        $this->assertSame('active', $admin->fresh()->status);
    }
}
