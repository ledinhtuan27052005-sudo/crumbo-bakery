<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Khởi tạo toàn bộ 15 bảng nghiệp vụ của Hệ thống Đặt món & Quản lý Đơn hàng
     * Tuân thủ chuẩn LAB 04 (Migrations) và LAB 06 (Foreign Keys & restrictOnDelete)
     */
    public function up(): void
    {
        // 1. Bảng users (Module 1)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->index();
            $table->string('password');
            $table->enum('role', ['customer', 'staff', 'admin'])->default('customer');
            $table->enum('status', ['active', 'locked'])->default('active');
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Bảng addresses (Module 1)
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('recipient_name', 120);
            $table->string('phone', 20);
            $table->string('address_line', 255);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 3. Bảng categories (Module 2)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['active', 'hidden'])->default('active');
            $table->timestamps();
        });

        // 4. Bảng foods (Module 2 — Ràng buộc restrictOnDelete theo LAB 06)
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 150)->index();
            $table->string('slug', 170)->unique();
            $table->text('description')->nullable();
            $table->string('image', 255)->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->enum('food_status', ['available', 'out_of_stock', 'discontinued'])->default('available');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 5. Bảng food_images (Module 2)
        Schema::create('food_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 6. Bảng food_options (Module 2 — Size & Topping)
        Schema::create('food_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->string('option_group', 60)->default('Topping');
            $table->string('option_name', 100);
            $table->decimal('extra_price', 12, 2)->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // 7. Bảng carts (Module 3)
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_id', 100)->nullable()->index();
            $table->timestamps();
        });

        // 8. Bảng cart_items (Module 3 — Kèm ghi chú riêng từng món item_note)
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->json('selected_options')->nullable();
            $table->string('item_note', 255)->nullable();
            $table->timestamps();
        });

        // 9. Bảng coupons (Module 3)
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->enum('discount_type', ['percent', 'fixed'])->default('fixed');
            $table->decimal('discount_value', 12, 2);
            $table->decimal('max_discount_amount', 12, 2)->nullable();
            $table->decimal('min_order_amount', 12, 2)->default(0);
            $table->unsignedInteger('usage_limit')->default(100);
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // 10. Bảng orders (Module 4 — Tách biệt 7 trạng thái order_status & 4 trạng thái payment_status)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->nullOnDelete();
            $table->string('recipient_name', 120);
            $table->string('phone', 20)->index();
            $table->string('delivery_address', 255);
            $table->enum('delivery_type', ['immediate', 'scheduled'])->default('immediate');
            $table->dateTime('delivery_time')->nullable();
            $table->text('order_note')->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_method', ['cod', 'vnpay', 'momo'])->default('cod');
            $table->enum('payment_status', ['unpaid', 'paid', 'refund_pending', 'refunded'])->default('unpaid');
            $table->enum('order_status', ['pending', 'confirmed', 'preparing', 'ready_to_ship', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->string('cancel_reason', 255)->nullable();
            $table->enum('cancelled_by', ['customer', 'admin'])->nullable();
            $table->timestamps();
        });

        // 11. Bảng order_items (Module 4 — Snapshot tên món, đơn giá & ghi chú riêng từng món)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods')->restrictOnDelete();
            $table->string('food_name', 150);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('note', 255)->nullable();
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        // 12. Bảng order_item_options (Module 4)
        Schema::create('order_item_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->string('option_group', 60)->default('Topping');
            $table->string('option_name', 100);
            $table->decimal('extra_price', 12, 2)->default(0);
            $table->timestamps();
        });

        // 13. Bảng order_status_history (Module 4 — Lịch sử 7 bước xử lý đơn)
        Schema::create('order_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('old_status', 30)->nullable();
            $table->string('new_status', 30);
            $table->string('note', 255)->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        // 14. Bảng payments (Module 5 — Giao dịch thanh toán & Hoàn tiền)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->enum('payment_method', ['cod', 'vnpay', 'momo'])->default('cod');
            $table->decimal('amount', 12, 2);
            $table->string('transaction_code', 100)->nullable();
            $table->enum('status', ['unpaid', 'paid', 'refund_pending', 'refunded'])->default('unpaid');
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });

        // 15. Bảng coupon_usages (Module 3)
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->timestamp('used_at')->useCurrent();
        });

        // 16. Bảng reviews (Module 6 — Đánh giá sao sau khi đơn Completed)
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->enum('status', ['visible', 'hidden'])->default('visible');
            $table->timestamps();
            $table->unique(['user_id', 'food_id', 'order_id'], 'uk_reviews_user_food_order');
        });

        // 17. Bảng store_settings (Module 6 — Giờ mở cửa & Phí giao hàng)
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 100)->unique();
            $table->text('setting_value');
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        // 18. Bảng newsletter_subscribers (Đăng ký nhận ưu đãi Newsletter & Quà sinh nhật)
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('contact', 150)->unique();
            $table->unsignedTinyInteger('birth_month')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_status_history');
        Schema::dropIfExists('order_item_options');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('food_options');
        Schema::dropIfExists('food_images');
        Schema::dropIfExists('foods');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('users');
    }
};
