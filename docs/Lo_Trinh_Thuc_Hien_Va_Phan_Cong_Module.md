<style>
  @page {
    size: A4 portrait;
    margin: 15mm 12mm 15mm 12mm;
  }
  body, html {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    line-height: 1.45 !important;
    color: #000000 !important;
    background: #ffffff !important;
  }
  p, li, ul, ol, dl, dt, dd, div, span, strong, b, em, i, blockquote {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    color: #000000 !important;
  }
  h1, h2, h3, h4, h5, h6 {
    font-family: "Times New Roman", Times, serif !important;
    color: #000000 !important;
    font-weight: bold !important;
    margin-top: 14pt !important;
    margin-bottom: 6pt !important;
    line-height: 1.35 !important;
    border-bottom: none !important;
  }
  h1 { font-size: 15pt !important; text-align: center; text-transform: uppercase; }
  h2 { font-size: 14pt !important; border-bottom: 1px solid #000000 !important; padding-bottom: 4px !important; }
  h3 { font-size: 13.5pt !important; }
  h4 { font-size: 13pt !important; }
  hr {
    border: none !important;
    border-top: 1px solid #000000 !important;
    margin: 12pt 0 !important;
  }
  /* Tất cả tên file (đặt trong thẻ code hoặc class .file) hiển thị màu xanh dương */
  code, .file {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    color: #0056b3 !important;
    background: transparent !important;
    padding: 0 !important;
    border: none !important;
    font-weight: normal !important;
    overflow-wrap: anywhere !important;
    word-break: break-word !important;
  }
  pre {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    line-height: 1.4 !important;
    color: #000000 !important;
    background: #ffffff !important;
    border: 1px solid #000000 !important;
    padding: 10px 12px !important;
    white-space: pre-wrap !important;
    word-wrap: break-word !important;
  }
  pre code {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    color: #000000 !important;
    background: transparent !important;
  }
  table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 10pt 0 14pt 0 !important;
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    color: #000000 !important;
  }
  th, td {
    font-family: "Times New Roman", Times, serif !important;
    font-size: 13pt !important;
    color: #000000 !important;
    border: 1px solid #000000 !important;
    padding: 6px 8px !important;
    vertical-align: top !important;
    text-align: left !important;
    word-wrap: break-word !important;
    overflow-wrap: break-word !important;
    word-break: normal !important;
    background: #ffffff !important;
  }
  th {
    font-weight: bold !important;
    background: #f5f5f5 !important;
  }
</style>

# TÀI LIỆU CHI TIẾT CẤU TRÚC DỰ ÁN, SƠ ĐỒ LIÊN KẾT FILE & PHÂN CÔNG MODULE NHÓM
**Dự án:** Hệ thống Hỗ trợ Đặt Bánh và Quản lý Đơn hàng — **CRUMBO Artisan Bakery & Patisserie**  
**Thư mục mã nguồn chính:** `c:\xampp\htdocs\learning\FINAL\food-ordering`  
**Công nghệ:** PHP 8.2+ · Laravel MVC · Eloquent ORM · Blade Template · Bootstrap 5 · MySQL (CSDL: **food_ordering**)

---

## PHẦN 1: CÂY CẤU TRÚC THƯ MỤC & VAI TRÒ TỪNG FILE TRONG DỰ ÁN

Dưới đây là toàn bộ các file thực tế đang có trong thư mục `food-ordering/` và nhiệm vụ của từng file:

