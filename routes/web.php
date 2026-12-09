<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\AddressController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Client\ReviewController as ClientReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| ĐỊNH TUYẾN HỆ THỐNG ĐẶT BÁNH & QUẢN LÝ ĐƠN HÀNG CRUMBO (6 MODULES)
|--------------------------------------------------------------------------
*/

// =========================================================================
// MODULE 1 (DUY ĐẠI): XÁC THỰC TÀI KHOẢN, HỒ SƠ CÁ NHÂN & SỔ ĐỊA CHỈ
// =========================================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

    Route::post('/profile/addresses', [AddressController::class, 'store'])->name('profile.addresses.store');
    Route::put('/profile/addresses/{address}', [AddressController::class, 'update'])->name('profile.addresses.update');
    Route::patch('/profile/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('profile.addresses.default');
    Route::delete('/profile/addresses/{address}', [AddressController::class, 'destroy'])->name('profile.addresses.destroy');
});

// =========================================================================
// MODULE 2 (THU PHƯƠNG): TRANG CHỦ, THỰC ĐƠN BÁNH NGỌT & CHI TIẾT BÁNH 3D
// =========================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

// =========================================================================
// MODULE 3 (LÊ ĐÌNH TUẤN): GIỎ BÁNH NGỌT, CHECKOUT (DB::TRANSACTION) & COUPON
// =========================================================================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'updateBulk'])->name('cart.update');
Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->whereNumber('item')->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon');

// =========================================================================
// MODULE 4 (ĐINH CHI): THEO DÕI ĐƠN HÀNG 7 BƯỚC & KHÁCH HỦY ĐƠN
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/payment/vnpay/{order}', [CheckoutController::class, 'vnpayGateway'])->name('payment.vnpay');
    Route::post('/payment/vnpay-return/{order}', [CheckoutController::class, 'vnpayReturn'])->name('payment.vnpay.return');
    Route::get('/orders/{id}/success', [CheckoutController::class, 'success'])->whereNumber('id')->name('orders.success');

    Route::get('/my-orders', [ClientOrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{id}', [ClientOrderController::class, 'show'])->whereNumber('id')->name('orders.show');
    Route::post('/my-orders/{order}/cancel', [ClientOrderController::class, 'cancel'])->name('orders.cancel');

    // =====================================================================
    // MODULE 6 (XUÂN HOAN - PHÍA KHÁCH): ĐÁNH GIÁ 1–5 SAO SAU KHI COMPLETED
    // =====================================================================
    Route::post('/my-orders/{order}/reviews', [ClientReviewController::class, 'store'])->name('orders.reviews.store');
});

// =========================================================================
// PHÂN HỆ VẬN HÀNH BẾP & ĐƠN HÀNG (DÀNH CHO STAFF & ADMIN - ROLE:ADMIN,STAFF)
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin,staff'])->group(function () {
    // Điều phối đơn hàng 7 bước, Bảng Kanban 4 cột & In Hóa đơn
    Route::get('/orders/kanban', [AdminOrderController::class, 'kanban'])->name('admin.orders.kanban');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->whereNumber('id')->name('admin.orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::get('/orders/{id}/invoice', [AdminOrderController::class, 'invoice'])->whereNumber('id')->name('admin.orders.invoice');

    // Xem danh sách món bánh & Đổi nhanh trạng thái tồn kho (Còn hàng / Tạm hết / Ngừng bán)
    Route::get('/foods', [AdminFoodController::class, 'index'])->name('admin.foods.index');
    Route::patch('/foods/{food}/status', [AdminFoodController::class, 'updateStatus'])->name('admin.foods.status');
});

// =========================================================================
// PHÂN HỆ QUẢN TRỊ CẤP CAO CHỈ DÀNH CHO CHỦ TIỆM (BẢO VỆ BỞI ROLE:ADMIN)
// =========================================================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Module 6 (Xuân Hoan): Dashboard thống kê, Xuất CSV & Cấu hình tiệm bánh
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/settings', [SettingController::class, 'edit'])->name('admin.settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Module 2 (Thu Phương): CRUD Danh mục bánh & CRUD Món bánh + Options
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/foods/create', [AdminFoodController::class, 'create'])->name('admin.foods.create');
    Route::get('/foods/{food}/edit', [AdminFoodController::class, 'edit'])->name('admin.foods.edit');
    Route::post('/foods', [AdminFoodController::class, 'store'])->name('admin.foods.store');
    Route::put('/foods/{food}', [AdminFoodController::class, 'update'])->name('admin.foods.update');
    Route::delete('/foods/{food}', [AdminFoodController::class, 'destroy'])->name('admin.foods.destroy');
    Route::post('/foods/{food}/options', [AdminFoodController::class, 'storeOption'])->name('admin.foods.options.store');
    Route::delete('/foods/options/{option}', [AdminFoodController::class, 'destroyOption'])->name('admin.foods.options.destroy');

    // Module 5 (Xuân Hoan): Đối soát Thanh toán & Xác nhận Hoàn tiền
    Route::patch('/orders/{order}/refund', [AdminPaymentController::class, 'confirmRefund'])->name('admin.orders.refund');

    // Module 3 (Lê Đình Tuấn): Quản lý Mã giảm giá (Coupons)
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('admin.coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('admin.coupons.store');
    Route::patch('/coupons/{coupon}/toggle', [AdminCouponController::class, 'toggleStatus'])->name('admin.coupons.toggle');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('admin.coupons.destroy');

    // Module 6 (Xuân Hoan): Kiểm duyệt Đánh giá sao
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::patch('/reviews/{review}/toggle', [AdminReviewController::class, 'toggleStatus'])->name('admin.reviews.toggle');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    // Module 1 (Duy Đại): Quản lý Tài khoản, Tạo Nhân viên Staff, Đổi Vai trò & Khóa/Mở tài khoản
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');
});
