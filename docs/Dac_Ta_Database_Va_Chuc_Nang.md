# TỔNG HỢP CHỨC NĂNG, CẤU TRÚC, CƠ SỞ DỮ LIỆU, SƠ ĐỒ & ĐỀ CƯƠNG BÀI TẬP LỚN PHP
**Đề tài:** Xây dựng Hệ thống Hỗ trợ Đặt món và Quản lý Đơn hàng (Mô hình một cửa hàng)  
**Học phần:** Lập trình Web với PHP & MySQL (*Web Programming with PHP & MySQL*)  
**Nền tảng kỹ thuật chuẩn hóa theo bộ Lab & Slide:** **Laravel 13 (`^13.0`) · PHP 8.3+ · Eloquent ORM · Migration & Seeder · Blade Template · MySQL (`utf8mb4_unicode_ci`) · Session/Flash · CSRF/CAPTCHA · Mail/PHPMailer**  
**Tài liệu căn cứ:**
- Chuỗi 6 bài thực hành: `LAB_01_Getting_Started_with_Laravel.docx` → `LAB_06_Eloquent_Relationships_va_Lop_hoc.docx` (cùng định hướng `LAB 07, 08`).
- Bộ 7 chương Slide bài giảng: `SILDE/Chapter1_2026_EAUT_EN.pptx` → `Chapter7_EN_DongA.pptx`.
- Hướng dẫn trình bày báo cáo: `Report_Presentation_Guidelines_EN.pdf` & `Report_Presentation_Guidelines_VI.docx`.

---

## PHẦN I. ĐỊNH HƯỚNG KIẾN TRÚC & ĐỐI CHIẾU KIẾN THỨC (6 BÀI LAB + 7 CHƯƠNG SLIDE)

### 1.1. Sơ đồ Kiến trúc Hệ thống 3 Tầng (Laravel 13 MVC & Eloquent ORM)

![Sơ đồ Kiến trúc Hệ thống 3 Tầng Laravel 13 MVC](diagrams/01_kien_truc_mvc.svg)

> **📌 TRỌNG TÂM KIẾN TRÚC:**  
> Dựa trên **Chương 6 của Slide** (trang 25–40) và chuỗi **LAB 01 → LAB 06**, hệ thống được xây dựng trên nền tảng **Laravel 13** theo kiến trúc MVC chuẩn:
> - **Điểm vào duy nhất (Front Controller):** `public/index.php` kết hợp `routes/web.php` quản lý toàn bộ URL tập trung mà không cần tạo các file `.php` rời rạc cho từng trang.
> - **Tầng Giao diện (Blade View):** Kế thừa khung trang `@extends('layouts.app')` / `@extends('layouts.admin')`, tách thanh điều hướng bằng `@include('partials.navigation')`, tự động escape chống XSS qua `{{ $var }}`, giữ dữ liệu form bằng `old()` và hiển thị lỗi bằng `@error`.
> - **Tầng Điều khiển & Nghiệp vụ (Controller + Service + Config):** Sử dụng **Resource Controller**, **Route Model Binding**, kiểm tra dữ liệu đầu vào bằng `$request->validate()` với thông báo tiếng Việt, kết hợp tệp cấu hình `config/food_ordering.php` để quản lý tập trung các danh mục trạng thái.
> - **Tầng Dữ liệu (Eloquent ORM + Migration + MySQL):** Quản lý cấu trúc 15 bảng bằng **Migrations**, tạo dữ liệu mẫu bằng **Seeders**, khai báo `#[Fillable([...])]`, thiết lập khóa ngoại `foreignId()->constrained()->restrictOnDelete()`, truy vấn quan hệ `hasMany()` / `belongsTo()`, đếm bản ghi `withCount()` và xử lý đặt hàng an toàn bằng `DB::transaction()`.

---

### 1.2. Bảng Ánh xạ 6 Bài Lab Thực hành (`LAB 01` → `LAB 06` + `07, 08`) vào Đề tài

| Bài Lab | Nội dung & Kỹ thuật cốt lõi trong Lab | Áp dụng trực tiếp vào Hệ thống Đặt món & Quản lý Đơn hàng |
| :--- | :--- | :--- |
| **LAB 01**<br>*Getting Started with Laravel* | • Khởi tạo `composer create-project laravel/laravel food-ordering "^13.0"`<br>• Chạy `php artisan serve`, kiểm tra `php artisan route:list`<br>• Tổ chức luồng `Route -> Controller -> View` (`PageController`) | • Khởi tạo dự án Laravel 13 `food-ordering`.<br>• Xây dựng `HomeController` hiển thị Trang chủ, giới thiệu cửa hàng, kiểm tra trạng thái hoạt động (*Đang mở cửa / Đã đóng cửa / Tạm nghỉ*). |
| **LAB 02**<br>*Routing, Controller & Blade View* | • Đặt tên route `->name()`, gom nhóm `Route::prefix()->name()->group()`<br>• Tham số động `/{slug}` kèm ràng buộc `->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')`<br>• Trả lỗi `abort(404)` khi không tìm thấy<br>• Blade Layout `@extends`, `@yield`, `@forelse ... @empty` | • Khai báo nhóm route thực đơn `/menu` (`menu.index`) và chi tiết món `/menu/{slug}` (`menu.show`) có ràng buộc regex cho `slug`.<br>• Trả về HTTP `404` chuẩn khi khách truy cập món ăn không tồn tại hoặc đã bị ẩn.<br>• Hiển thị danh sách món bằng `@forelse ($foods as $food)` và tái sử dụng layout. |
| **LAB 03**<br>*Blade Layout, Form & Validation* | • Tách giao diện chung `@include('partials.navigation')`<br>• Form POST kèm `@csrf`, giữ giá trị cũ bằng `old()`, báo lỗi `@error` + `aria-invalid="true"`<br>• `$request->validate()` với `Rule::in()`, `regex`, thông báo tiếng Việt<br>• Flash session `redirect()->route(...)->with('...', ...)` | • Xây dựng các biểu mẫu: Thêm giỏ hàng (kèm ghi chú riêng từng món), Đặt hàng (`Checkout`), Đánh giá món ăn (`Review`), Đăng ký/Đăng nhập.<br>• Kiểm tra SĐT (`regex:/^0[0-9]{9}$/`), kiểm tra phương thức thanh toán và khung giờ giao hàng bằng `Rule::in(array_keys(config('food_ordering.payment_methods')))`.<br>• Sau khi đặt hàng hợp lệ, chuyển hướng sang trang `orders.success` kèm Flash Session hiển thị thông tin xác nhận đơn hàng. |
| **LAB 04**<br>*Model, Migration & MySQL* | • Tạo CSDL `utf8mb4_unicode_ci`, cấu hình `.env` (`DB_CONNECTION=mysql`)<br>• `php artisan make:model ... -m`, viết `up()` và `down()`<br>• Khai báo `#[Fillable([...])]` trên Model Eloquent<br>• Lưu cấu hình dùng chung trong `config/*.php` (`config(...)`)<br>• Tạo dữ liệu mẫu bằng `Seeder` & kiểm tra bằng `tinker` | • Thiết kế hệ thống **Migrations** cho 15 bảng trong CSDL `food_ordering`.<br>• Tạo tệp cấu hình `config/food_ordering.php` lưu **7 trạng thái đơn hàng**, **4 trạng thái thanh toán**, **3 trạng thái bán của món ăn** để dùng thống nhất trong Controller, Validation và Blade View.<br>• Viết `DatabaseSeeder` (`CategorySeeder`, `FoodSeeder`, `UserSeeder`, `CouponSeeder`) tạo sẵn dữ liệu mẫu để demo ngay. |
| **LAB 05**<br>*Eloquent ORM & CRUD* | • Khai báo `Route::resource(...)` (7 action chuẩn)<br>• Nhận đối tượng tự động bằng **Route Model Binding**<br>• Dùng chung 1 file `form.blade.php` cho cả `create` và `edit` (`@method('PUT')`)<br>• Kiểm tra trùng khi sửa bằng `Rule::unique(...)->ignore($model)` | • Áp dụng `Route::resource` cho trang Quản trị Danh mục (`AdminCategoryController`), Quản trị Món ăn (`AdminFoodController`), Quản trị Mã giảm giá (`AdminCouponController`) và Sổ địa chỉ (`AddressController`).<br>• Dùng chung `resources/views/admin/foods/form.blade.php` cho cả Thêm món và Sửa món; kiểm tra trùng `slug` món ăn bằng `Rule::unique('foods', 'slug')->ignore($food)`. |
| **LAB 06**<br>*Eloquent Relationships* | • Thêm khóa ngoại bằng Migration: `$table->foreignId(...)->constrained(...)->restrictOnDelete()`<br>• Khai báo quan hệ `HasMany` (`hasMany`) và `BelongsTo` (`belongsTo`)<br>• Đếm số bản ghi con bằng `withCount(...)`<br>• Lọc và hiển thị danh sách con theo bản ghi cha | • Thiết lập khóa ngoại `categories -> foods` với `restrictOnDelete()` (chặn xóa danh mục khi đang có món ăn, giống hệt chặn xóa lớp học đang có sinh viên ở LAB 06).<br>• Khai báo đầy đủ quan hệ `hasMany` / `belongsTo` giữa `Category - Food - FoodOption`, `User - Address - Order - Review`, `Order - OrderItem - OrderStatusHistory - Payment`.<br>• Dùng `Category::withCount('foods')` để hiển thị số lượng món của từng danh mục. |
| **LAB 07 & 08**<br>*(Lộ trình mở rộng trong LAB 01 + Chương 5, 7 Slide)* | • Xác thực người dùng (Authentication) & Phân quyền (Middleware)<br>• Upload file ảnh, Gửi Email, Bảo mật CSRF/CAPTCHA<br>• Hoàn thiện ứng dụng thực tế & Kiểm thử | • Đăng ký/Đăng nhập, tạo `RoleMiddleware` phân quyền `customer` và `admin`.<br>• Lưu giỏ hàng Session/DB, đặt hàng bằng `DB::transaction()`, điều phối 7 trạng thái đơn trên bảng **Kanban** (JSON API), in hóa đơn và gửi email xác nhận đơn hàng. |