<pre>
<span class="file">food-ordering/</span>
├── <span class="file">app/</span>
│   ├── <span class="file">Http/</span>
│   │   ├── <span class="file">Controllers/</span>
│   │   │   ├── <span class="file">Controller.php</span>                     # Lớp Controller gốc của Laravel
│   │   │   ├── <span class="file">Client/</span>                            # Controller phía Khách hàng
│   │   │   │   ├── <span class="file">HomeController.php</span>             # (Module 2) Đổ dữ liệu Trang chủ (Banner, 8 Danh mục, Vòng quay Top bánh...)
│   │   │   │   ├── <span class="file">MenuController.php</span>             # (Module 2) Tìm kiếm, lọc thực đơn (/menu) & Chi tiết bánh (/menu/{slug})
│   │   │   │   ├── <span class="file">CartController.php</span>             # (Module 3) Thêm/sửa/xóa giỏ bánh, lưu ghi chú riêng từng món (item_note)
│   │   │   │   ├── <span class="file">CheckoutController.php</span>         # (Module 3) Áp mã giảm giá, tính ship, DB::transaction() tạo đơn hàng
│   │   │   │   ├── <span class="file">OrderController.php</span>            # (Module 4) Lịch sử đơn, tiến trình 7 bước, khách hủy đơn & hoàn kho
│   │   │   │   ├── <span class="file">ReviewController.php</span>           # (Module 6) Khách đánh giá 1-5 sao khi đơn hàng đạt completed
│   │   │   │   ├── <span class="file">ProfileController.php</span>          # (Module 1) Cập nhật hồ sơ cá nhân & đổi mật khẩu
│   │   │   │   └── <span class="file">AddressController.php</span>          # (Module 1) Thêm, xóa, đặt địa chỉ nhận bánh mặc định
│   │   │   ├── <span class="file">Auth/</span>                              # Controller Xác thực tài khoản
│   │   │   │   └── <span class="file">AuthController.php</span>             # (Module 1) Xử lý Đăng nhập, Đăng ký + CAPTCHA, Đăng xuất
│   │   │   └── <span class="file">Admin/</span>                             # Controller phía Quản trị Admin
│   │   │       ├── <span class="file">DashboardController.php</span>        # (Module 6) Thống kê doanh thu, đơn hàng, biểu đồ & lọc ngày
│   │   │       ├── <span class="file">SettingController.php</span>          # (Module 6) Cấu hình giờ mở cửa, phí ship, tạm nghỉ nhận đơn
│   │   │       ├── <span class="file">CategoryController.php</span>         # (Module 2) CRUD 8 danh mục bánh, chặn xóa danh mục đang có bánh
│   │   │       ├── <span class="file">FoodController.php</span>             # (Module 2) CRUD món bánh, upload ảnh, đổi 3 trạng thái bán
│   │   │       ├── <span class="file">OrderController.php</span>            # (Module 4) Danh sách đơn, Bảng Kanban 4 cột, duyệt/hủy đơn, In hóa đơn
│   │   │       ├── <span class="file">PaymentController.php</span>          # (Module 5) Đối soát giao dịch thanh toán COD/VNPay & xác nhận hoàn tiền
│   │   │       ├── <span class="file">CouponController.php</span>           # (Module 3) CRUD mã giảm giá khuyến mãi (coupons)
│   │   │       ├── <span class="file">ReviewController.php</span>           # (Module 6) Kiểm duyệt ẩn/hiện và xóa đánh giá sao của khách
│   │   │       └── <span class="file">UserController.php</span>             # (Module 1) Quản lý khách hàng, khóa/mở khóa tài khoản (status)
│   │   └── <span class="file">Middleware/</span>
│   │       └── <span class="file">RoleMiddleware.php</span>                 # Kiểm tra quyền Admin & chặn tài khoản bị khóa
│   │
│   └── <span class="file">Models/</span>                                    # 12 Models Eloquent liên kết trực tiếp với 12 bảng trong MySQL
│       ├── <span class="file">User.php</span>                               # Bảng users (Tài khoản Admin & Khách hàng)
│       ├── <span class="file">Address.php</span>                            # Bảng addresses (Sổ địa chỉ nhận bánh của khách)
│       ├── <span class="file">Category.php</span>                           # Bảng categories (8 Danh mục bánh ngọt)
│       ├── <span class="file">Food.php</span>                               # Bảng foods (Thông tin món bánh, giá, tồn kho, 3 trạng thái bán)
│       ├── <span class="file">FoodImage.php</span>                          # Bảng food_images (Ảnh phụ các góc chụp của món bánh)
│       ├── <span class="file">Cart.php</span>                               # Bảng carts (Giỏ bánh của khách hàng)
│       ├── <span class="file">CartItem.php</span>                           # Bảng cart_items (Chi tiết từng món trong giỏ + note)
│       ├── <span class="file">Coupon.php</span>                             # Bảng coupons (Mã giảm giá phần trăm / tiền mặt + isValid())
│       ├── <span class="file">Order.php</span>                              # Bảng orders (Đơn hàng, 7 trạng thái đơn, 4 trạng thái thanh toán)
│       ├── <span class="file">OrderItem.php</span>                          # Bảng order_items (Món bánh trong đơn - lưu cứng giá lúc đặt)
│       ├── <span class="file">OrderStatusHistory.php</span>                 # Bảng order_status_history (Nhật ký chuyển đổi 7 trạng thái đơn)
│       ├── <span class="file">Payment.php</span>                            # Bảng payments (Giao dịch thanh toán COD / VNPay & Hoàn tiền)
│       ├── <span class="file">Review.php</span>                             # Bảng reviews (Đánh giá 1-5 sao cho món bánh đã mua)
│       └── <span class="file">StoreSetting.php</span>                       # Bảng store_settings (Cấu hình giờ mở cửa, hotline, phí ship)
│
├── <span class="file">config/</span>
│   └── <span class="file">food_ordering.php</span>                          # Khai báo hằng số dùng chung (7 trạng thái đơn, 4 TT thanh toán, 3 TT món)
│
├── <span class="file">database/</span>
│   ├── <span class="file">migrations/</span>
│   │   └── <span class="file">2026_11_13_000001_create_food_ordering_tables.php</span>  # Tạo toàn bộ các bảng CSDL & khóa ngoại
│   └── <span class="file">seeders/</span>
│       └── <span class="file">DatabaseSeeder.php</span>                     # Nạp dữ liệu mẫu từ file <span class="file">../database/food_ordering.sql</span>
│
├── <span class="file">public/</span>
│   ├── <span class="file">css/</span>
│   │   └── <span class="file">crumbo.css</span>                             # Toàn bộ CSS giao diện 3D Artisan Patisserie, hiệu ứng & responsive
│   ├── <span class="file">images/cakes/</span>                              # Thư viện ảnh bánh thực tế phân theo từng nhóm
│   │   ├── <span class="file">IMG_REMOVE/</span>                            # Ảnh bánh 3D tách nền trong suốt (.png) cho Banner, Vòng quay, Danh mục
│   │   ├── <span class="file">FRUITS/</span>                                # Ảnh nguyên liệu 3D tách nền (dâu, việt quất, sô-cô-la chảy, Oreo...)
│   │   ├── <span class="file">BANH_SINH_NHAT/</span>                        # Ảnh nhóm Bánh sinh nhật nguyên chiếc
│   │   ├── <span class="file">BANH_CAT_MIENG/</span>                        # Ảnh nhóm Bánh cắt miếng (Slice Cake)
│   │   ├── <span class="file">BANH_TART/</span>                             # Ảnh nhóm Bánh Tart & Giỏ quế kem
│   │   ├── <span class="file">BANH_COSSOR/</span>                           # Ảnh nhóm Bánh sừng bò Croissant ngàn lớp
│   │   ├── <span class="file">BANH_TRON/</span>                             # Ảnh nhóm Bánh cuộn tròn New York Roll
│   │   └── <span class="file">DIA/</span>                                   # Ảnh nhóm Bánh thưởng thức trên đĩa (Plated Dessert)
│   └── <span class="file">videos/cakes/</span>                              # 5 video HD (.mp4 + poster .jpg) quay cận cảnh làm bánh
│
├── <span class="file">resources/views/</span>                               # Toàn bộ 22 file giao diện Blade
│   ├── <span class="file">layouts/</span>
│   │   ├── <span class="file">client.blade.php</span>                       # Khung giao diện chung phía Khách hàng (nhúng CSS, Navbar, Footer 4 cột)
│   │   └── <span class="file">admin.blade.php</span>                        # Khung giao diện chung phía Quản trị Admin (Sidebar trái + Topbar)
│   ├── <span class="file">partials/</span>
│   │   ├── <span class="file">navigation.blade.php</span>                   # Thanh menu đầu trang (Logo CRUMBO, Giờ mở cửa, Menu, Giỏ bánh)
│   │   └── <span class="file">preview_switcher.blade.php</span>             # Thanh chuyển nhanh màn hình góc dưới phải để chấm bài / demo
│   ├── <span class="file">client/</span>                                    # 11 Màn hình giao diện Khách hàng
│   │   ├── <span class="file">home.blade.php</span>                         # Màn 01: Trang chủ CRUMBO (7 phân khu nghệ thuật)
│   │   ├── <span class="file">menu/</span>
│   │   │   ├── <span class="file">index.blade.php</span>                    # Màn 02: Trang Thực đơn phân nhóm bánh, tìm kiếm & lọc giá
│   │   │   └── <span class="file">show.blade.php</span>                     # Màn 03: Trang Chi tiết bánh 3D, ghi chú riêng & đánh giá sao
│   │   ├── <span class="file">auth/</span>
│   │   │   ├── <span class="file">login.blade.php</span>                    # Màn 04: Trang Đăng nhập tài khoản
│   │   │   └── <span class="file">register.blade.php</span>                 # Màn 05: Trang Đăng ký thành viên + Mã bảo mật CAPTCHA
│   │   ├── <span class="file">cart/</span>
│   │   │   └── <span class="file">index.blade.php</span>                    # Màn 06: Trang Giỏ bánh ngọt & sửa ghi chú riêng từng món
│   │   ├── <span class="file">checkout/</span>
│   │   │   └── <span class="file">create.blade.php</span>                   # Màn 07: Trang Thanh toán & Đặt giao bánh
│   │   ├── <span class="file">orders/</span>
│   │   │   ├── <span class="file">success.blade.php</span>                  # Màn 08: Trang Đặt bánh thành công (hiển thị mã đơn order_code)
│   │   │   ├── <span class="file">index.blade.php</span>                    # Màn 09: Trang Lịch sử đơn đặt bánh & bộ lọc 7 trạng thái
│   │   │   └── <span class="file">show.blade.php</span>                     # Màn 10: Chi tiết đơn (Tiến trình 7 bước + Hủy đơn + Đánh giá sao)
│   │   └── <span class="file">profile/</span>
│   │       └── <span class="file">edit.blade.php</span>                     # Màn 11: Hồ sơ cá nhân, Đổi mật khẩu & Sổ địa chỉ nhận bánh
│   └── <span class="file">admin/</span>                                     # 10 Màn hình giao diện Quản trị Admin
│       ├── <span class="file">dashboard.blade.php</span>                    # Màn 12: Bảng điều khiển thống kê doanh thu & đơn mới
│       ├── <span class="file">settings.blade.php</span>                     # Màn 13: Cấu hình giờ đóng/mở cửa, tạm nghỉ & phí ship
│       ├── <span class="file">categories/index.blade.php</span>             # Màn 14: Quản lý 8 Danh mục bánh (CRUD)
│       ├── <span class="file">foods/index.blade.php</span>                  # Màn 15: Quản lý Món bánh & đổi nhanh 3 trạng thái bán
│       ├── <span class="file">orders/</span>
│       │   ├── <span class="file">index.blade.php</span>                    # Màn 16: Danh sách đơn hàng & Bảng điều phối Kanban 4 cột
│       │   ├── <span class="file">show.blade.php</span>                     # Màn 17: Chi tiết đơn hàng Admin, duyệt trạng thái & hoàn tiền
│       │   └── <span class="file">invoice.blade.php</span>                  # Màn 18a: Mẫu In hóa đơn giao bánh / bếp bánh
│       ├── <span class="file">coupons/index.blade.php</span>                # Màn 18b: Quản lý Mã giảm giá (Coupons)
│       ├── <span class="file">reviews/index.blade.php</span>                # Màn 18c: Kiểm duyệt Đánh giá sao của khách hàng
│       └── <span class="file">users/index.blade.php</span>                  # Màn 18d: Quản lý Tài khoản Khách hàng (Khóa / Mở khóa)
│
└── <span class="file">routes/</span>
    └── <span class="file">web.php</span>                                    # Định tuyến toàn bộ URL kết nối giữa Request -> Controller -> Model -> View