---

### 1.3. Bảng Ánh xạ 7 Chương Slide Bài giảng (`SILDE`) vào Đề tài

| Chương Slide | Nội dung lý thuyết trong Slide | Hiện thực hóa trong Dự án Laravel Đặt món & Quản lý Đơn hàng |
| :--- | :--- | :--- |
| **Chapter 1**<br>*Intro & AI in Web* | Kiến trúc Web 3 tầng; Quy trình phát triển 6 bước; Nguyên tắc dùng AI (`Prompt -> Review -> Refactor -> Test -> Deploy`) | Tổ chức dự án chuẩn 3 tầng; kiểm soát chặt chẽ code sinh bởi AI (đảm bảo đúng chuẩn Laravel 13, Eloquent, không lỗ hổng bảo mật). |
| **Chapter 2**<br>*PHP 8, Form, Upload, Exception, Network* | Biến siêu toàn cục, HTTP Status Codes (`200, 201, 302, 403, 404, 422`), Upload file, Ngoại lệ `try-catch`, chống XSS, Debug bằng Network Tab | Xử lý upload ảnh món ăn (`$request->file('image')->store('foods', 'public')`), kiểm tra định dạng `.jpg/.png/.webp` & kích thước; bọc giao dịch đặt hàng trong `try-catch` + `Log::error()`; kiểm tra mã HTTP qua tab Network. |
| **Chapter 3**<br>*OOP in PHP 8* | Class, Object, Typed Properties, Encapsulation, Inheritance, Namespace, Autoloading PSR-4 | Toàn bộ Models, Controllers, Middleware, Services và Requests sử dụng Namespace `App\...`, kế thừa lớp cơ sở của Laravel và khai báo kiểu dữ liệu trả về tường minh (`: View`, `: RedirectResponse`, `: HasMany`, `: BelongsTo`). |
| **Chapter 4**<br>*MySQL & PDO* | Thiết kế CSDL trên phpMyAdmin (`utf8mb4`), kiểu dữ liệu `DECIMAL`, Prepared Statements chống SQLi, Tìm kiếm, Phân trang, Transaction | Eloquent ORM và Query Builder sử dụng 100% PDO Prepared Statements bên dưới; tìm kiếm món ăn theo từ khóa, lọc theo danh mục/khoảng giá, phân trang bằng `->paginate(9)` và đặt hàng bằng `DB::transaction()`. |
| **Chapter 5**<br>*Web Processing Techniques* | Session & Cookie (Login, Giỏ hàng Session, Cookie Theme), Email (PHPMailer/SMTP), CAPTCHA, `.htaccess`, CSRF Token, Auth Token & JSON API | Lưu giỏ hàng trong Session (kèm ghi chú từng món); lưu chế độ Sáng/Tối bằng Cookie; tích hợp CAPTCHA khi đăng ký; bảo vệ mọi form POST bằng `@csrf`; gửi email hóa đơn HTML; xây dựng JSON API cho giỏ hàng & bảng Kanban. |
| **Chapter 6**<br>*MVC & Laravel Framework* | Vấn đề của code truyền thống, luồng Request MVC, Front Controller, **Laravel Routing, Blade, Migration, Eloquent ORM** (Slide 25–40) | Ứng dụng trọn vẹn bộ khung Laravel 13 từ Routing, Middleware, Controller, Blade Template đến Migration và Eloquent ORM. |
| **Chapter 7**<br>*Website Admin & Security* | Quản trị cPanel, Domain/DNS, phpMyAdmin Backup/Restore, Security Checklist (Slide 26), User Guide, tích hợp Facebook Plugin/Share | Xuất file backup `.sql` + Seeder; tuân thủ đầy đủ Security Checklist (chống SQLi, XSS, CSRF, IDOR); viết tài liệu Hướng dẫn sử dụng (User Guide); tích hợp nút **Facebook Share** trên trang Chi tiết món ăn. |

---

## PHẦN II. TỔNG HỢP CHI TIẾT CHỨC NĂNG & QUY TRÌNH NGHIỆP VỤ

### 2.1. Giới hạn Phạm vi Chức năng (Mô hình Một Cửa hàng – Single-Store F&B)

- **Nhóm chức năng Bắt buộc (Cốt lõi):**
  1. **Quản lý tài khoản & phân quyền:** Đăng ký (kèm CAPTCHA), đăng nhập, đăng xuất, cập nhật hồ sơ, đổi mật khẩu, quản lý sổ địa chỉ giao hàng; phân quyền rõ `Khách hàng (customer)` và `Quản trị viên (admin)`.
  2. **Quản lý danh mục & thực đơn món ăn (CRUD + Upload):** Thêm, sửa, ẩn/xóa danh mục (chặn xóa danh mục đang có món bằng `restrictOnDelete`); thêm, sửa món ăn, upload ảnh, đổi nhanh **3 trạng thái bán** (*Còn hàng / Hết hàng / Ngừng bán*).
  3. **Thực đơn, tìm kiếm, lọc & kiểm tra điều kiện bán:** Hiển thị trạng thái cửa hàng (*Đang mở cửa / Đã đóng cửa / Tạm nghỉ*), tìm kiếm tên món, lọc theo danh mục & khoảng giá, phân trang; khóa đặt món khi hết hàng hoặc ngoài giờ mở cửa.
  4. **Giỏ hàng & ghi chú chế biến riêng từng món:** Thêm/sửa/xóa món trong giỏ, nhập ghi chú riêng cho từng món (VD: *không hành, ít cay, ít đá*), tự động đồng bộ lại giá mới nhất từ CSDL.
  5. **Đặt hàng (`DB::transaction`) & tính phí giao hàng:** Chọn địa chỉ, chọn thời gian nhận (*Giao ngay / Hẹn giờ*), tính phí giao hàng (`shipping_fee`), áp mã giảm giá, sinh mã đơn hàng riêng (`order_code`), lưu cố định tên món & đơn giá lúc đặt vào `order_items`.
  6. **Quản lý & điều phối đơn hàng theo 7 trạng thái:** Chuẩn hóa 7 bước xử lý đơn hàng tách biệt hoàn toàn với 4 trạng thái thanh toán; bảng điều phối **Kanban 4 cột**; bắt buộc nhập lý do khi từ chối/hủy đơn (`cancel_reason`); lưu lịch sử chuyển trạng thái (`order_status_history`); **Xem và In hóa đơn**.
- **Nhóm chức năng Nên có (Khuyến nghị thực hiện để đạt điểm tối đa):**
  - **Đánh giá & nhận xét món ăn (`reviews`):** Khách hàng chấm điểm `1–5 sao` và viết nhận xét cho món ăn sau khi đơn hàng đạt trạng thái `6. Hoàn thành`; Admin kiểm duyệt/ẩn đánh giá vi phạm.
  - **Thanh toán trực tuyến (VNPay / MoMo Sandbox hoặc QR) & Quản lý hoàn tiền:** Tách trạng thái thanh toán (`Chưa thanh toán / Đã thanh toán / Chờ hoàn tiền / Đã hoàn tiền`), xử lý callback chữ ký số và cập nhật hoàn tiền khi đơn đã trả tiền bị hủy.
  - **Gửi Email xác nhận đơn hàng tự động:** Gửi email HTML qua Laravel Mail / PHPMailer ngay khi tạo đơn thành công.
- **Nhóm chức năng Có thể bổ sung (Mở rộng):**
  - **Mã giảm giá (`coupons` & `coupon_usages`)**, **Tùy chọn Size / Topping (`food_options` & `order_item_options`)**, và **Xuất báo cáo doanh thu ra file Excel/CSV**.
- **Nhóm chức năng Không đưa vào phạm vi (Tránh dàn trải):**
  - Không làm sàn đa cửa hàng (Multi-vendor), không làm app riêng cho Shipper hay định vị bản đồ GPS thời gian thực, không làm Live Chat hay AI gợi ý món.

---

### 2.2. Sơ đồ Ca sử dụng Tổng quát (Use Case Diagram)

![Sơ đồ Ca sử dụng Tổng quát Use Case Diagram](diagrams/04_use_case_diagram.svg)

---

### 2.3. Chi tiết Chức năng Phân hệ Khách vãng lai (`Guest` — Chưa đăng nhập)