</pre>

---

## PHẦN 2: SƠ ĐỒ LIÊN KẾT CÁC FILE TRONG HỆ THỐNG

Mọi chức năng trong dự án đều hoạt động theo luồng liên kết chuẩn MVC của Laravel như sau:

| Bước xử lý | Thành phần hệ thống | File đảm nhiệm trong dự án | Vai trò & Liên kết |
| :--- | :--- | :--- | :--- |
| **Bước 1** | **Định tuyến (Routing)** | `routes/web.php` | Tiếp nhận mọi URL từ trình duyệt (GET, POST, PUT, PATCH, DELETE) và chuyển vào đúng Controller. |
| **Bước 2** | **Kiểm tra phân quyền** | `app/Http/Middleware/RoleMiddleware.php` | Chặn người dùng chưa đăng nhập hoặc không phải quyền Admin khi truy cập nhóm đường dẫn /admin/*. |
| **Bước 3** | **Điều khiển nghiệp vụ** | `app/Http/Controllers/Client/*.php`<br>`app/Http/Controllers/Admin/*.php`<br>`app/Http/Controllers/Auth/AuthController.php` | Kiểm tra dữ liệu đầu vào (validate), tính toán logic nghiệp vụ và gọi xuống các lớp Model. |
| **Bước 4** | **Truy vấn CSDL (ORM)** | `app/Models/*.php`<br>`config/food_ordering.php` | Tương tác hai chiều với 12 bảng trong cơ sở dữ liệu MySQL (food_ordering) thông qua Eloquent ORM. |
| **Bước 5** | **Hiển thị Giao diện** | `resources/views/client/**/*.blade.php`<br>`resources/views/admin/**/*.blade.php`<br>`public/css/crumbo.css` | Nhận dữ liệu từ Controller, kế thừa khung trang từ `resources/views/layouts/client.blade.php` hoặc `resources/views/layouts/admin.blade.php` để trả về HTML cho trình duyệt. |

### Liên kết Khung Giao Diện Chung (Layouts & Partials):
1. **Tất cả 11 file trong thư mục `resources/views/client/`** đều kế thừa `@extends('layouts.client')` ở dòng số 1:
   - File `resources/views/layouts/client.blade.php` sẽ tự động nhúng:
     - File CSS: `public/css/crumbo.css` (dòng 10).
     - Thanh Menu đầu trang: `resources/views/partials/navigation.blade.php` (chứa các đường dẫn tới /, /menu, /my-orders, /profile, /admin/dashboard, /login, /cart).
     - Vùng nội dung chính của từng trang: `@yield('content')`.
     - Chân trang 4 cột và Thanh chuyển nhanh màn hình `resources/views/partials/preview_switcher.blade.php`.
2. **Tất cả 10 file trong thư mục `resources/views/admin/`** đều kế thừa `@extends('layouts.admin')` ở dòng số 1:
   - File `resources/views/layouts/admin.blade.php` cung cấp Sidebar quản trị bên trái liên kết trực tiếp giữa các trang /admin/dashboard, /admin/orders, /admin/categories, /admin/foods, /admin/coupons, /admin/reviews, /admin/users, /admin/settings.

---

## PHẦN 3: BÓC TÁCH CHI TIẾT TỪNG KHU VỰC TRÊN TRANG CHỦ (`resources/views/client/home.blade.php`) & CÁC FILE LIÊN KẾT

Trang chủ `resources/views/client/home.blade.php` được chia thành **7 khu vực riêng biệt**. Dưới đây là bản đồ chỉ rõ từng khu vực nằm ở dòng nào, lấy dữ liệu từ đâu, dùng CSS nào và liên kết sang file nào:

| Khu vực trên `home.blade.php` | Vị trí dòng trong `home.blade.php` | Vị trí CSS trong `public/css/crumbo.css` | Dữ liệu & File ảnh/video sử dụng | Liên kết khi bấm nút (Đi tới file nào?) |
| :--- | :--- | :--- | :--- | :--- |
| **1. Hero Banner 3D & Tag Giá Thẻ Bài (6 Slide Bánh)** | Dòng 14 → 395<br>*(JS điều khiển: dòng 1268 → 1480)* | Dòng 105 → 510<br>(.crumbo-hero-card, .hero-3d-cake-img, .crumbo-price-callout) | - Ảnh bánh 3D cỡ lớn: `public/images/cakes/IMG_REMOVE/*.png`<br>- Nguyên liệu bay 3D: `public/images/cakes/FRUITS/*.png` | - Nút **ORDER NOW** → dẫn tới /menu/{slug} (`resources/views/client/menu/show.blade.php`)<br>- Nút **TRA CỨU ĐƠN** → dẫn tới /my-orders (`resources/views/client/orders/index.blade.php`) |
| **2. Danh Mục Bánh Ngọt (8 Ô Màu Loang Ombré)** | Dòng 397 → 573 | Dòng 1801 → 2023<br>(.patisserie-couture-grid, .couture-cat-card) | - Biến $categories từ Model `app/Models/Category.php`<br>- Ảnh bánh 3D + quả mọng từ `public/images/cakes/IMG_REMOVE/` & `public/images/cakes/FRUITS/` | - Bấm vào bất kỳ ô danh mục nào → dẫn tới /menu?category={slug} (`resources/views/client/menu/index.blade.php`) và tự động lọc đúng danh mục đó. |
| **3. Top Bánh Được Đặt Nhiều Nhất Tuần Qua (Vòng Quay Nửa Hình Tròn + Tag Giá)** | Dòng 575 → 780<br>*(JS xoay vòng tròn: dòng 695 → 779)* | Dòng 2025 → 2285<br>(.bestseller-wheel-showcase, .wheel-cake-spoke, .clothing-hangtag-anchor) | - Biến $featuredFoods lấy 6 bánh nổi bật (is_featured = 1) từ Model `app/Models/Food.php` | - Nút **ĐẶT BÁNH NGAY** (POST /cart/add) → gửi sang `app/Http/Controllers/Client/CartController.php` (`resources/views/client/cart/index.blade.php`)<br>- Nút **Chi tiết** → dẫn tới `resources/views/client/menu/show.blade.php` |
| **4. Vé Vàng Khuyến Mãi & Đồng Hồ Đếm Ngược** | Dòng 782 → 865 | Dòng 1537 → 1594 & 2287 → 2320<br>(.crumbo-promo-banner, .coupon-ticket-card) | - Biến $coupons lấy từ bảng coupons qua Model `app/Models/Coupon.php` (CRUMBO20, FREESHIP, SWEET50) | - Bấm vào cuống vé sao chép mã giảm giá để dán vào ô nhập mã tại trang /checkout (`resources/views/client/checkout/create.blade.php`). |
| **5. Bánh Mới Ra Lò Hôm Nay (8 Món Mới)** | Dòng 867 → 950 | Dòng 2322 → 2380<br>(.new-arrivals-atelier-section, .new-halo-card) | - Biến $newFoods lấy 8 bánh mới nhất từ Model `app/Models/Food.php` | - Bấm ảnh/tên bánh hoặc nút **Chi tiết** → dẫn tới `resources/views/client/menu/show.blade.php`<br>- Bấm nút **Giỏ hàng** → dẫn tới `resources/views/client/cart/index.blade.php`. |
| **6. Rạp Video Nghệ Nhân 720p HD** | Dòng 952 → 1125 | Dòng 1672 → 1795 & 2382 → 2460<br>(.cinema-studio-section, .crumbo-video-reel-card) | - 5 file video thực tế trong `public/videos/cakes/*.mp4` & ảnh bìa `public/videos/cakes/*.jpg` | - Thanh sản phẩm gắn dưới mỗi video → dẫn trực tiếp tới /menu/{slug} (`resources/views/client/menu/show.blade.php`). |
| **7. Hành Trình Làm Bánh & Đăng Ký VIP Club** | Dòng 1127 → 1255 | Dòng 1595 → 1627<br>(.brand-pillar-box, .crumbo-newsletter-card) | - Ảnh ghép nghệ thuật từ `public/images/cakes/BANH_SINH_NHAT/` & `public/images/cakes/IMG_REMOVE/` | - Form đăng ký ưu đãi thành viên → gửi tới /register (`resources/views/client/auth/register.blade.php`). |

---

## PHẦN 4: CHI TIẾT 6 MODULE CHỨC NĂNG (CHỨC NĂNG NÀO VIẾT Ở FILE NÀO, LIÊN KẾT VỚI FILE NÀO)

Đây là bảng phân rã chi tiết để giao việc cho từng thành viên trong nhóm. Mỗi Module đã có sẵn **Bảng CSDL**, **Model** và **Giao diện Blade View**; thành viên nhận Module nào làm việc trực tiếp trên các file của Module đó.

---

### MODULE 0: NỀN TẢNG DÙNG CHUNG (ĐÃ HOÀN TẤT 100%)

Toàn bộ các file nền tảng dưới đây **đã được tạo sẵn hoàn chỉnh**, các thành viên trong nhóm **sử dụng chung và không tự ý sửa cấu trúc bảng**:

- **Cấu hình hằng số:** `config/food_ordering.php`
- **Khởi tạo các bảng MySQL:** `database/migrations/2026_11_13_000001_create_food_ordering_tables.php`
- **Dữ liệu mẫu 8 danh mục & 57 món bánh:** `database/seeders/DatabaseSeeder.php` (đọc từ `database/food_ordering.sql`)
- **Các Models Eloquent:** Toàn bộ các file trong `app/Models/*.php`
- **Khung Layout & CSS:** `resources/views/layouts/client.blade.php`, `resources/views/layouts/admin.blade.php`, `resources/views/partials/navigation.blade.php`, `public/css/crumbo.css`

---

### MODULE 1 (PHỤ TRÁCH: DUY ĐẠI): XÁC THỰC TÀI KHOẢN, HỒ SƠ CÁ NHÂN, SỔ ĐỊA CHỈ & QUẢN LÝ KHÁCH HÀNG
- **Người thực hiện:** **Duy Đại**
- **Bảng CSDL sử dụng:** users, addresses
- **Models sử dụng:** `app/Models/User.php`, `app/Models/Address.php`
- **Middleware bảo vệ:** `app/Http/Middleware/RoleMiddleware.php`

| Tên chức năng cụ thể | Route trong `routes/web.php` | Viết xử lý Backend tại Controller nào? | Hiển thị ở File Giao diện nào? | Liên kết với các File nào khác? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Đăng nhập tài khoản** | GET /login<br>POST /login<br>POST /logout | `app/Http/Controllers/Auth/AuthController.php`<br>(showLogin, login, logout) | `resources/views/client/auth/login.blade.php` | - Gọi `app/Models/User.php` kiểm tra trạng thái tài khoản.<br>- Nếu role = admin → chuyển tới `resources/views/admin/dashboard.blade.php`.<br>- Nếu role = customer → chuyển về `resources/views/client/home.blade.php`.<br>- Liên kết qua lại với `resources/views/client/auth/register.blade.php`. |
| **2. Đăng ký thành viên + CAPTCHA** | GET /register<br>POST /register | `app/Http/Controllers/Auth/AuthController.php`<br>(showRegister, register) | `resources/views/client/auth/register.blade.php` | - Sinh mã CAPTCHA lưu vào Session.<br>- Khi gửi biểu mẫu: đối chiếu CAPTCHA, tạo bản ghi mới qua `app/Models/User.php`, sau đó tự động đăng nhập. |
| **3. Cập nhật Hồ sơ & Đổi mật khẩu** | GET /profile<br>PUT /profile<br>PUT /profile/password | `app/Http/Controllers/Client/ProfileController.php`<br>(edit, update, changePassword) | `resources/views/client/profile/edit.blade.php`<br>*(Cột bên trái: dòng 13 → 54)* | - Đọc và cập nhật dữ liệu vào Model `app/Models/User.php` (bảng users). |
| **4. Quản lý Sổ địa chỉ nhận bánh** | POST /profile/addresses<br>PATCH /profile/addresses/{address}/default<br>DELETE /profile/addresses/{address} | `app/Http/Controllers/Client/AddressController.php`<br>(store, setDefault, destroy) | `resources/views/client/profile/edit.blade.php`<br>*(Cột bên phải: dòng 56 → 110)* | - Đọc/ghi vào Model `app/Models/Address.php` (bảng addresses).<br>- **Liên kết sang Lê Đình Tuấn:** Dữ liệu sổ địa chỉ sẽ được nạp sang ô chọn địa chỉ tại trang Thanh toán `resources/views/client/checkout/create.blade.php`. |
| **5. Admin Quản lý Khách hàng (Khóa/Mở TK)** | GET /admin/users<br>PATCH /admin/users/{user}/toggle-status | `app/Http/Controllers/Admin/UserController.php`<br>(index, toggleStatus) | `resources/views/admin/users/index.blade.php` | - Đọc danh sách từ `app/Models/User.php` kèm đếm số đơn hàng.<br>- Khi khóa tài khoản, `app/Http/Middleware/RoleMiddleware.php` và `app/Http/Controllers/Auth/AuthController.php` sẽ tự động chặn đăng nhập. |

---

### MODULE 2 (PHỤ TRÁCH: THU PHƯƠNG): TRANG CHỦ, THỰC ĐƠN BÁNH NGỌT & QUẢN TRỊ DANH MỤC / MÓN BÁNH
- **Người thực hiện:** **Thu Phương**
- **Bảng CSDL sử dụng:** categories, foods, food_images
- **Models sử dụng:** `app/Models/Category.php`, `app/Models/Food.php`, `app/Models/FoodImage.php`

| Tên chức năng cụ thể | Route trong `routes/web.php` | Viết xử lý Backend tại Controller nào? | Hiển thị ở File Giao diện nào? | Liên kết với các File nào khác? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Trang chủ CRUMBO** | GET / | `app/Http/Controllers/Client/HomeController.php`<br>(index) | `resources/views/client/home.blade.php` | - Lấy dữ liệu từ `app/Models/Category.php`, `app/Models/Food.php`, `app/Models/Coupon.php`.<br>- Liên kết trực tiếp sang `resources/views/client/menu/index.blade.php`, `resources/views/client/menu/show.blade.php` và `resources/views/client/cart/index.blade.php`. |
| **2. Thực đơn phân nhóm, Tìm kiếm & Bộ lọc giá** | GET /menu | `app/Http/Controllers/Client/MenuController.php`<br>(index) | `resources/views/client/menu/index.blade.php` | - Nhận tham số keyword, category, price_range, sort từ URL.<br>- Hiển thị 3 trạng thái món (available, out_of_stock, discontinued).<br>- Bấm vào từng món dẫn sang `resources/views/client/menu/show.blade.php`. |
| **3. Chi tiết món bánh 3D & Ghi chú đặt bánh** | GET /menu/{slug} | `app/Http/Controllers/Client/MenuController.php`<br>(show) | `resources/views/client/menu/show.blade.php` | - Truy vấn `app/Models/Food.php` kèm `app/Models/FoodImage.php` và `app/Models/Review.php`.<br>- Biểu mẫu đặt bánh gửi food_id, item_note, quantity sang `app/Http/Controllers/Client/CartController.php` của **Lê Đình Tuấn** → `resources/views/client/cart/index.blade.php`. |
| **4. Admin CRUD Danh mục bánh** | GET /admin/categories<br>POST /admin/categories<br>PUT /admin/categories/{category}<br>DELETE /admin/categories/{category} | `app/Http/Controllers/Admin/CategoryController.php`<br>(index, store, update, destroy) | `resources/views/admin/categories/index.blade.php` | - Thao tác với Model `app/Models/Category.php` (bảng categories).<br>- Kiểm tra nếu danh mục đang có bánh thì chặn xóa cứng.<br>- Mọi thay đổi tự động cập nhật ra `resources/views/client/home.blade.php` & `resources/views/client/menu/index.blade.php`. |
| **5. Admin CRUD Món bánh & Đổi nhanh 3 trạng thái bán** | GET /admin/foods<br>POST /admin/foods<br>PUT /admin/foods/{food}<br>PATCH /admin/foods/{food}/status | `app/Http/Controllers/Admin/FoodController.php`<br>(index, store, update, updateStatus, destroy) | `resources/views/admin/foods/index.blade.php` | - Thao tác với `app/Models/Food.php` và `app/Models/FoodImage.php`.<br>- Khi Admin đổi trạng thái sang hết hàng hoặc ngừng bán, các file `resources/views/client/menu/index.blade.php` và `resources/views/client/menu/show.blade.php` sẽ tự động khóa nút đặt bánh. |

---

### MODULE 3 (PHỤ TRÁCH: LÊ ĐÌNH TUẤN): GIỎ BÁNH NGỌT, ĐẶT HÀNG (CHECKOUT) & QUẢN LÝ MÃ GIẢM GIÁ (COUPONS)
- **Người thực hiện:** **Lê Đình Tuấn**
- **Bảng CSDL sử dụng:** carts, cart_items, coupons, orders, order_items
- **Models sử dụng:** `app/Models/Cart.php`, `app/Models/CartItem.php`, `app/Models/Coupon.php`, `app/Models/Order.php`, `app/Models/OrderItem.php`

| Tên chức năng cụ thể | Route trong `routes/web.php` | Viết xử lý Backend tại Controller nào? | Hiển thị ở File Giao diện nào? | Liên kết với các File nào khác? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Giỏ bánh ngọt (Thêm, sửa số lượng, sửa ghi chú, xóa)** | GET /cart<br>POST /cart/add<br>PATCH /cart/items/{item}<br>DELETE /cart/items/{item} | `app/Http/Controllers/Client/CartController.php`<br>(index, add, update, remove, clear) | `resources/views/client/cart/index.blade.php` | - Nhận dữ liệu thêm món từ `resources/views/client/home.blade.php` và `resources/views/client/menu/show.blade.php` của **Thu Phương**.<br>- Lưu vào Model `app/Models/Cart.php` và `app/Models/CartItem.php` (kèm ghi chú riêng từng món).<br>- Nút **TIẾN HÀNH ĐẶT BÁNH** dẫn sang `resources/views/client/checkout/create.blade.php`. |
| **2. Trang Thanh toán & Đặt giao bánh (Checkout)** | GET /checkout<br>POST /checkout<br>POST /checkout/coupon | `app/Http/Controllers/Client/CheckoutController.php`<br>(create, store, applyCoupon, removeCoupon) | `resources/views/client/checkout/create.blade.php` | - Đọc sổ địa chỉ từ `app/Models/Address.php` (**Duy Đại**), cấu hình phí ship & giờ mở cửa từ `app/Models/StoreSetting.php` (**Xuân Hoan**), kiểm tra mã giảm giá từ `app/Models/Coupon.php`.<br>- Khi bấm xác nhận: chạy DB::transaction() tạo bản ghi vào `app/Models/Order.php`, `app/Models/OrderItem.php`, `app/Models/OrderStatusHistory.php`, `app/Models/Payment.php`.<br>- Chuyển hướng sang `resources/views/client/orders/success.blade.php`. |
| **3. Thông báo Đặt bánh thành công** | GET /orders/{order}/success | `app/Http/Controllers/Client/CheckoutController.php`<br>(success) | `resources/views/client/orders/success.blade.php` | - Hiển thị nổi bật mã đơn từ Model `app/Models/Order.php`.<br>- Nút **THEO DÕI TIẾN TRÌNH 7 BƯỚC** dẫn sang `resources/views/client/orders/show.blade.php` của **Đinh Chi**. |
| **4. Admin Quản lý Mã giảm giá (Coupons)** | GET /admin/coupons<br>POST /admin/coupons<br>PUT /admin/coupons/{coupon}<br>DELETE /admin/coupons/{coupon} | `app/Http/Controllers/Admin/CouponController.php`<br>(index, store, update, destroy) | `resources/views/admin/coupons/index.blade.php` | - Thao tác với Model `app/Models/Coupon.php` (bảng coupons).<br>- Các mã giảm giá tạo ở đây sẽ hiển thị ở Khu vực Vé Vàng trên `resources/views/client/home.blade.php` và dùng để giảm tiền tại `resources/views/client/checkout/create.blade.php`. |

---

### MODULE 4 (PHỤ TRÁCH: ĐINH CHI): THEO DÕI ĐƠN HÀNG 7 BƯỚC, KHÁCH HỦY ĐƠN, BẢNG KANBAN & IN HÓA ĐƠN
- **Người thực hiện:** **Đinh Chi**
- **Bảng CSDL sử dụng:** orders, order_items, order_status_history
- **Models sử dụng:** `app/Models/Order.php`, `app/Models/OrderItem.php`, `app/Models/OrderStatusHistory.php`

| Tên chức năng cụ thể | Route trong `routes/web.php` | Viết xử lý Backend tại Controller nào? | Hiển thị ở File Giao diện nào? | Liên kết với các File nào khác? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Lịch sử đơn hàng của khách & Tra cứu mã đơn** | GET /my-orders | `app/Http/Controllers/Client/OrderController.php`<br>(index) | `resources/views/client/orders/index.blade.php` | - Lọc đơn theo 7 trạng thái hoặc tìm theo mã đơn trên Model `app/Models/Order.php`.<br>- Bấm nút **Xem tiến trình** dẫn sang `resources/views/client/orders/show.blade.php`. |
| **2. Chi tiết đơn hàng, Thanh tiến trình 7 bước & Khách hủy đơn** | GET /my-orders/{order}<br>POST /my-orders/{order}/cancel | `app/Http/Controllers/Client/OrderController.php`<br>(show, cancel) | `resources/views/client/orders/show.blade.php` | - Hiển thị thanh tiến trình 7 bước, danh sách món (`app/Models/OrderItem.php`) và nhật ký `app/Models/OrderStatusHistory.php`.<br>- **Khối Hủy đơn:** Chỉ cho phép hủy khi đơn đang ở trạng thái chờ xác nhận hoặc đã xác nhận; tự động hoàn trả tồn kho vào `app/Models/Food.php` và ghi nhật ký vào `app/Models/OrderStatusHistory.php`. |
| **3. Admin Danh sách đơn hàng & Bảng Kanban 4 cột** | GET /admin/orders<br>GET /admin/orders/{order}<br>PATCH /admin/orders/{order}/status | `app/Http/Controllers/Admin/OrderController.php`<br>(index, show, updateStatus) | `resources/views/admin/orders/index.blade.php`<br>&<br>`resources/views/admin/orders/show.blade.php` | - Hiển thị Bảng điều phối Kanban 4 cột trực quan và danh sách lọc đơn.<br>- Kiểm soát chuyển trạng thái tuần tự 7 bước hoặc từ chối đơn (bắt buộc nhập lý do hủy).<br>- Mọi cập nhật đều lưu vào `app/Models/OrderStatusHistory.php` và phản ánh tức thì bên trang khách `resources/views/client/orders/show.blade.php`. |
| **4. Xem & In hóa đơn bếp / giao hàng (Invoice)** | GET /admin/orders/{order}/invoice | `app/Http/Controllers/Admin/OrderController.php`<br>(invoice) | `resources/views/admin/orders/invoice.blade.php` | - Được mở từ nút **In hóa đơn** trong `resources/views/admin/orders/index.blade.php` và `resources/views/admin/orders/show.blade.php`.<br>- Hiển thị rõ mã đơn, người nhận, danh sách bánh, ghi chú riêng từng món và tổng tiền chuẩn máy in nhiệt. |

---

### MODULE 5 & MODULE 6 (PHỤ TRÁCH: XUÂN HOAN): THANH TOÁN, HOÀN TIỀN, ĐÁNH GIÁ 1–5 SAO, CẤU HÌNH QUÁN & DASHBOARD
- **Người thực hiện:** **Xuân Hoan**
- **Bảng CSDL sử dụng:** payments, reviews, store_settings, orders, foods
- **Models sử dụng:** `app/Models/Payment.php`, `app/Models/Review.php`, `app/Models/StoreSetting.php`, `app/Models/Order.php`, `app/Models/Food.php`

| Tên chức năng cụ thể | Route trong `routes/web.php` | Viết xử lý Backend tại Controller nào? | Hiển thị ở File Giao diện nào? | Liên kết với các File nào khác? |
| :--- | :--- | :--- | :--- | :--- |
| **1. Đối soát Thanh toán COD/VNPay & Xử lý Hoàn tiền** | PATCH /admin/payments/{order}/confirm | `app/Http/Controllers/Admin/PaymentController.php`<br>(confirmPayment) | `resources/views/admin/orders/show.blade.php` | - Liên kết với `app/Http/Controllers/Client/CheckoutController.php` (**Lê Đình Tuấn**) và `app/Http/Controllers/Admin/OrderController.php` (**Đinh Chi**).<br>- Quản lý 4 trạng thái thanh toán (unpaid, paid, refund_pending, refunded) trên `app/Models/Order.php` và `app/Models/Payment.php`.<br>- Xác nhận thu tiền COD hoặc xác nhận đã hoàn tiền cho khách khi hủy đơn đã thanh toán. |
| **2. Khách chấm điểm 1–5 sao & Nhận xét bánh** | POST /reviews | `app/Http/Controllers/Client/ReviewController.php`<br>(store) | Biểu mẫu đánh giá nằm tại `resources/views/client/orders/show.blade.php` *(dòng 119–153)* | - **Điều kiện mở khóa:** Chỉ hiển thị biểu mẫu đánh giá khi đơn hàng đã đạt trạng thái Hoàn thành (completed).<br>- Lưu vào bảng reviews qua `app/Models/Review.php`.<br>- **Liên kết đầu ra:** Đánh giá hiển thị ra trang Chi tiết bánh `resources/views/client/menu/show.blade.php` (**Thu Phương**) và trang Admin `resources/views/admin/reviews/index.blade.php`. |
| **3. Admin Kiểm duyệt Đánh giá sao** | GET /admin/reviews<br>PATCH /admin/reviews/{review}/toggle<br>DELETE /admin/reviews/{review} | `app/Http/Controllers/Admin/ReviewController.php`<br>(index, toggleApproval, destroy) | `resources/views/admin/reviews/index.blade.php` | - Cho phép Admin ẩn/hiện hoặc xóa các nhận xét không phù hợp trên Model `app/Models/Review.php`. |
| **4. Cấu hình Giờ mở cửa, Tạm nghỉ & Phí giao bánh** | GET /admin/settings<br>PUT /admin/settings | `app/Http/Controllers/Admin/SettingController.php`<br>(edit, update) | `resources/views/admin/settings.blade.php` | - Cập nhật bảng store_settings qua `app/Models/StoreSetting.php`.<br>- **Liên kết toàn hệ thống:** Giờ mở cửa hiển thị trên `resources/views/partials/navigation.blade.php`; phí giao hàng và ngưỡng miễn phí ship được dùng để tính tiền ở `resources/views/client/cart/index.blade.php` và `resources/views/client/checkout/create.blade.php` (**Lê Đình Tuấn**). |
| **5. Admin Dashboard Thống kê Doanh thu & Đơn hàng** | GET /admin/dashboard | `app/Http/Controllers/Admin/DashboardController.php`<br>(index) | `resources/views/admin/dashboard.blade.php` | - Tổng hợp dữ liệu từ `app/Models/Order.php` (doanh thu các đơn hoàn thành, lọc theo khoảng ngày), `app/Models/Food.php`, `app/Models/User.php`.<br>- Liên kết nhanh sang `resources/views/admin/orders/show.blade.php` (**Đinh Chi**) để xử lý các đơn mới đang chờ xác nhận. |

---

## PHẦN 5: BẢNG PHÂN CÔNG CHI TIẾT CHO 5 THÀNH VIÊN TRONG NHÓM

Danh sách phân công chính thức cho **5 thành viên** trong nhóm (mỗi thành viên phụ trách **20% khối lượng dự án**, sở hữu các file độc lập không đụng độ code):

1. **Lê Đình Tuấn** *(Module 3)*
2. **Đinh Chi** *(Module 4)*
3. **Thu Phương** *(Module 2)*
4. **Xuân Hoan** *(Module 5 & Module 6)*
5. **Duy Đại** *(Module 1)*

### 5.1. Bảng Tổng Hợp Phân Công 5 Thành Viên

| STT | Thành viên | Tỷ trọng | Module phụ trách | Bảng CSDL & Models | Các File Controller viết riêng | Các File Giao diện sở hữu riêng |
| :---: | :--- | :---: | :--- | :--- | :--- | :--- |
| **1** | **Lê Đình Tuấn** | **20%** | **Module 3:** Giỏ bánh, Đặt hàng (Checkout) & Mã giảm giá | - carts (`app/Models/Cart.php`)<br>- cart_items (`app/Models/CartItem.php`)<br>- coupons (`app/Models/Coupon.php`) | - `app/Http/Controllers/Client/CartController.php`<br>- `app/Http/Controllers/Client/CheckoutController.php`<br>- `app/Http/Controllers/Admin/CouponController.php` | - `resources/views/client/cart/index.blade.php`<br>- `resources/views/client/checkout/create.blade.php`<br>- `resources/views/client/orders/success.blade.php`<br>- `resources/views/admin/coupons/index.blade.php` |
| **2** | **Đinh Chi** | **20%** | **Module 4:** Theo dõi Đơn hàng 7 bước, Hủy đơn, Kanban 4 cột & In Hóa đơn | - orders (`app/Models/Order.php`)<br>- order_items (`app/Models/OrderItem.php`)<br>- order_status_history (`app/Models/OrderStatusHistory.php`) | - `app/Http/Controllers/Client/OrderController.php`<br>- `app/Http/Controllers/Admin/OrderController.php` | - `resources/views/client/orders/index.blade.php`<br>- `resources/views/client/orders/show.blade.php`<br>- `resources/views/admin/orders/index.blade.php`<br>- `resources/views/admin/orders/show.blade.php`<br>- `resources/views/admin/orders/invoice.blade.php` |
| **3** | **Thu Phương** | **20%** | **Module 2:** Trang chủ, Thực đơn bánh & Quản lý Danh mục / Món bánh | - categories (`app/Models/Category.php`)<br>- foods (`app/Models/Food.php`)<br>- food_images (`app/Models/FoodImage.php`) | - `app/Http/Controllers/Client/HomeController.php`<br>- `app/Http/Controllers/Client/MenuController.php`<br>- `app/Http/Controllers/Admin/CategoryController.php`<br>- `app/Http/Controllers/Admin/FoodController.php` | - `resources/views/client/home.blade.php`<br>- `resources/views/client/menu/index.blade.php`<br>- `resources/views/client/menu/show.blade.php`<br>- `resources/views/admin/categories/index.blade.php`<br>- `resources/views/admin/foods/index.blade.php` |
| **4** | **Xuân Hoan** | **20%** | **Module 5 & 6:** Thanh toán, Hoàn tiền, Đánh giá sao, Cấu hình & Dashboard | - payments (`app/Models/Payment.php`)<br>- reviews (`app/Models/Review.php`)<br>- store_settings (`app/Models/StoreSetting.php`) | - `app/Http/Controllers/Admin/PaymentController.php`<br>- `app/Http/Controllers/Client/ReviewController.php`<br>- `app/Http/Controllers/Admin/ReviewController.php`<br>- `app/Http/Controllers/Admin/SettingController.php`<br>- `app/Http/Controllers/Admin/DashboardController.php` | - `resources/views/admin/dashboard.blade.php`<br>- `resources/views/admin/settings.blade.php`<br>- `resources/views/admin/reviews/index.blade.php`<br>- *(Phối hợp khu vực Thanh toán trong `resources/views/client/checkout/create.blade.php` & Đánh giá sao trong `resources/views/client/orders/show.blade.php`)* |
| **5** | **Duy Đại** | **20%** | **Module 1:** Đăng nhập, Đăng ký CAPTCHA, Hồ sơ, Sổ địa chỉ & QL Khách hàng | - users (`app/Models/User.php`)<br>- addresses (`app/Models/Address.php`) | - `app/Http/Middleware/RoleMiddleware.php`<br>- `app/Http/Controllers/Auth/AuthController.php`<br>- `app/Http/Controllers/Client/ProfileController.php`<br>- `app/Http/Controllers/Client/AddressController.php`<br>- `app/Http/Controllers/Admin/UserController.php` | - `resources/views/client/auth/login.blade.php`<br>- `resources/views/client/auth/register.blade.php`<br>- `resources/views/client/profile/edit.blade.php`<br>- `resources/views/admin/users/index.blade.php` |

---

### 5.2. Phiếu Giao Việc Chi Tiết Cho Từng Thành Viên

#### 1. LÊ ĐÌNH TUẤN (Tỷ trọng: 20%): Giỏ bánh ngọt, Đặt hàng (Checkout) & Quản lý Mã giảm giá (Module 3)
- **Nhánh Git:** feature/tuan-cart-checkout
- **File sở hữu & trực tiếp code:**
  1. Models: `app/Models/Cart.php`, `app/Models/CartItem.php`, `app/Models/Coupon.php`
  2. Controllers:
     - `app/Http/Controllers/Client/CartController.php`
     - `app/Http/Controllers/Client/CheckoutController.php`
     - `app/Http/Controllers/Admin/CouponController.php`
  3. Giao diện Blade Views:
     - `resources/views/client/cart/index.blade.php`
     - `resources/views/client/checkout/create.blade.php`
     - `resources/views/client/orders/success.blade.php`
     - `resources/views/admin/coupons/index.blade.php`
- **Chi tiết công việc & liên kết với các bạn khác:**
  - Nhận dữ liệu thêm bánh từ trang của **Thu Phương**, lưu vào bảng carts & cart_items (tách dòng khi khác ghi chú riêng từng món). Tại `resources/views/client/cart/index.blade.php`, cho phép khách sửa số lượng, sửa **ghi chú chế biến riêng từng món** hoặc xóa món.
  - Tại trang Thanh toán `resources/views/client/checkout/create.blade.php`:
    - Lấy Sổ địa chỉ từ `app/Models/Address.php` (**Duy Đại**) và cấu hình phí giao hàng từ `app/Models/StoreSetting.php` (**Xuân Hoan**).
    - Kiểm tra điều kiện mã giảm giá từ `app/Models/Coupon.php` và tính tổng tiền thanh toán (total_amount = subtotal + shipping_fee - discount_amount).
    - Thực thi DB::transaction() chốt đơn: sinh mã đơn hàng (ORD-YYYYMMDD-XXXX), lưu vào bảng orders, chụp cứng giá bánh lúc đặt vào bảng order_items, trừ tồn kho trong `app/Models/Food.php`, tạo bản ghi lịch sử `app/Models/OrderStatusHistory.php` và giao dịch `app/Models/Payment.php`.
  - **Điểm liên kết sang Đinh Chi & Xuân Hoan:** Sau khi tạo đơn xong, chuyển tới `resources/views/client/orders/success.blade.php`; từ trang `resources/views/client/orders/success.blade.php` bấm nút theo dõi đơn sẽ chuyển sang `resources/views/client/orders/show.blade.php` của **Đinh Chi**.
  - Phụ trách CRUD Mã giảm giá Admin tại `resources/views/admin/coupons/index.blade.php`.

---

#### 2. ĐINH CHI (Tỷ trọng: 20%): Điều phối Đơn hàng 7 bước, Khách hủy đơn, Bảng Kanban 4 cột & In Hóa đơn (Module 4)
- **Nhánh Git:** feature/chi-orders-kanban
- **File sở hữu & trực tiếp code:**
  1. Models: `app/Models/Order.php`, `app/Models/OrderItem.php`, `app/Models/OrderStatusHistory.php`
  2. Controllers:
     - `app/Http/Controllers/Client/OrderController.php`
     - `app/Http/Controllers/Admin/OrderController.php`
  3. Giao diện Blade Views:
     - `resources/views/client/orders/index.blade.php`
     - `resources/views/client/orders/show.blade.php`
     - `resources/views/admin/orders/index.blade.php`
     - `resources/views/admin/orders/show.blade.php`
     - `resources/views/admin/orders/invoice.blade.php`
- **Chi tiết công việc & liên kết với các bạn khác:**
  - Phụ trách trang Lịch sử đơn hàng của khách tại `resources/views/client/orders/index.blade.php`: lọc theo 7 trạng thái và tìm kiếm theo mã đơn hàng.
  - Phụ trách trang Chi tiết & Tiến trình 7 bước tại `resources/views/client/orders/show.blade.php`: hiển thị thanh tiến trình 7 bước, nhật ký trạng thái, và **chức năng Khách hủy đơn** (chỉ mở khi đơn ở trạng thái chờ xác nhận hoặc đã xác nhận, bắt buộc nhập lý do hủy, tự động cộng trả tồn kho và hoàn lượt mã giảm giá).
  - Phụ trách quản lý đơn hàng Admin và **Bảng điều phối Kanban 4 cột** tại `resources/views/admin/orders/index.blade.php` & `resources/views/admin/orders/show.blade.php`: kiểm soát chuyển trạng thái tuần tự 7 bước không nhảy cóc, lưu lịch sử vào `app/Models/OrderStatusHistory.php`.
  - **Điểm liên kết sang Xuân Hoan:** Khi một đơn hàng đã thanh toán bị hủy, tự động chuyển trạng thái thanh toán sang Chờ hoàn tiền (refund_pending) để **Xuân Hoan** xử lý đối soát tại `app/Http/Controllers/Admin/PaymentController.php`; khi đơn hàng đạt Hoàn thành (completed), tự động mở khóa biểu mẫu Đánh giá sao của **Xuân Hoan** ngay trên `resources/views/client/orders/show.blade.php`.
  - Phụ trách trang **In hóa đơn (`resources/views/admin/orders/invoice.blade.php`)** hiển thị rõ mã đơn, SĐT, danh sách bánh và ghi chú riêng từng món cho bếp bánh.

---

#### 3. THU PHƯƠNG (Tỷ trọng: 20%): Trang chủ, Thực đơn Bánh ngọt & Quản trị Danh mục / Món bánh (Module 2)
- **Nhánh Git:** feature/phuong-home-menu
- **File sở hữu & trực tiếp code:**
  1. Models: `app/Models/Category.php`, `app/Models/Food.php`, `app/Models/FoodImage.php`
  2. Controllers:
     - `app/Http/Controllers/Client/HomeController.php`
     - `app/Http/Controllers/Client/MenuController.php`
     - `app/Http/Controllers/Admin/CategoryController.php`
     - `app/Http/Controllers/Admin/FoodController.php`
  3. Giao diện Blade Views:
     - `resources/views/client/home.blade.php`
     - `resources/views/client/menu/index.blade.php`
     - `resources/views/client/menu/show.blade.php`
     - `resources/views/admin/categories/index.blade.php`
     - `resources/views/admin/foods/index.blade.php`
- **Chi tiết công việc & liên kết với các bạn khác:**
  - Phụ trách hiển thị dữ liệu động trên Trang chủ `resources/views/client/home.blade.php` (Banner 3D, 8 ô Danh mục màu loang Ombré, Vòng quay nửa hình tròn Top 6 bánh bán chạy + Tag giá, Bánh mới ra lò, Rạp Video HD).
  - Phụ trách trang Thực đơn tại `resources/views/client/menu/index.blade.php`: tìm kiếm theo từ khóa, lọc theo danh mục, lọc theo khoảng giá, sắp xếp theo giá.
  - Phụ trách trang Chi tiết bánh tại `resources/views/client/menu/show.blade.php`: chuyển đổi ảnh góc chụp từ `app/Models/FoodImage.php`, hiển thị nguyên liệu, nhập ghi chú riêng từng món.
  - **Điểm liên kết sang Lê Đình Tuấn:** Biểu mẫu thêm vào giỏ trên `resources/views/client/menu/show.blade.php` và nút Đặt bánh trên Vòng quay `resources/views/client/home.blade.php` sẽ gửi dữ liệu sang `app/Http/Controllers/Client/CartController.php` của **Lê Đình Tuấn**.
  - Phụ trách CRUD 8 Danh mục bánh (`resources/views/admin/categories/index.blade.php` — chặn xóa danh mục đang có bánh) và CRUD Món bánh (`resources/views/admin/foods/index.blade.php` — Upload ảnh & quản lý 3 trạng thái: Còn hàng, Tạm hết hàng, Ngừng bán).

---

#### 4. XUÂN HOAN (Tỷ trọng: 20%): Thanh toán & Hoàn tiền + Đánh giá 1–5 sao, Cấu hình tiệm bánh & Dashboard Thống kê (Module 5 + Module 6)
- **Nhánh Git:** feature/hoan-payment-review-dashboard
- **File sở hữu & trực tiếp code:**
  1. Models: `app/Models/Payment.php`, `app/Models/Review.php`, `app/Models/StoreSetting.php`
  2. Controllers:
     - `app/Http/Controllers/Admin/PaymentController.php`
     - `app/Http/Controllers/Client/ReviewController.php`
     - `app/Http/Controllers/Admin/ReviewController.php`
     - `app/Http/Controllers/Admin/SettingController.php`
     - `app/Http/Controllers/Admin/DashboardController.php`
  3. Giao diện Blade Views:
     - `resources/views/admin/dashboard.blade.php`
     - `resources/views/admin/settings.blade.php`
     - `resources/views/admin/reviews/index.blade.php`
     - *(và phần xử lý biểu mẫu đánh giá trong `resources/views/client/orders/show.blade.php` dòng 119–153)*
- **Chi tiết công việc & liên kết với các bạn khác:**
  - **Xử lý Thanh toán & Hoàn tiền (`app/Models/Payment.php`):** Quản lý 4 trạng thái thanh toán (Chưa thanh toán, Đã thanh toán, Chờ hoàn tiền, Đã hoàn tiền) độc lập với 7 trạng thái đơn hàng; xử lý xác nhận thu tiền COD / VNPay và nút xác nhận hoàn tiền trong `resources/views/admin/orders/show.blade.php`.
  - **Đánh giá chất lượng bánh 1–5 sao (`app/Models/Review.php`):** Xử lý biểu mẫu chấm điểm 1–5 sao khi đơn hàng đạt Hoàn thành (mỗi món trong 1 đơn đánh giá 1 lần), hiển thị điểm sao sang trang Chi tiết bánh `resources/views/client/menu/show.blade.php` của **Thu Phương**, và kiểm duyệt ẩn/hiện đánh giá tại `resources/views/admin/reviews/index.blade.php`.
  - **Cấu hình tiệm bánh (`resources/views/admin/settings.blade.php`):** Chỉnh giờ mở/đóng cửa, bật/tắt tạm nghỉ nhận đơn, chỉnh phí ship mặc định và ngưỡng miễn phí ship (liên kết trực tiếp với thanh điều hướng `resources/views/partials/navigation.blade.php` và trang Thanh toán `resources/views/client/checkout/create.blade.php` của **Lê Đình Tuấn**).
  - **Dashboard Thống kê (`resources/views/admin/dashboard.blade.php`):** Thống kê tổng doanh thu thực thu (các đơn đã hoàn thành), lọc theo khoảng ngày, biểu đồ doanh thu 7 ngày và top bánh bán chạy.

---

#### 5. DUY ĐẠI (Tỷ trọng: 20%): Tài khoản, Đăng ký CAPTCHA, Hồ sơ cá nhân, Sổ địa chỉ & Quản lý khách hàng (Module 1)
- **Nhánh Git:** feature/dai-auth-profile
- **File sở hữu & trực tiếp code:**
  1. Models: `app/Models/User.php`, `app/Models/Address.php`
  2. Middleware & Controllers:
     - `app/Http/Middleware/RoleMiddleware.php`
     - `app/Http/Controllers/Auth/AuthController.php`
     - `app/Http/Controllers/Client/ProfileController.php`
     - `app/Http/Controllers/Client/AddressController.php`
     - `app/Http/Controllers/Admin/UserController.php`
  3. Giao diện Blade Views:
     - `resources/views/client/auth/login.blade.php`
     - `resources/views/client/auth/register.blade.php`
     - `resources/views/client/profile/edit.blade.php`
     - `resources/views/admin/users/index.blade.php`
- **Chi tiết công việc & liên kết với các bạn khác:**
  - Xây dựng Đăng ký tài khoản có kiểm tra mã bảo mật **CAPTCHA** tại `resources/views/client/auth/register.blade.php`, mã hóa mật khẩu an toàn.
  - Xây dựng Đăng nhập tại `resources/views/client/auth/login.blade.php`, phân quyền bằng `app/Http/Middleware/RoleMiddleware.php`: nếu là quản trị viên (admin) chuyển vào `resources/views/admin/dashboard.blade.php` (của **Xuân Hoan**), nếu là khách hàng (customer) chuyển về `resources/views/client/home.blade.php` (của **Thu Phương**), nếu tài khoản bị khóa thì chặn đăng nhập.
  - Xây dựng cập nhật hồ sơ, đổi mật khẩu và CRUD Sổ địa chỉ nhận bánh tại `resources/views/client/profile/edit.blade.php` (tương tác với `app/Models/Address.php`, khi đặt 1 địa chỉ làm mặc định thì các địa chỉ khác tự bỏ mặc định).
  - **Điểm liên kết sang Lê Đình Tuấn:** Danh sách địa chỉ lưu qua `app/Models/Address.php` của **Duy Đại** sẽ được **Lê Đình Tuấn** gọi ra ở ô chọn địa chỉ nhận bánh tại trang Thanh toán `resources/views/client/checkout/create.blade.php`.
  - Xây dựng trang Admin Quản lý khách hàng tại `resources/views/admin/users/index.blade.php`: thống kê số đơn đã đặt và nút Khóa/Mở khóa tài khoản.

---

## PHẦN 6: HƯỚNG DẪN CHẠY DỰ ÁN CHO 5 THÀNH VIÊN TRONG NHÓM

Khi gửi mã nguồn cho 5 thành viên trong nhóm, mỗi bạn chỉ cần chạy 4 lệnh sau trong Terminal tại thư mục `food-ordering/`:

<pre>
# 1. Cài đặt thư viện (nếu chưa có thư mục vendor)
composer install

# 2. Tạo mới toàn bộ 12 bảng và nạp sẵn dữ liệu mẫu (8 danh mục, 57 món bánh, đơn hàng mẫu)
php artisan migrate:fresh --seed

# 3. Xóa bộ nhớ đệm giao diện
php artisan view:clear

# 4. Khởi chạy máy chủ phát triển tại http://127.0.0.1:8000
php artisan serve
</pre>