| STT | Chức năng | Mô tả chi tiết xử lý (Theo chuẩn Laravel Lab 01–06) | Route & Controller | Bảng CSDL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Xem Trang chủ & Trạng thái cửa hàng** | Hiển thị banner, danh mục kèm số lượng món (`Category::withCount('foods')`), danh sách món nổi bật (`is_featured = 1`) và thông báo trạng thái cửa hàng thời gian thực (*Đang mở cửa / Đã đóng cửa / Tạm nghỉ*). | `GET /` (`home`)<br>`HomeController@index` | `store_settings`, `categories`, `foods` |
| 2 | **Xem Thực đơn, Tìm kiếm, Lọc & Phân trang** | Tìm kiếm theo từ khóa tên món (`LIKE`), lọc theo `category` slug, lọc theo khoảng giá, sắp xếp giá tăng/giảm và phân trang bằng Eloquent `paginate()`. Hiển thị rõ nhãn **Còn hàng / Tạm hết hàng / Ngừng bán**. | `GET /menu` (`menu.index`)<br>`MenuController@index` | `categories`, `foods` |
| 3 | **Xem Chi tiết món ăn & Đánh giá** | Nhận `{slug}` từ URL có ràng buộc regex (LAB 02), trả về `404` nếu không tồn tại. Hiển thị ảnh, mô tả, tùy chọn Size/Topping, điểm sao trung bình, danh sách bình luận (`reviews` có `status = 'visible'`) và nút **Chia sẻ Facebook**. | `GET /menu/{slug}` (`menu.show`)<br>`MenuController@show` | `foods`, `food_options`, `reviews`, `users` |
| 4 | **Thao tác thử Giỏ hàng Session** | Cho phép thêm món còn hàng vào giỏ Session, tăng/giảm số lượng, chọn Size/Topping và nhập **ghi chú chế biến riêng cho từng món**. Khi bấm Thanh toán sẽ yêu cầu đăng nhập. | `GET /cart`, `POST /cart/add`<br>`CartController` | `foods`, `food_options` |
| 5 | **Đăng ký tài khoản (Kèm CAPTCHA)** | Form đăng ký dùng `@csrf`, `old()`, `@error` (LAB 03). Kiểm tra email duy nhất (`Rule::unique('users', 'email')`), SĐT đúng định dạng, xác thực mã **CAPTCHA** lưu trong Session và mã hóa mật khẩu bằng `Hash::make()`. | `GET /register`, `POST /register`<br>`AuthController@register` | `users` |
| 6 | **Đăng nhập tài khoản** | Xác thực thông tin đăng nhập, kiểm tra tài khoản không bị khóa (`status === 'active'`), tái tạo Session chống Session Fixation và điều hướng theo `role` (`customer` hoặc `admin`). | `GET /login`, `POST /login`<br>`AuthController@login` | `users` |

---

### 2.4. Chi tiết Chức năng Phân hệ Khách hàng đã đăng nhập (`Customer`)

| STT | Chức năng | Mô tả chi tiết xử lý (Theo chuẩn Laravel Lab 03–06) | Route & Controller | Bảng CSDL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Quản lý Hồ sơ & Đổi mật khẩu** | Cập nhật Họ tên, SĐT; đổi mật khẩu mới (bắt buộc xác nhận đúng mật khẩu hiện tại). Hiển thị thông báo qua Flash Session (`with('success', ...)`). | `GET /profile`, `PUT /profile`<br>`ProfileController` | `users` |
| 2 | **Quản lý Sổ địa chỉ nhận hàng** | Thêm, sửa, xóa địa chỉ nhận hàng và đặt địa chỉ mặc định (`is_default = 1`) để tự động điền khi đặt món. | `Route::resource('addresses', AddressController::class)` | `addresses` |
| 3 | **Giỏ hàng & Ghi chú riêng từng món** | • Đồng bộ giỏ hàng giữa `Session` và bảng `carts`, `cart_items`.<br>• Cho phép nhập **ghi chú chế biến riêng từng phần món** (VD: *1 phần cơm gà không hành, 1 phần ít cay*).<br>• **Tự động đồng bộ giá & trạng thái bán:** Trước khi đặt, hệ thống truy vấn lại bảng `foods`; nếu quán vừa đổi giá thì cập nhật lại giá mới nhất, nếu món vừa chuyển sang *Hết hàng / Ngừng bán* thì cảnh báo yêu cầu bỏ món đó. | `CartController`<br>`CartApiController` | `carts`, `cart_items`, `foods`, `food_options` |
| 4 | **Đặt hàng (`DB::transaction`) & Tính phí giao hàng** | • Kiểm tra cửa hàng đang trong giờ mở cửa và không tạm nghỉ.<br>• Chọn địa chỉ nhận, chọn hình thức giao (**Giao ngay** hoặc **Hẹn giờ nhận món**), nhập ghi chú chung toàn đơn (`order_note`).<br>• Kiểm tra và áp dụng **Mã giảm giá (`Coupon`)**, tự động cộng **Phí giao hàng (`shipping_fee`)** và tính `total_amount` ở phía Server.<br>• Thực thi **`DB::transaction()`**: Sinh mã đơn duy nhất (`order_code`, VD `ORD-20261113-0001`), lưu bảng `orders`, lưu `order_items` (**cố định `food_name` và `price` tại thời điểm đặt** kèm `note` từng món), lưu `order_status_history` (bước 1 `pending`), ghi `coupon_usages`, làm trống giỏ hàng và gửi email xác nhận.<br>• Chuyền hướng sang **Trang Đặt hàng thành công (`orders.success`)** kèm Flash Session (đúng luồng LAB 03 & LAB 04). | `GET /checkout`<br>`POST /checkout`<br>`GET /orders/{order}/success`<br>`CheckoutController` | `orders`, `order_items`, `order_item_options`, `order_status_history`, `coupons`, `coupon_usages`, `carts` |
| 5 | **Thanh toán COD & Trực tuyến (VNPay / MoMo Sandbox)** | • **COD:** Tạo đơn với `payment_status = 'unpaid'`, thu tiền khi giao thành công.<br>• **Trực tuyến:** Tạo URL thanh toán có chữ ký số (`Secure Hash`), xác minh chữ ký khi nhận `Return URL` / `IPN Callback`, lưu mã giao dịch vào bảng `payments` và cập nhật `payment_status = 'paid'`. | `PaymentController@vnpayReturn`<br>`PaymentController@vnpayIpn` | `orders`, `payments` |
| 6 | **Theo dõi Tiến trình 7 Trạng thái Đơn hàng** | • Xem danh sách lịch sử đơn hàng của cá nhân (lọc theo trạng thái, phân trang).<br>• Kiểm tra quyền sở hữu (`$order->user_id === auth()->id()`, trả `403` nếu xem đơn người khác).<br>• Hiển thị thanh tiến trình trực quan qua **7 bước trạng thái** kèm thời gian chi tiết từ `order_status_history`, tách biệt rõ `order_status` và `payment_status`. | `GET /my-orders`<br>`GET /my-orders/{order}`<br>`OrderController` | `orders`, `order_items`, `order_status_history`, `payments` |
| 7 | **Hủy đơn hàng hợp lệ theo điều kiện** | • Khách hàng **chỉ được phép hủy đơn** khi `order_status === 'pending'` (1. Chờ xác nhận) và bắt buộc chọn/nhập lý do hủy (`cancel_reason`).<br>• Nếu đơn đã chuyển sang `confirmed` hoặc `preparing`, hệ thống chặn thao tác hủy.<br>• Nếu đơn bị hủy mà đã thanh toán trực tuyến (`paid`), hệ thống tự động chuyển `payment_status` sang **`refund_pending` (Chờ hoàn tiền)**. | `POST /my-orders/{order}/cancel`<br>`OrderController@cancel` | `orders`, `order_status_history`, `payments` |
| 8 | **Đánh giá & Nhận xét món ăn (`Reviews`)** | Chỉ khi đơn hàng đạt trạng thái `6. Hoàn thành (completed)`, khách hàng mới được chấm điểm `1–5 sao` và viết nhận xét cho món ăn thuộc đơn hàng đó (mỗi món trong 1 đơn chỉ đánh giá 1 lần). | `POST /my-orders/{order}/reviews`<br>`ReviewController@store` | `reviews`, `orders`, `order_items` |

---

### 2.5. Chi tiết Chức năng Phân hệ Quản trị viên (`Admin` — Chủ cửa hàng)

| STT | Chức năng | Mô tả chi tiết xử lý (Theo chuẩn Laravel Lab 05–06) | Route & Controller | Bảng CSDL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Dashboard Thống kê & Xuất báo cáo** | Thống kê doanh thu hôm nay / tuần / tháng (tính trên đơn đã hoàn thành), tổng số đơn theo 7 trạng thái, số đơn mới chờ xác nhận, top món ăn bán chạy nhất, biểu đồ doanh thu trực quan. Hỗ trợ xuất báo cáo đơn hàng & doanh thu ra file CSV/Excel. | `GET /admin/dashboard`<br>`GET /admin/reports/export`<br>`Admin\DashboardController` | `orders`, `order_items`, `foods`, `users` |
| 2 | **Cấu hình Vận hành Cửa hàng** | Cài đặt **Giờ mở cửa (`open_time`)**, **Giờ đóng cửa (`close_time`)**, bật/tắt nhanh chế độ **Tạm ngừng nhận đơn (`is_temporarily_closed`)**, cấu hình **Phí giao hàng mặc định (`default_shipping_fee`)** và ngưỡng miễn phí giao hàng. | `GET /admin/settings`<br>`PUT /admin/settings`<br>`Admin\SettingController` | `store_settings` |
| 3 | **Quản lý Danh mục món ăn (Resource CRUD + `withCount`)** | Áp dụng `Route::resource` (LAB 05) và `Category::withCount('foods')` (LAB 06). Dùng chung `categories/form.blade.php` cho Thêm & Sửa. Chặn xóa danh mục đang có món ăn nhờ khóa ngoại `restrictOnDelete()`. | `Route::resource('admin/categories', AdminCategoryController::class)` | `categories`, `foods` |
| 4 | **Quản lý Món ăn, Upload ảnh & Tình trạng bán** | • Áp dụng `Route::resource` + Route Model Binding (`Food $food`). Dùng chung `foods/form.blade.php` cho Thêm & Sửa; kiểm tra trùng `slug` bằng `Rule::unique('foods', 'slug')->ignore($food)` (LAB 05).<br>• Upload hình ảnh món ăn an toàn vào `storage/app/public/foods`.<br>• Quản lý tùy chọn Size/Topping (`food_options`).<br>• **Đổi nhanh 3 trạng thái bán:** *Còn hàng (`available`)*, *Hết hàng (`out_of_stock`)*, *Ngừng bán (`discontinued`)*. | `Route::resource('admin/foods', AdminFoodController::class)`<br>`PATCH /admin/foods/{food}/status` | `foods`, `food_options`, `categories` |
| 5 | **Quản lý Đơn hàng & Bảng điều phối Kanban (7 Trạng thái)** | • Tìm kiếm đơn theo `order_code`, tên khách, SĐT; lọc theo `order_status` và `payment_status`; phân trang.<br>• **Bảng điều phối đơn hàng Kanban 4 cột trực quan:** *Chờ xác nhận → Đang chuẩn bị → Chờ giao hàng → Đang giao* (cập nhật nhanh qua JSON API).<br>• Kiểm soát chặt trình tự chuyển tiếp 7 trạng thái; khóa sửa/xóa khi đơn đã `Hoàn thành`.<br>• **Từ chối / Hủy đơn phía cửa hàng:** Bắt buộc nhập lý do từ chối (`cancel_reason`), ghi lịch sử `order_status_history` và tự chuyển đơn đã trả tiền online sang `Chờ hoàn tiền`. | `GET /admin/orders`<br>`GET /admin/orders/kanban`<br>`GET /admin/orders/{order}`<br>`PATCH /admin/orders/{order}/status`<br>`Admin\AdminOrderController` | `orders`, `order_items`, `order_status_history`, `payments` |
| 6 | **Xem và In Hóa đơn (Printable Invoice)** | Tạo giao diện phiếu in chuẩn cho nhà bếp và giao hàng: hiển thị mã đơn `order_code`, thông tin người nhận, khung giờ giao, danh sách món, **ghi chú chế biến riêng từng món**, ghi chú chung, phí giao hàng, giảm giá và tổng tiền cần thu. | `GET /admin/orders/{order}/invoice`<br>`Admin\AdminOrderController@invoice` | `orders`, `order_items`, `store_settings` |
| 7 | **Quản lý Thanh toán & Hoàn tiền** | Xác nhận đã thu tiền (`unpaid -> paid`) cho đơn COD khi giao thành công; xác nhận hoàn tất hoàn tiền (`refund_pending -> refunded`) cho các đơn thanh toán online bị hủy/từ chối. | `PATCH /admin/orders/{order}/payment`<br>`Admin\AdminPaymentController` | `payments`, `orders` |
| 8 | **Quản lý Mã giảm giá, Khách hàng & Kiểm duyệt Đánh giá** | • CRUD mã giảm giá (`coupons`).<br>• Xem danh sách khách hàng kèm tổng số đơn đã đặt (`User::withCount('orders')` – LAB 06), khóa/mở khóa tài khoản.<br>• Xem và ẩn/hiện (`visible / hidden`) các đánh giá món ăn. | `Admin\AdminCouponController`<br>`Admin\AdminUserController`<br>`Admin\AdminReviewController` | `coupons`, `users`, `reviews` |

---

### 2.6. Quy trình 7 Trạng thái Đơn hàng (`order_status`) & 4 Trạng thái Thanh toán (`payment_status`)

![Sơ đồ Vòng đời 7 Trạng thái Đơn hàng & 4 Trạng thái Thanh toán](diagrams/02_trang_thai_don_hang.svg)

Theo đúng kỹ thuật **tách danh mục cấu hình dùng chung** ở **LAB 04 (`config/portal.php`)**, hệ thống định nghĩa tệp `config/food_ordering.php` để sử dụng thống nhất trong `Rule::in()`, Controller và Blade View:

```php
<?php
// File: config/food_ordering.php (Áp dụng kỹ thuật LAB 04)
return [
    'food_statuses' => [
        'available'    => 'Còn hàng',
        'out_of_stock' => 'Tạm hết hàng',
        'discontinued' => 'Ngừng bán',
    ],
    'order_statuses' => [
        'pending'       => '1. Chờ xác nhận',
        'confirmed'     => '2. Đã xác nhận',
        'preparing'     => '3. Đang chuẩn bị',
        'ready_to_ship' => '4. Chờ giao hàng',
        'shipping'      => '5. Đang giao',
        'completed'     => '6. Hoàn thành',
        'cancelled'     => '7. Đã hủy',
    ],
    'payment_statuses' => [
        'unpaid'         => 'Chưa thanh toán',
        'paid'           => 'Đã thanh toán',
        'refund_pending' => 'Chờ hoàn tiền',
        'refunded'       => 'Đã hoàn tiền',
    ],
    'payment_methods' => [
        'cod'   => 'Thanh toán khi nhận hàng (COD)',
        'vnpay' => 'Thanh toán trực tuyến VNPay Sandbox',
        'momo'  => 'Ví điện tử MoMo Sandbox',
    ],
];
```

---

### 2.7. Sơ đồ Hoạt động (Activity Diagram) & Sơ đồ Tuần tự (Sequence Diagram)

#### A. Sơ đồ Hoạt động (Activity Diagram) — Quy trình Đặt món & Điều phối Đơn hàng
![Sơ đồ Hoạt động Activity Diagram](diagrams/07_activity_diagram.svg)

#### B. Sơ đồ Tuần tự (Sequence Diagram) — Luồng Đặt hàng với `DB::transaction()` & Mail
![Sơ đồ Tuần tự Sequence Diagram](diagrams/05_sequence_diagram.svg)

---

## PHẦN III. THIẾT KẾ CƠ SỞ DỮ LIỆU, MIGRATIONS & ELOQUENT RELATIONSHIPS (THEO LAB 04, 05, 06)

### 3.1. Sơ đồ Quan hệ Thực thể Cơ sở dữ liệu (ERD — 15 Bảng)

![Sơ đồ Quan hệ Thực thể CSDL ERD](diagrams/03_erd_database.svg)

---

### 3.2. Sơ đồ Lớp Chi tiết (Refined Class Diagram — Eloquent Models & Controllers)

![Sơ đồ Lớp Chi tiết Refined Class Diagram](diagrams/08_class_diagram.svg)

---

### 3.3. Bảng Tổng hợp 15 Bảng, Khóa ngoại Migration & Quan hệ Eloquent (`LAB 06`)

| STT | Tên bảng (Migration) | Model Eloquent | Khóa ngoại & Ràng buộc xóa (`LAB 06`) | Quan hệ Eloquent (`hasMany` / `belongsTo`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | `users` | `App\Models\User` | — | `hasMany(Address::class)`, `hasMany(Order::class)`, `hasMany(Review::class)` |
| 2 | `addresses` | `App\Models\Address` | `user_id` → `cascadeOnDelete()` | `belongsTo(User::class)` |
| 3 | `categories` | `App\Models\Category` | — | `hasMany(Food::class)` (dùng `withCount('foods')`) |
| 4 | `foods` | `App\Models\Food` | `category_id` → **`restrictOnDelete()`** *(chặn xóa danh mục đang có món)* | `belongsTo(Category::class)`, `hasMany(FoodOption::class)`, `hasMany(OrderItem::class)`, `hasMany(Review::class)` |
| 5 | `food_options` | `App\Models\FoodOption` | `food_id` → `cascadeOnDelete()` | `belongsTo(Food::class)` |
| 6 | `carts` | `App\Models\Cart` | `user_id` (nullable) → `cascadeOnDelete()` | `belongsTo(User::class)`, `hasMany(CartItem::class)` |
| 7 | `cart_items` | `App\Models\CartItem` | `cart_id` → `cascadeOnDelete()`<br>`food_id` → `cascadeOnDelete()` | `belongsTo(Cart::class)`, `belongsTo(Food::class)` |
| 8 | `coupons` | `App\Models\Coupon` | — | `hasMany(Order::class)`, `hasMany(CouponUsage::class)` |
| 9 | `orders` | `App\Models\Order` | `user_id` → `restrictOnDelete()`<br>`coupon_id` (nullable) → `nullOnDelete()` | `belongsTo(User::class)`, `belongsTo(Coupon::class)`, `hasMany(OrderItem::class)`, `hasMany(OrderStatusHistory::class)`, `hasMany(Payment::class)`, `hasMany(Review::class)` |
| 10 | `order_items` | `App\Models\OrderItem` | `order_id` → `cascadeOnDelete()`<br>`food_id` → `restrictOnDelete()` | `belongsTo(Order::class)`, `belongsTo(Food::class)`, `hasMany(OrderItemOption::class)` |
| 11 | `order_item_options` | `App\Models\OrderItemOption` | `order_item_id` → `cascadeOnDelete()` | `belongsTo(OrderItem::class)` |
| 12 | `order_status_history`| `App\Models\OrderStatusHistory`| `order_id` → `cascadeOnDelete()`<br>`changed_by` → `nullOnDelete()` | `belongsTo(Order::class)`, `belongsTo(User::class, 'changed_by')` |
| 13 | `payments` | `App\Models\Payment` | `order_id` → `cascadeOnDelete()` | `belongsTo(Order::class)` |
| 14 | `reviews` | `App\Models\Review` | `user_id`, `food_id`, `order_id` → `cascadeOnDelete()` | `belongsTo(User::class)`, `belongsTo(Food::class)`, `belongsTo(Order::class)` |
| 15 | `store_settings`, `coupon_usages`, `api_tokens` | `StoreSetting`, `CouponUsage`, `ApiToken` | `coupon_id`, `user_id`, `order_id` | Lưu cấu hình giờ mở cửa, phí ship, lịch sử dùng mã giảm giá & Bearer Token API |

---

### 3.4. Đặc tả Chi tiết Các Bảng Trọng tâm trong Migration (`database/migrations/`)

1. **Bảng `users`:** `id`, `full_name` (`string 100`), `email` (`string 150, unique`), `phone` (`string 20`), `password` (`string 255`), `role` (`string 20, default 'customer'`), `status` (`string 20, default 'active'`), `remember_token`, `timestamps()`.
2. **Bảng `addresses`:** `id`, `user_id` (`foreignId`), `recipient_name` (`string 100`), `phone` (`string 20`), `address_line` (`string 255`), `is_default` (`boolean, default false`), `timestamps()`.
3. **Bảng `categories`:** `id`, `name` (`string 100`), `slug` (`string 120, unique`), `description` (`text, nullable`), `sort_order` (`integer, default 0`), `status` (`string 20, default 'active'`), `timestamps()`.
4. **Bảng `foods`:** `id`, `category_id` (`foreignId -> restrictOnDelete`), `name` (`string 150`), `slug` (`string 180, unique`), `description` (`text, nullable`), `price` (`decimal(12,2)`), `sale_price` (`decimal(12,2), nullable`), `image_url` (`string 255, nullable`), `food_status` (`string 20, default 'available'` — *Còn hàng / Hết hàng / Ngừng bán*), `is_featured` (`boolean, default false`), `timestamps()`.
5. **Bảng `orders`:** `id`, `order_code` (`string 30, unique`), `user_id` (`foreignId`), `coupon_id` (`foreignId, nullable`), `recipient_name` (`string 100`), `phone` (`string 20`), `delivery_address` (`string 255`), `delivery_type` (`string 20, default 'immediate'`), `delivery_time` (`dateTime, nullable`), `subtotal` (`decimal(12,2)`), `shipping_fee` (`decimal(12,2)`), `discount_amount` (`decimal(12,2), default 0`), `total_amount` (`decimal(12,2)`), `payment_method` (`string 20, default 'cod'`), `payment_status` (`string 20, default 'unpaid'` — *4 trạng thái*), `order_status` (`string 20, default 'pending'` — *7 trạng thái*), `note` (`string 255, nullable`), `cancel_reason` (`string 255, nullable`), `cancelled_by` (`string 20, nullable`), `timestamps()`.
6. **Bảng `order_items`:** `id`, `order_id` (`foreignId -> cascadeOnDelete`), `food_id` (`foreignId -> restrictOnDelete`), `food_name` (`string 150` — *lưu cứng tên món lúc đặt*), `price` (`decimal(12,2)` — *lưu cứng giá lúc đặt*), `quantity` (`unsignedInteger`), `subtotal` (`decimal(12,2)`), `note` (`string 255, nullable` — *ghi chú chế biến riêng từng món*), `timestamps()`.
7. **Bảng `order_status_history`:** `id`, `order_id` (`foreignId`), `old_status` (`string 30, nullable`), `new_status` (`string 30`), `changed_by` (`foreignId users, nullable`), `note` (`string 255, nullable`), `timestamps()`.
8. **Bảng `payments`:** `id`, `order_id` (`foreignId`), `payment_method` (`string 20`), `transaction_code` (`string 100, nullable`), `amount` (`decimal(12,2)`), `payment_status` (`string 20`), `response_data` (`text, nullable`), `paid_at` (`dateTime, nullable`), `confirmed_at` (`dateTime, nullable`), `timestamps()`.
9. **Bảng `reviews`:** `id`, `user_id` (`foreignId`), `food_id` (`foreignId`), `order_id` (`foreignId`), `rating` (`unsignedTinyInteger 1..5`), `comment` (`text, nullable`), `status` (`string 20, default 'visible'`), `timestamps()`.
10. **Bảng `store_settings`:** `id`, `store_name`, `hotline`, `address`, `open_time` (`time`), `close_time` (`time`), `is_temporarily_closed` (`boolean, default false`), `default_shipping_fee` (`decimal(12,2)`), `free_shipping_min` (`decimal(12,2)`), `timestamps()`.

---

## PHẦN IV. CẤU TRÚC CÂY THƯ MỤC LARAVEL 13, ROUTE & PHÂN LOẠI FILE (GUEST / CUSTOMER / ADMIN)

### 4.1. Sơ đồ Điều hướng Giao diện (UI Navigation Map)

![Sơ đồ Điều hướng Giao diện UI Navigation Diagram](diagrams/06_ui_navigation.svg)

---

### 4.2. Sơ đồ Cây Thư mục Dự án Laravel 13 (`food-ordering/`) Kèm Phân loại Đối tượng

```text
food-ordering/
├── .env                                    # [DÙNG CHUNG] Cấu hình DB_DATABASE=food_ordering, SESSION_DRIVER=file, MAIL_*
├── artisan                                 # [DÙNG CHUNG] Công cụ dòng lệnh Laravel (serve, migrate, db:seed, route:list)
├── composer.json                           # [DÙNG CHUNG] Khai báo Laravel ^13.0 & các thư viện PHP
├── config/
│   ├── app.php                             # [DÙNG CHUNG] Cấu hình ứng dụng, timezone Asia/Ho_Chi_Minh, locale vi
│   ├── database.php                        # [DÙNG CHUNG] Kết nối MySQL utf8mb4_unicode_ci
│   └── food_ordering.php                   # [DÙNG CHUNG - Chuẩn LAB 04] Danh mục 7 trạng thái đơn, 4 trạng thái TT, 3 trạng thái món
│
├── app/
│   ├── Http/
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php          # [ADMIN] Kiểm tra user->role === 'admin' (trả 403 nếu khách thường truy cập)
│   │   │   └── CheckStoreOpen.php          # [CUSTOMER] Kiểm tra giờ mở cửa khi gửi request đặt hàng
│   │   │
│   │   └── Controllers/
│   │       ├── Controller.php              # [DÙNG CHUNG] Base Controller của Laravel
│   │       ├── HomeController.php          # [GUEST + CUSTOMER] Trang chủ, hiển thị giờ hoạt động, danh mục & món nổi bật
│   │       ├── MenuController.php          # [GUEST + CUSTOMER] Thực đơn (tìm kiếm, lọc, phân trang) & Chi tiết món theo {slug} (LAB 02)
│   │       ├── AuthController.php          # [GUEST + CUSTOMER] Đăng ký (kèm CAPTCHA), Đăng nhập, Đăng xuất
│   │       ├── CartController.php          # [GUEST + CUSTOMER] Xem giỏ, thêm/sửa số lượng, nhập ghi chú riêng từng món
│   │       ├── ProfileController.php       # [CUSTOMER] Cập nhật thông tin cá nhân & đổi mật khẩu
│   │       ├── AddressController.php       # [CUSTOMER] Resource CRUD sổ địa chỉ nhận hàng & chọn địa chỉ mặc định (LAB 05)
│   │       ├── CheckoutController.php      # [CUSTOMER] Form đặt hàng, kiểm tra mã giảm giá, tính phí ship, chạy DB::transaction()
│   │       ├── OrderController.php         # [CUSTOMER] Trang đặt thành công (LAB 03/04), lịch sử đơn, theo dõi 7 bước, hủy đơn hợp lệ
│   │       ├── ReviewController.php        # [CUSTOMER] Chấm điểm 1-5 sao & nhận xét món ăn sau khi đơn Hoàn thành
│   │       │
│   │       └── Admin/                      # === KHỐI CONTROLLER QUẢN TRỊ [CHỈ DÀNH CHO ADMIN] ===
│   │           ├── DashboardController.php     # [ADMIN] Thống kê doanh thu, đơn mới, top món bán chạy & xuất báo cáo CSV/Excel
│   │           ├── SettingController.php       # [ADMIN] Cài đặt giờ mở/đóng cửa, tạm nghỉ nhận đơn, phí giao hàng mặc định
│   │           ├── AdminCategoryController.php # [ADMIN] Resource CRUD danh mục + withCount('foods') (LAB 05 & LAB 06)
│   │           ├── AdminFoodController.php     # [ADMIN] Resource CRUD món ăn, upload ảnh, đổi nhanh Còn hàng/Hết hàng/Ngừng bán
│   │           ├── AdminOrderController.php    # [ADMIN] Danh sách đơn, bảng Kanban 4 cột, chuyển 7 trạng thái, từ chối đơn, in hóa đơn
│   │           ├── AdminPaymentController.php  # [ADMIN] Xác nhận thu tiền COD, xử lý Chờ hoàn tiền -> Đã hoàn tiền
│   │           ├── AdminCouponController.php   # [ADMIN] Resource CRUD mã giảm giá
│   │           ├── AdminUserController.php     # [ADMIN] Danh sách khách hàng + withCount('orders'), khóa/mở khóa tài khoản
│   │           └── AdminReviewController.php   # [ADMIN] Kiểm duyệt, ẩn/hiện các đánh giá món ăn
│   │
│   ├── Models/                             # === CÁC LỚP ELOQUENT MODEL (#[Fillable], hasMany, belongsTo - LAB 04, 05, 06) ===
│   │   ├── User.php                        # [GUEST + CUSTOMER + ADMIN] Tài khoản & phân quyền
│   │   ├── Address.php                     # [CUSTOMER] Địa chỉ nhận hàng
│   │   ├── Category.php                    # [GUEST + CUSTOMER + ADMIN] Danh mục món ăn
│   │   ├── Food.php                        # [GUEST + CUSTOMER + ADMIN] Món ăn & 3 trạng thái bán
│   │   ├── FoodOption.php                  # [GUEST + CUSTOMER + ADMIN] Tùy chọn Size / Topping
│   │   ├── Cart.php                        # [GUEST + CUSTOMER] Giỏ hàng
│   │   ├── CartItem.php                    # [GUEST + CUSTOMER] Chi tiết món trong giỏ + ghi chú riêng từng món
│   │   ├── Coupon.php                      # [CUSTOMER + ADMIN] Mã giảm giá
│   │   ├── Order.php                       # [CUSTOMER + ADMIN] Đơn hàng tổng (7 trạng thái đơn, 4 trạng thái TT)
│   │   ├── OrderItem.php                   # [CUSTOMER + ADMIN] Chi tiết món trong đơn (lưu cứng tên, giá, ghi chú)
│   │   ├── OrderStatusHistory.php          # [CUSTOMER + ADMIN] Lịch sử chuyển đổi 7 trạng thái đơn hàng
│   │   ├── Payment.php                     # [CUSTOMER + ADMIN] Giao dịch thanh toán & hoàn tiền
│   │   ├── Review.php                      # [GUEST + CUSTOMER + ADMIN] Đánh giá 1-5 sao & nhận xét
│   │   └── StoreSetting.php                # [GUEST + CUSTOMER + ADMIN] Cấu hình giờ đóng/mở cửa & phí giao hàng
│   │
│   └── Services/                           # === XỬ LÝ NGHIỆP VỤ CHUYÊN SÂU ===
│       ├── CartService.php                 # [GUEST + CUSTOMER] Tính tiền giỏ hàng, ghi chú món, đồng bộ lại giá mới nhất từ DB
│       └── OrderService.php                # [CUSTOMER + ADMIN] Xử lý DB::transaction đặt hàng, kiểm tra máy trạng thái 7 bước & hoàn tiền
│
├── database/
│   ├── migrations/                         # [DÙNG CHUNG - LAB 04 & LAB 06] Các file tạo 15 bảng & khóa ngoại
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_11_13_000001_create_store_settings_table.php
│   │   ├── 2026_11_13_000002_create_categories_table.php
│   │   ├── 2026_11_13_000003_create_foods_table.php
│   │   ├── 2026_11_13_000004_create_food_options_table.php
│   │   ├── 2026_11_13_000005_create_addresses_table.php
│   │   ├── 2026_11_13_000006_create_carts_and_cart_items_tables.php
│   │   ├── 2026_11_13_000007_create_coupons_table.php
│   │   ├── 2026_11_13_000008_create_orders_table.php
│   │   ├── 2026_11_13_000009_create_order_items_table.php
│   │   ├── 2026_11_13_000010_create_order_status_histories_table.php
│   │   ├── 2026_11_13_000011_create_payments_table.php
│   │   └── 2026_11_13_000012_create_reviews_table.php
│   └── seeders/
│       └── DatabaseSeeder.php              # [DÙNG CHUNG - LAB 04] Tạo sẵn Admin, Khách, Danh mục, Món ăn, Coupon & Đơn hàng mẫu
│
├── resources/
│   └── views/                              # === GIAO DIỆN BLADE TEMPLATE (LAB 02, 03, 05, 06) ===
│       ├── layouts/
│       │   ├── app.blade.php               # [GUEST + CUSTOMER] Khung trang khách hàng (@yield('title'), @yield('content'))
│       │   └── admin.blade.php             # [ADMIN] Khung trang quản trị viên
│       ├── partials/
│       │   ├── navigation.blade.php        # [GUEST + CUSTOMER - LAB 03] Thanh menu, số lượng giỏ, trạng thái quán Mở/Đóng
│       │   ├── footer.blade.php            # [GUEST + CUSTOMER] Footer thông tin cửa hàng & Facebook Page Plugin
│       │   └── flash-messages.blade.php    # [DÙNG CHUNG - LAB 03] Hiển thị thông báo session('success') / session('error')
│       │
│       ├── client/
│       │   ├── home.blade.php              # [GUEST + CUSTOMER] Trang chủ
│       │   ├── menu/
│       │   │   ├── index.blade.php         # [GUEST + CUSTOMER] Thực đơn (tìm kiếm, lọc, phân trang, nhãn Còn/Hết hàng)
│       │   │   └── show.blade.php          # [GUEST + CUSTOMER] Chi tiết món ăn, chọn Size/Topping, xem đánh giá, Share FB
│       │   ├── auth/
│       │   │   ├── login.blade.php         # [GUEST] Form đăng nhập (@csrf, old(), @error)
│       │   │   └── register.blade.php      # [GUEST] Form đăng ký (kèm CAPTCHA)
│       │   ├── cart/
│       │   │   └── index.blade.php         # [GUEST + CUSTOMER] Giỏ hàng & ô nhập ghi chú chế biến riêng từng món
│       │   ├── checkout/
│       │   │   └── create.blade.php        # [CUSTOMER] Form đặt hàng, chọn địa chỉ, hẹn giờ giao, mã giảm giá, tính phí ship
│       │   ├── orders/
│       │   │   ├── success.blade.php       # [CUSTOMER - LAB 03/04] Trang xác nhận đặt hàng thành công (nổi bật order_code)
│       │   │   ├── index.blade.php         # [CUSTOMER] Danh sách đơn hàng của tôi
│       │   │   └── show.blade.php          # [CUSTOMER] Thanh tiến trình 7 bước, nút Hủy đơn (khi pending) & Form Đánh giá sao
│       │   └── profile/
│       │       ├── edit.blade.php          # [CUSTOMER] Cập nhật thông tin cá nhân & đổi mật khẩu
│       │       └── addresses.blade.php     # [CUSTOMER] Quản lý sổ địa chỉ giao hàng
│       │
│       └── admin/                          # === GIAO DIỆN QUẢN TRỊ [CHỈ DÀNH CHO ADMIN] ===
│           ├── dashboard.blade.php         # [ADMIN] Thống kê doanh thu, đơn mới & biểu đồ
│           ├── settings.blade.php          # [ADMIN] Cài đặt giờ mở/đóng cửa & phí giao hàng
│           ├── categories/
│           │   ├── index.blade.php         # [ADMIN - LAB 06] Danh sách danh mục kèm số lượng món (foods_count)
│           │   └── form.blade.php          # [ADMIN - LAB 05] Form dùng chung cho Thêm & Sửa danh mục
│           ├── foods/
│           │   ├── index.blade.php         # [ADMIN] Danh sách món ăn + nút đổi nhanh Còn hàng / Hết hàng / Ngừng bán
│           │   └── form.blade.php          # [ADMIN - LAB 05] Form dùng chung Thêm & Sửa món ăn + Upload ảnh
│           ├── orders/
│           │   ├── index.blade.php         # [ADMIN] Danh sách đơn hàng (bộ lọc trạng thái đơn & trạng thái thanh toán)
│           │   ├── show.blade.php          # [ADMIN] Chi tiết đơn, cập nhật 7 bước, nhập lý do từ chối, xác nhận hoàn tiền
│           │   ├── kanban.blade.php        # [ADMIN] Bảng điều phối đơn hàng Kanban 4 cột trực quan
│           │   └── invoice.blade.php       # [ADMIN] Giao diện Xem & In hóa đơn nhà bếp / giao hàng
│           ├── coupons/
│           │   ├── index.blade.php         # [ADMIN] Danh sách mã giảm giá
│           │   └── form.blade.php          # [ADMIN] Form dùng chung Thêm & Sửa mã giảm giá
│           ├── users/
│           │   └── index.blade.php         # [ADMIN] Danh sách khách hàng & khóa/mở khóa tài khoản
│           └── reviews/
│               └── index.blade.php         # [ADMIN] Kiểm duyệt & ẩn/hiện đánh giá món ăn
│
├── routes/
│   └── web.php                             # [DÙNG CHUNG - LAB 01, 02, 05, 06] Khai báo toàn bộ Route Client & Admin
└── public/
    ├── index.php                           # [DÙNG CHUNG] Điểm vào duy nhất (Front Controller)
    ├── .htaccess                           # [DÙNG CHUNG] Điều hướng URL về index.php
    └── storage/                            # [DÙNG CHUNG] Symbolic link (`php artisan storage:link`) hiển thị ảnh món ăn
```

---

### 4.3. Bảng Tổng hợp Phân loại File theo 3 Nhóm Đối tượng

| Đối tượng | Controllers xử lý (`app/Http/Controllers/`) | Giao diện Blade (`resources/views/`) |
| :--- | :--- | :--- |
| **1. Khách vãng lai (`Guest`)**<br>*(Truy cập công khai)* | • `HomeController.php`<br>• `MenuController.php` *(index, show theo `{slug}`)*<br>• `AuthController.php` *(login, register kèm CAPTCHA)*<br>• `CartController.php` *(xem giỏ, thêm món, ghi chú món)* | • `layouts/app.blade.php`, `partials/navigation.blade.php`, `partials/footer.blade.php`<br>• `client/home.blade.php`<br>• `client/menu/index.blade.php`, `client/menu/show.blade.php`<br>• `client/auth/login.blade.php`, `client/auth/register.blade.php`<br>• `client/cart/index.blade.php` |
| **2. Khách đã đăng nhập (`Customer`)**<br>*(Bảo vệ bởi middleware `auth`)* | • Toàn bộ Controller của `Guest` +<br>• `ProfileController.php`<br>• `AddressController.php`<br>• `CheckoutController.php` *(chạy `DB::transaction()`)*<br>• `OrderController.php` *(theo dõi 7 bước & hủy đơn khi `pending`)*<br>• `ReviewController.php` *(đánh giá món khi `completed`)* | • `client/checkout/create.blade.php`<br>• `client/orders/success.blade.php`<br>• `client/orders/index.blade.php`<br>• `client/orders/show.blade.php`<br>• `client/profile/edit.blade.php`<br>• `client/profile/addresses.blade.php` |
| **3. Quản trị viên (`Admin`)**<br>*(Bảo vệ bởi middleware `auth` + `RoleMiddleware` `admin`)* | • `Admin/DashboardController.php`<br>• `Admin/SettingController.php`<br>• `Admin/AdminCategoryController.php`<br>• `Admin/AdminFoodController.php`<br>• `Admin/AdminOrderController.php`<br>• `Admin/AdminPaymentController.php`<br>• `Admin/AdminCouponController.php`<br>• `Admin/AdminUserController.php`<br>• `Admin/AdminReviewController.php` | • `layouts/admin.blade.php`<br>• `admin/dashboard.blade.php`<br>• `admin/settings.blade.php`<br>• `admin/categories/index.blade.php`, `form.blade.php`<br>• `admin/foods/index.blade.php`, `form.blade.php`<br>• `admin/orders/index.blade.php`, `show.blade.php`, `kanban.blade.php`, `invoice.blade.php`<br>• `admin/coupons/index.blade.php`, `form.blade.php`<br>• `admin/users/index.blade.php`<br>• `admin/reviews/index.blade.php` |

---

### 4.4. Thiết kế Bảng Route Chuẩn Laravel (`routes/web.php` — Áp dụng LAB 02 & LAB 05)

| Nhóm quyền | Phương thức HTTP | URI | Tên Route (`->name()`) | Controller & Action |
| :--- | :--- | :--- | :--- | :--- |
| **Public (`Guest`)** | `GET` | `/` | `home` | `HomeController@index` |
| | `GET` | `/menu` | `menu.index` | `MenuController@index` |
| | `GET` | `/menu/{slug}` | `menu.show` *(ràng buộc `where('slug', ...)`)* | `MenuController@show` |
| | `GET, POST` | `/cart`, `/cart/add`, `/cart/update` | `cart.index`, `cart.add`, `cart.update` | `CartController` |
| | `GET, POST` | `/login`, `/register` | `login`, `register` | `AuthController` |
| **Auth (`Customer`)** | `GET` | `/checkout` | `checkout.create` | `CheckoutController@create` |
| | `POST` | `/checkout` | `checkout.store` | `CheckoutController@store` |
| | `GET` | `/orders/{order}/success` | `orders.success` *(chuẩn LAB 03)* | `OrderController@success` |
| | `GET` | `/my-orders` | `orders.index` | `OrderController@index` |
| | `GET` | `/my-orders/{order}` | `orders.show` *(Model Binding)* | `OrderController@show` |
| | `POST` | `/my-orders/{order}/cancel` | `orders.cancel` | `OrderController@cancel` |
| | `POST` | `/my-orders/{order}/reviews`| `reviews.store` | `ReviewController@store` |
| | `RESOURCE` | `/addresses` | `addresses.*` *(LAB 05)* | `AddressController` |
| **Admin (`role:admin`)**| `GET` | `/admin/dashboard` | `admin.dashboard` | `Admin\DashboardController@index` |
| | `GET, PUT` | `/admin/settings` | `admin.settings.edit`, `update` | `Admin\SettingController` |
| | `RESOURCE` | `/admin/categories` | `admin.categories.*` *(LAB 05, 06)* | `Admin\AdminCategoryController` |
| | `RESOURCE` | `/admin/foods` | `admin.foods.*` *(LAB 05, 06)* | `Admin\AdminFoodController` |
| | `GET` | `/admin/orders` | `admin.orders.index` | `Admin\AdminOrderController@index` |
| | `GET` | `/admin/orders/kanban` | `admin.orders.kanban` | `Admin\AdminOrderController@kanban` |
| | `GET` | `/admin/orders/{order}` | `admin.orders.show` | `Admin\AdminOrderController@show` |
| | `PATCH` | `/admin/orders/{order}/status`| `admin.orders.status` | `Admin\AdminOrderController@updateStatus`|
| | `GET` | `/admin/orders/{order}/invoice`| `admin.orders.invoice` | `Admin\AdminOrderController@invoice` |
| | `RESOURCE` | `/admin/coupons` | `admin.coupons.*` | `Admin\AdminCouponController` |

---

## PHẦN V. ĐỀ CƯƠNG BÁO CÁO CHUẨN `Report_Presentation_Guidelines_EN.pdf` & CHECKLIST KIỂM THỬ

### 5.1. Quy chuẩn Định dạng Báo cáo Bắt buộc (Theo `Report_Presentation_Guidelines_EN.pdf` & `VI.docx`)
- **Khổ giấy & Căn lề:** Khổ A4 (`210 × 297 mm`), chiều dọc (*Portrait*). Căn lề: **Trên 2 cm, Dưới 2 cm, Trái 2,5 cm, Phải 2 cm**.
- **Phông chữ & Giãn dòng:** Phông **Times New Roman**, cỡ chữ **13**; giãn dòng **Single (Đơn)**; khoảng cách đoạn **Before 0 pt, After 12 pt**; căn đều hai bên (**Justify**).
- **Đánh số trang (Căn giữa ở cuối trang):**
  - Trang bìa ngoài & Trang bìa phụ: **Không đánh số trang**.
  - Từ trang *Thông tin chung (General Information)* đến *Danh mục từ viết tắt (List of Abbreviations)*: Đánh bằng **chữ số La Mã (`i, ii, iii...`)**.
  - Từ phần *Mở đầu (Introduction)* trở đi: Đánh bằng **chữ số Ả Rập (`1, 2, 3...`)**.
- **Trích dẫn & Mục lục:** Trích dẫn đặt trong ngoặc vuông `[1]`, `[2]` trên từng trang; tạo Mục lục, Danh mục bảng biểu và Danh mục hình vẽ **tự động**.

---

### 5.2. Đề cương Chi tiết 3 Chương Báo cáo (Ánh xạ 100% File Hướng dẫn + 6 Bài Lab + 7 Chương Slide)

#### MỞ ĐẦU (INTRODUCTION — Bắt đầu đánh số trang `1`)
- Lý do chọn đề tài (*Rationale*), Mục tiêu (*Objectives*), Phạm vi đề tài mô hình một cửa hàng (*Scope*) và Cấu trúc báo cáo (*Report structure*).

#### CHƯƠNG 1. TỔNG QUAN VỀ BÀI TOÁN (CHAPTER 1. UNDERSTANDING THE PROBLEM)
- **1.1. Giới thiệu bài toán (*Problem Introduction*)**
  - *1.1.1. Lý do lựa chọn bài toán*: Bối cảnh đặt đồ ăn trực tuyến và hạn chế của việc ghi đơn thủ công qua điện thoại/tin nhắn.
  - *1.1.2. Đề xuất giải pháp triển khai*: Xây dựng hệ thống web trên nền tảng **Laravel 13 Framework + Eloquent ORM + MySQL** (theo Chương 6 Slide và chuỗi LAB 01–06).
  - *1.1.3. Đánh giá tính khả thi của hệ thống*: Khả thi về kỹ thuật, kinh tế và vận hành thực tế tại cửa hàng.
  - *1.1.4. Kế hoạch triển khai thực hiện*: Lộ trình phát triển từ thiết lập Laravel, thiết kế Migration/Model đến hoàn thiện CRUD, Đặt hàng và Kiểm thử.
- **1.2. Nắm bắt yêu cầu người dùng (*Understanding User Requirements*)**
  - *1.2.1. Kế hoạch thu thập yêu cầu*: Khảo sát chủ cửa hàng ăn uống và khách đặt món.
  - *1.2.2. Khảo sát quy trình nghiệp vụ hiện tại*: Các bước tiếp nhận đơn, chế biến tại bếp, giao hàng và các biểu mẫu liên quan (thực đơn, phiếu bếp, hóa đơn bán lẻ).
  - *1.2.3. Đánh giá quy trình hiện tại và đề xuất quy trình cải tiến*: Chuẩn hóa quy trình khép kín gồm kiểm tra giờ mở cửa, tình trạng món 3 trạng thái, ghi chú riêng từng món và điều phối đơn hàng qua 7 trạng thái.

#### CHƯƠNG 2. PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG (CHAPTER 2. SYSTEM ANALYSIS AND DESIGN)
- **2.1. Phân tích hệ thống hướng đối tượng (*Object-Oriented Analysis*)**
  - *2.1.1. Sơ đồ hoạt động (Activity Diagrams)*: Sử dụng sơ đồ `diagrams/07_activity_diagram.svg` (Quy trình Đặt món, Kiểm tra điều kiện & Điều phối đơn hàng).
  - *2.1.2. Sơ đồ ca sử dụng (Use Case Diagrams)*: Sử dụng sơ đồ `diagrams/04_use_case_diagram.svg` (3 Actor: Guest, Customer, Admin) và các sơ đồ phân rã.
  - *2.1.3. Đặc tả kịch bản ca sử dụng (Use Case Scenarios)*: Bảng đặc tả chi tiết cho các Use Case cốt lõi (*Xem thực đơn & Lọc, Quản lý giỏ hàng kèm ghi chú món, Đặt hàng với Transaction, Cập nhật 7 trạng thái đơn hàng, Đánh giá món ăn*).
  - *2.1.4. Sơ đồ tuần tự (Sequence Diagrams)*: Sử dụng sơ đồ `diagrams/05_sequence_diagram.svg` minh họa luồng Request trong Laravel (`Browser -> Route -> CheckoutController -> OrderService -> Eloquent DB::transaction -> Mail`).
  - *2.1.5. Sơ đồ lớp chi tiết (Refined Class Diagram)*: Sử dụng sơ đồ `diagrams/08_class_diagram.svg` biểu diễn các lớp Eloquent Model (`#[Fillable]`, `hasMany`, `belongsTo`) và các lớp Controller/Service.
- **2.2. Thiết kế giao diện người dùng (*User Interface Design*)**
  - Mô tả 18 màn hình giao diện, nhóm người dùng mục tiêu, **Sơ đồ điều hướng giao diện (`diagrams/06_ui_navigation.svg`)** và cấu trúc Blade Layout (`@extends`, `@include`, `@yield`).
- **2.3. Thiết kế cơ sở dữ liệu (*Database Design*)**
  - *2.3.1. Mô hình dữ liệu mức logic (Logical Data Model / ERD)*: Sử dụng sơ đồ `diagrams/03_erd_database.svg`.
  - *2.3.2. Mô hình dữ liệu mức vật lý (Physical Data Model)*: Bảng đặc tả chi tiết các cột trong 15 bảng Migration (Phần III ở trên).
- **2.4. Thiết kế mã giả (*Pseudocode Design*) cho các nghiệp vụ phức tạp**
  - *Mã giả 1:* Thuật toán Đặt hàng an toàn trong `OrderService::placeOrder()` sử dụng `DB::transaction()` (kiểm tra giờ mở cửa, kiểm tra món còn hàng, tính lại đơn giá từ DB, cộng phí giao hàng, trừ mã giảm giá, lưu `orders`, lưu cứng tên & giá vào `order_items`, lưu `order_status_history`).
  - *Mã giả 2:* Máy trạng thái kiểm soát chuyển tiếp 7 bước `order_status` và tự động chuyển `payment_status` sang `refund_pending` khi đơn đã thanh toán bị hủy.

#### CHƯƠNG 3. PHÁT TRIỂN VÀ TRIỂN KHAI HỆ THỐNG (CHAPTER 3. SYSTEM DEVELOPMENT AND DEPLOYMENT)
- **3.1. Phát triển giao diện người dùng và cơ sở dữ liệu (*UI & Database Development*)**
  - Kết quả chạy `php artisan migrate --seed` tạo 15 bảng trên MySQL/phpMyAdmin và bộ khung giao diện Blade Layout.
- **3.2. Phát triển các mô-đun hệ thống (*System Module Development*)**
  - *3.2.1. Bảng tổng hợp các mô-đun chính và sự tương tác* + sơ đồ kiến trúc `diagrams/01_kien_truc_mvc.svg`.
  - *3.2.2. Bảng công nghệ sử dụng và lý do lựa chọn*: Phân tích ưu/nhược điểm của PHP 8.3+, Laravel 13, Eloquent ORM, Blade Template, MySQL, Session/Cookie, PHPMailer.
  - *3.2.3. Quy trình phát triển phần mềm*: Phương pháp Agile/Scrum, quản lý mã nguồn bằng Git/GitHub và quy trình ứng dụng AI có kiểm soát (`Prompt -> Review -> Refactor -> Test -> Deploy` theo Chapter 1 Slide).
  - *3.2.4. Minh chứng kết quả triển khai (Ảnh chụp màn hình & Code Snippets)*:
    - Trình bày ảnh chụp màn hình thực tế kèm các đoạn code Laravel tiêu biểu: Migration với `foreignId()->constrained()->restrictOnDelete()` (LAB 06); Model với `#[Fillable]` và `hasMany`/`belongsTo` (LAB 04, 06); Resource Controller với `$request->validate()` và `Rule::unique()->ignore()` (LAB 03, 05); `DB::transaction()` khi tạo đơn hàng.
- **3.3. Kiểm thử hệ thống (*System Testing*)**
  - Kiểm thử Request/Response và mã trạng thái HTTP (`200, 302, 403, 404, 422`) qua Browser Network Tab (theo LAB 02, 03 & Chapter 2 Slide); bảng Test Cases chức năng và 10 tình huống nghiệp vụ biên.
- **3.4. Đánh giá hệ thống (*System Evaluation*)**
  - *3.4.1. Bảng so sánh với các hệ thống tương tự trên thị trường* (GrabFood / ShopeeFood / Website KFC) theo 5 tiêu chí: Tính năng, Hiệu năng, Trải nghiệm người dùng, Mức độ áp dụng và Công nghệ.
  - *3.4.2. Đánh giá tính linh hoạt và khả năng mở rộng (Scalability)*: Khả năng mở rộng nhờ kiến trúc MVC, Eloquent Eager Loading (`with`, `withCount` chống N+1 query), phân trang và tách Service.
  - *3.4.3. Tích hợp các tiêu chuẩn quốc tế*: Chuẩn bảo mật OWASP (chống SQL Injection qua Eloquent/PDO, chống XSS qua Blade `{{ }}`, chống CSRF qua `@csrf`), băm mật khẩu `Bcrypt`, chuẩn mã hóa `UTF-8 (utf8mb4)`, giao thức `HTTP/HTTPS`.
  - *3.4.4. Khả năng ứng dụng trong môi trường đa quốc gia*: Hỗ trợ đa ngôn ngữ (`lang/vi`, `lang/en` trong Laravel), cấu hình múi giờ/tiền tệ và tích hợp cổng thanh toán / SMTP / Facebook Share.

#### KẾT LUẬN, TÀI LIỆU THAM KHẢO & PHỤ LỤC (CONCLUSION, REFERENCES & APPENDICES)
- **Kết luận:** Tổng kết kết quả đạt được và hướng phát triển tương lai.
- **Tài liệu tham khảo:** Phân nhóm theo ngôn ngữ (Tiếng Việt, Tiếng Anh), đánh số `[1]`, `[2]` và sắp xếp theo tên tác giả đúng mẫu quy định.
- **Phụ lục:** Tài liệu Hướng dẫn sử dụng (User Guide) và Hướng dẫn triển khai ứng dụng Laravel lên cPanel Hosting & Sao lưu CSDL (theo Chương 7 Slide 21–24).

---

### 5.3. Checklist 10 Tình huống Nghiệp vụ Biên & Bảo mật Bắt buộc Khi Bảo vệ Đồ án

- [ ] **1. Chặn đặt món đã Hết hàng hoặc Ngừng bán:** Khi `food_status` là `out_of_stock` hoặc `discontinued`, khóa nút thêm vào giỏ; nếu món đã nằm trong giỏ từ trước thì chặn thanh toán và yêu cầu bỏ món đó.
- [ ] **2. Chặn đặt hàng ngoài giờ mở cửa hoặc khi quán tạm nghỉ:** Middleware / Service kiểm tra `store_settings`; nếu ngoài khung `open_time - close_time` hoặc `is_temporarily_closed = 1` thì thông báo rõ và không tạo đơn.
- [ ] **3. Ghi chú chế biến riêng cho từng món:** Đặt nhiều món với ghi chú riêng (VD: *không hành, ít cay*), kiểm tra ghi chú được lưu vào `order_items.note` và hiển thị đầy đủ trên bảng Kanban của bếp cũng như phiếu In hóa đơn.
- [ ] **4. Đồng bộ giá món từ Server & Snapshot giá lúc đặt:** Không nhận giá từ form HTML; luôn lấy giá mới nhất từ bảng `foods` khi tính tổng đơn và lưu cứng `food_name`, `price` vào `order_items` để khi Admin đổi giá món sau này thì hóa đơn cũ không bị thay đổi.
- [ ] **5. Chống xóa danh mục đang có món ăn (`restrictOnDelete` - LAB 06):** Khi Admin thử xóa một danh mục đang chứa món ăn, hệ thống từ chối xóa và hiển thị thông báo an toàn.
- [ ] **6. Chống gửi trùng đơn hàng (Double Submit):** Khi khách bấm nút Đặt hàng liên tiếp nhiều lần, hệ thống chỉ tạo duy nhất 1 đơn hàng trong `DB::transaction()`.
- [ ] **7. Bảo vệ quyền sở hữu đơn hàng (Chống IDOR):** Khách hàng A sửa URL `/my-orders/{id}` sang đơn hàng của Khách hàng B → Hệ thống kiểm tra `$order->user_id !== auth()->id()` và trả về lỗi `403 Forbidden`.
- [ ] **8. Điều kiện hủy đơn hợp lệ của Khách hàng:** Khách chỉ hủy được đơn khi `order_status === 'pending'` (1. Chờ xác nhận). Khi đơn đã chuyển sang `confirmed` hoặc `preparing`, hệ thống khóa chức năng hủy của khách.
- [ ] **9. Ràng buộc chuyển 7 trạng thái đơn & Tự động chờ hoàn tiền:** Admin không thể chuyển ngược trạng thái hoặc sửa đơn đã `completed`; khi Admin từ chối đơn bắt buộc nhập `cancel_reason`; nếu đơn đã `paid` mà bị hủy thì `payment_status` tự động chuyển sang `refund_pending` (Chờ hoàn tiền).
- [ ] **10. Ràng buộc đánh giá món ăn thực tế:** Chỉ khách hàng đã mua món ăn đó trong một đơn hàng có `order_status === 'completed'` mới được gửi đánh giá `1–5 sao` vào bảng `reviews`.
