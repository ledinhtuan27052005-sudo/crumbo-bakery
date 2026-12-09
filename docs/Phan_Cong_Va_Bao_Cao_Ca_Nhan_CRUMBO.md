# PHÂN CÔNG & ĐÁNH GIÁ CÔNG VIỆC NHÓM + 05 BÁO CÁO CÔNG VIỆC CÁ NHÂN
*(Soạn theo đúng Mẫu trang 9 & Mẫu trang 10 — Hướng dẫn trình bày báo cáo Lập trình Web, Khoa CNTT & KTS)*

---

## PHẦN A: PHÂN CÔNG VÀ ĐÁNH GIÁ CÔNG VIỆC CỦA NHÓM *(Chèn vào Mục 3 — trang `i, ii`)*

**Tên đề tài:** Xây dựng hệ thống Hỗ trợ Đặt Bánh và Quản lý Đơn hàng Trực tuyến — CRUMBO Artisan Bakery & Patisserie  
**Nhóm/lớp:** `[Điền mã lớp / số nhóm]`  
**Ngày chốt đánh giá:** 10/12/2026  
**Kho mã nguồn hoặc nơi lưu minh chứng:** https://github.com/ledinhtuan27052005-sudo/crumbo-bakery  
**Địa chỉ website triển khai (HTTPS):** https://crumbo-web-production.up.railway.app

| STT | Họ tên, mã sinh viên | Công việc được giao và sản phẩm chính | Kết quả thực tế; trạng thái | Minh chứng / Mã nhiệm vụ | Tự đánh giá* | Giảng viên đánh giá* |
| :---: | :--- | :--- | :--- | :--- | :---: | :---: |
| 1 | **Đinh Thị Huệ Chi**<br>MSV: **20230990** | **1. Xây dựng toàn bộ Cơ sở dữ liệu:** Thiết kế 18 bảng MySQL chuẩn hóa (PK, FK, ràng buộc `restrictOnDelete`/`cascadeOnDelete`), viết Migration, Seeder tự động nạp dữ liệu mẫu và bộ Eloquent Models.<br>**2. Hoàn thiện các chức năng dành cho Admin (và điều phối Staff):** Dashboard thống kê doanh thu & xuất CSV chống Formula Injection; Cấu hình cửa hàng (`store_settings`); CRUD Danh mục, Món bánh, Ảnh, Tùy chọn & đổi nhanh 3 trạng thái tồn kho; Quản lý Đơn hàng 7 trạng thái, Bảng điều phối Kanban 4 cột & In hóa đơn; Đối soát Thanh toán & Xác nhận Hoàn tiền; CRUD Mã giảm giá; Kiểm duyệt Đánh giá; Quản lý Tài khoản & Nhân sự Staff. | Hoàn thành đầy đủ CSDL 18 bảng liên kết chặt chẽ và toàn bộ 10 màn hình cổng quản trị Admin/Staff vận hành mượt.<br>**Trạng thái: HT** | GitHub `@Chee2110` — PR `#1` (`b609b4a`), commit `b3ec22b`<br>CSDL: `database/food_ordering.sql`, `database/migrations/*`, `app/Models/*`<br>Admin: `app/Http/Controllers/Admin/*`<br>Tests: `Module4OrdersKanbanTest`, `Module4And5OrdersVnpayRefundTest`, `Module6ReviewsDashboardSettingsTest` (PASS 100%) | **10** | |
| 2 | **Đỗ Duy Đại**<br>MSV: **20233652** | **Hoàn thiện chức năng Đăng nhập & Đăng ký:** Xây dựng luồng Đăng nhập (kiểm tra trạng thái hoạt động, điều hướng theo 3 vai trò `admin`/`staff`/`customer`, tái tạo Session chống Session Fixation), Đăng ký thành viên kèm mã bảo mật CAPTCHA lưu Session & băm mật khẩu Bcrypt, Đăng xuất; xây dựng tầng phân quyền RBAC (`RoleMiddleware`), khóa tài khoản tức thì (`EnsureUserIsActive`) và HTTP Security Headers (`SecurityHeaders`). | Đã xây dựng khung chức năng đăng nhập, đăng ký, CAPTCHA và phân quyền cơ bản — **nhưng chưa hoàn thiện** (phần nâng cấp RBAC 3 vai trò `staff`, middleware khóa tài khoản tức thì `EnsureUserIsActive` và `SecurityHeaders` được nhóm phối hợp hoàn thiện tích hợp bổ sung).<br>**Trạng thái: MP** | Controllers: `AuthController.php`<br>Middleware: `RoleMiddleware.php`, `EnsureUserIsActive.php`, `SecurityHeaders.php`<br>Views: `client/auth/login.blade.php`, `register.blade.php`<br>Tests: `Module1AuthProfileAddressTest`, `StaffRoleRbacTest`, `SecurityHeadersTest` (PASS 100% sau tích hợp) | **8** | |
| 3 | **Lê Đình Tuấn**<br>MSV: **20230714** | **1. Xây dựng các chức năng dành cho Khách vãng lai:** Trang chủ CRUMBO 7 phân khu (Hero 3D, 8 danh mục, vòng quay bánh bán chạy, vé khuyến mãi, bánh mới, video HD, đăng ký nhận tin `newsletter_subscribers`), Thực đơn bánh ngọt kèm tìm kiếm, lọc danh mục/khoảng giá (`COALESCE(sale_price, price)`), sắp xếp & phân trang; Chi tiết món bánh (`/menu/{slug}`) kèm ảnh phụ, tùy chọn kích cỡ, đánh giá đã duyệt và hiển thị trạng thái mở/đóng cửa quán.<br>**2. Vẽ toàn bộ sơ đồ Phân tích & Thiết kế hệ thống:** Đủ 9 nhóm sơ đồ UML Hướng Đối tượng (14 sơ đồ SVG + 7 kịch bản UC + 2 giải thuật giả mã).<br>**3. Phối hợp tích hợp hệ thống:** Tối ưu Responsive đa màn hình, kiểm thử tổng thể **55/55 PHPUnit PASS** và triển khai Hosting HTTPS trên Railway. | Hoàn thành trọn vẹn phân hệ Khách vãng lai, bộ 9 nhóm sơ đồ PTTKHT chuẩn hóa và triển khai HTTPS live ổn định.<br>**Trạng thái: HT** | GitHub `@ledinhtuan27052005-sudo` — commits `ef1e182`, `43fda0d`, `6cec710`<br>Code: `HomeController.php`, `MenuController.php`, `client/home.blade.php`, `client/menu/*`, `public/css/crumbo.css`, `Dockerfile`<br>Sơ đồ: `docs/Tong_Hop_So_Do_PTTKHT_CRUMBO.html`<br>Tests: `Module2MenuAndCatalogTest`, `BugFixesRegressionTest` (PASS 100%) | **10** | |
| 4 | **Vũ Thị Thu Phương**<br>MSV: **20230550** | **Xây dựng các chức năng dành cho Khách đã đăng nhập (Nhóm 1–4):**<br>1. Quản lý Hồ sơ cá nhân & Đổi mật khẩu (`ProfileController`).<br>2. Quản lý Sổ địa chỉ nhận bánh & chọn địa chỉ mặc định (`AddressController`).<br>3. Giỏ hàng & Ghi chú chế biến riêng từng món, tách dòng theo tùy chọn kích cỡ (`CartController`).<br>4. Đặt hàng an toàn với `DB::transaction()`, Snapshot giá vào `order_items`/`order_item_options`, kiểm tra giờ mở cửa & tồn kho, áp mã giảm giá (`Coupon`/`CouponUsage`) và tính phí giao hàng (`CheckoutController`). | Đã xây dựng các luồng chính hồ sơ, sổ địa chỉ, giỏ bánh và đặt hàng — **nhưng chưa hoàn thiện đủ** một số ràng buộc biên (tái kiểm tra tồn kho `available`, xử lý mã giảm giá nhập tay chưa bấm áp dụng và lọc tham số giỏ hàng được nhóm rà soát hoàn thiện bổ sung).<br>**Trạng thái: MP** | Controllers: `ProfileController.php`, `AddressController.php`, `CartController.php`, `CheckoutController.php`<br>Views: `client/profile/edit.blade.php`, `client/cart/index.blade.php`, `client/checkout/create.blade.php`<br>Tests: `Module1AuthProfileAddressTest`, `Module3CartCouponCheckoutTest` (PASS 100% sau tích hợp) | **9** | |
| 5 | **Nguyễn Xuân Hoan**<br>MSV: **20230271** | **Xây dựng các chức năng dành cho Khách đã đăng nhập (Nhóm 5–9):**<br>5. Thanh toán COD & trực tuyến VNPay / MoMo (`CheckoutController@vnpayGateway`, `vnpayReturn`, `payments`).<br>6. Trang Đặt hàng thành công (`orders/success`) & gửi Email xác nhận đơn hàng HTML (`OrderPlacedMail`).<br>7. Lịch sử & Theo dõi tiến trình 7 trạng thái đơn hàng cá nhân + chống xem chéo IDOR (`Client\OrderController`).<br>8. Hủy đơn hàng hợp lệ khi `pending` (lý do hủy, hoàn `used_count`, xóa `coupon_usages`, chuyển `refund_pending` nếu đã thanh toán).<br>9. Đánh giá 1–5 sao & nhận xét món bánh sau khi đơn hoàn thành (`Client\ReviewController`). | Đã xây dựng các luồng chính thanh toán, trang thành công, theo dõi đơn, hủy đơn và đánh giá — **nhưng chưa hoàn thiện đủ** một số ca biên & ràng buộc an toàn (xóa `coupon_usages` khi hủy đơn, ràng buộc `food_id` thuộc đơn khi đánh giá và chống xem chéo IDOR được nhóm rà soát hoàn thiện bổ sung).<br>**Trạng thái: MP** | Controllers: `Client\OrderController.php`, `Client\ReviewController.php`, `CheckoutController.php` (luồng VNPay/MoMo & Success), `Mail/OrderPlacedMail.php`<br>Views: `client/orders/vnpay.blade.php`, `success.blade.php`, `index.blade.php`, `show.blade.php`<br>Tests: `Module4And5OrdersVnpayRefundTest`, `Module6ReviewsDashboardSettingsTest` (PASS 100% sau tích hợp) | **8** | |

*\* Ghi điểm hoặc mức đánh giá theo thang do giảng viên công bố. Cột của giảng viên để trống khi nhóm nộp.*  
**Quy ước trạng thái:** HT = hoàn thành; MP = hoàn thành một phần; CHT = chưa hoàn thành.

**Công việc phối hợp hoặc thay đổi phân công đáng chú ý:**  
- Nhóm thống nhất mở rộng thêm vai trò **Nhân viên bếp (`staff`)** bên cạnh `admin` và `customer` để tách rõ quyền vận hành bếp (Kanban 4 cột, cập nhật trạng thái đơn, in hóa đơn, đổi tồn kho món) khỏi quyền quản trị nhạy cảm (Dashboard doanh thu, hoàn tiền, quản lý tài khoản, cấu hình tiệm).
- **Lê Đình Tuấn** (`20230714`) và **Đinh Thị Huệ Chi** (`20230990`) là hai thành viên chịu trách nhiệm tích hợp cuối cùng, trực tiếp rà soát và hoàn thiện bổ sung các ca biên chưa hoàn thiện đủ ở phần xác thực phân quyền (`Đỗ Duy Đại`), đặt hàng (`Vũ Thị Thu Phương`) và sau đặt hàng (`Nguyễn Xuân Hoan`) để hệ thống đạt **55/55 PHPUnit PASS** và vận hành ổn định trên Railway HTTPS.

**Ý kiến khác nhau hoặc nội dung cần giảng viên xem xét, nếu có:** Không có.

**Xác nhận đã đọc và có cơ hội phản hồi nội dung phân công:**
- Thành viên 1 (Đinh Thị Huệ Chi — 20230990): ..........................
- Thành viên 2 (Đỗ Duy Đại — 20233652): ................................
- Thành viên 3 (Lê Đình Tuấn — 20230714): .............................
- Thành viên 4 (Vũ Thị Thu Phương — 20230550): ....................
- Thành viên 5 (Nguyễn Xuân Hoan — 20230271): .....................
- Nhóm trưởng: .......................................................................

*Chữ ký xác nhận việc đã đọc, không thay thế đánh giá độc lập của giảng viên. Nếu có ý kiến khác nhau, ghi nhận và cung cấp minh chứng; không ép thành viên ký xác nhận nội dung không đồng ý.*

---
---

## PHẦN B: 05 BÁO CÁO CÔNG VIỆC CÁ NHÂN *(Chèn vào Phụ lục A — đúng Mẫu trang 10)*

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 1: ĐINH THỊ HUỆ CHI

**Họ và tên:** Đinh Thị Huệ Chi &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** 20230990  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ 13/11/2026 đến 10/12/2026

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| NV1-01 | Xây dựng toàn bộ Cơ sở dữ liệu (18 bảng MySQL), Migrations, Seeder & Eloquent Models | Hoàn thiện CSDL `food_ordering` đủ PK/FK (`restrictOnDelete`, `cascadeOnDelete`), seeder idempotent nạp 64 sản phẩm & dữ liệu mẫu, 16 Eloquent Models | HT | `database/food_ordering.sql`, `database/migrations/*`, `database/seeders/DatabaseSeeder.php`, `app/Models/*.php` |
| NV1-02 | Xây dựng Admin quản lý Danh mục, Món bánh, Ảnh, Tùy chọn & Đổi nhanh trạng thái tồn kho | CRUD đầy đủ danh mục (chặn xóa khi còn món), món bánh, ảnh phụ, tùy chọn kích cỡ; route `PATCH /admin/foods/{food}/status` cho Staff/Admin | HT | `app/Http/Controllers/Admin/CategoryController.php`, `FoodController.php`, `resources/views/admin/categories/*`, `admin/foods/*` |
| NV1-03 | Xây dựng Admin/Staff quản lý Đơn hàng 7 trạng thái, Bảng Kanban 4 cột & In hóa đơn | Kanban 4 cột trực quan, chặn lùi trạng thái, hủy đơn có lý do + hoàn lượt mã giảm giá + ghi `order_status_history`, in hóa đơn theo `store_settings` | HT | `app/Http/Controllers/Admin/OrderController.php`, `resources/views/admin/orders/*`, PR `#1` (`b3ec22b`, `b609b4a`), `tests/Feature/Module4OrdersKanbanTest.php` |
| NV1-04 | Xây dựng Admin Dashboard, Đối soát thanh toán/hoàn tiền, Mã giảm giá, Đánh giá, Tài khoản & Cấu hình quán | Dashboard lọc ngày + xuất CSV chống Formula Injection; xác nhận COD/hoàn tiền; CRUD coupon; duyệt/phản hồi đánh giá; quản lý user/staff; cấu hình quán | HT | `app/Http/Controllers/Admin/DashboardController.php`, `PaymentController.php`, `CouponController.php`, `ReviewController.php`, `UserController.php`, `SettingController.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Thiết kế cấu trúc CSDL tách biệt hoàn toàn 7 trạng thái đơn hàng (`order_status`) và 4 trạng thái thanh toán (`payment_status`), bổ sung bảng `order_items` & `order_item_options` lưu cứng dữ liệu giá tại thời điểm đặt và khóa ngoại `restrictOnDelete()` trên `categories -> foods`. Ở cổng quản trị, cài đặt máy trạng thái đơn hàng chỉ cho tiến một chiều (`$targetRank > $currentRank`) trong `Admin\OrderController::updateStatus()` và hàm làm sạch xuất CSV chống Formula Injection trong `DashboardController`.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `database/food_ordering.sql`, `food-ordering/database/migrations/2026_11_13_000001_create_food_ordering_tables.php`, `2026_12_10_000001_add_admin_reply_to_reviews_table.php`
  - `food-ordering/app/Models/*.php` & toàn bộ `food-ordering/app/Http/Controllers/Admin/*.php`
  - `food-ordering/tests/Feature/Module4OrdersKanbanTest.php`
  - Minh chứng GitHub: Tài khoản **`@Chee2110`** — Pull Request `#1` (`b609b4a`), commit `b3ec22b` trên nhánh `feature/chi-orders-kanban`.
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `php artisan migrate --seed` để kiểm chứng khởi tạo 18 bảng CSDL không lỗi; chạy `.\vendor\bin\phpunit tests/Feature/Module4OrdersKanbanTest.php tests/Feature/Module4And5OrdersVnpayRefundTest.php tests/Feature/Module6ReviewsDashboardSettingsTest.php` (100% PASS); đăng nhập `admin@crumbo.vn` và `staff@crumbo.vn` kiểm tra toàn bộ cổng quản trị và Kanban.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Cung cấp lược đồ 18 bảng và bộ Models nền tảng cho cả 4 thành viên; phối hợp **Đỗ Duy Đại** áp middleware phân quyền `role:admin` và `role:admin,staff` cho các route quản trị; nhận dữ liệu đơn hàng/đánh giá từ **Vũ Thị Thu Phương** và **Nguyễn Xuân Hoan**; phối hợp **Lê Đình Tuấn** đồng bộ ERD và tích hợp triển khai MySQL trên Railway.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã bổ sung migration `admin_reply` cho bảng `reviews` và chỉnh `DatabaseSeeder` nạp dữ liệu theo từng bảng để chạy ổn định trên môi trường Docker/Railway.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** **10/10**  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thành trọn vẹn toàn bộ nền tảng Cơ sở dữ liệu 18 bảng và hệ thống chức năng quản trị Admin/Staff, có minh chứng PR `#1` và kiểm thử tự động PASS 100%.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** 10/12/2026 &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 2: ĐỖ DUY ĐẠI

**Họ và tên:** Đỗ Duy Đại &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** 20233652  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ 13/11/2026 đến 10/12/2026

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| NV2-01 | Xây dựng chức năng Đăng nhập & Đăng xuất | Xác thực email/mật khẩu Bcrypt, kiểm tra tài khoản không bị khóa (`status = active`), tái tạo Session (`regenerate`), điều hướng đúng 3 vai trò (`admin → dashboard`, `staff → kanban`, `customer → home`) | HT | `app/Http/Controllers/Auth/AuthController.php` (`showLogin`, `login`, `logout`), `resources/views/client/auth/login.blade.php` |
| NV2-02 | Xây dựng chức năng Đăng ký tài khoản kèm CAPTCHA | Sinh mã CAPTCHA lưu Session, kiểm tra email duy nhất (`Rule::unique`), định dạng SĐT, xác nhận mật khẩu, mã hóa `Hash::make()` và tự động đăng nhập sau đăng ký | HT | `app/Http/Controllers/Auth/AuthController.php` (`showRegister`, `register`), `resources/views/client/auth/register.blade.php` |
| NV2-03 | Xây dựng tầng Phân quyền RBAC 3 vai trò & Bảo mật phiên làm việc | Xây dựng phân quyền cơ bản; phần mở rộng vai trò `staff`, `EnsureUserIsActive` và `SecurityHeaders` được nhóm phối hợp hoàn thiện bổ sung ở giai đoạn tích hợp | MP | `app/Http/Middleware/RoleMiddleware.php`, `EnsureUserIsActive.php`, `SecurityHeaders.php`, `app/Http/Kernel.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Kết hợp kiểm tra CAPTCHA phía máy chủ trong Session khi đăng ký để chống spam tài khoản tự động; đồng thời viết middleware `EnsureUserIsActive` chạy toàn cục trên nhóm `web` nhằm lập tức hủy phiên (`Auth::logout()`, `invalidate()`, `regenerateToken()`) ngay ở request kế tiếp nếu Admin khóa tài khoản đó, không để phiên cũ tiếp tục thao tác.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `food-ordering/app/Http/Controllers/Auth/AuthController.php`
  - `food-ordering/app/Http/Middleware/RoleMiddleware.php`, `EnsureUserIsActive.php`, `SecurityHeaders.php`
  - `food-ordering/resources/views/client/auth/login.blade.php`, `register.blade.php`
  - `food-ordering/tests/Feature/Module1AuthProfileAddressTest.php`, `StaffRoleRbacTest.php`, `SecurityHeadersTest.php`
  - Link commit / nhánh GitHub: `[Cập nhật sau khi push/PR của Đỗ Duy Đại]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module1AuthProfileAddressTest.php tests/Feature/StaffRoleRbacTest.php tests/Feature/SecurityHeadersTest.php` (100% PASS); thử đăng ký sai CAPTCHA (bị từ chối), đăng nhập tài khoản bị khóa `hoangnam@gmail.com` (bị chặn), và thử truy cập `/admin/dashboard` bằng tài khoản `customer`/`staff` (trả `403`).
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Dùng bảng `users` do **Đinh Thị Huệ Chi** thiết kế; cung cấp phiên đăng nhập đã xác thực cho phân hệ Khách đã đăng nhập của **Vũ Thị Thu Phương** và **Nguyễn Xuân Hoan**; phối hợp **Đinh Thị Huệ Chi** bảo vệ toàn bộ route `/admin/*`.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Chưa hoàn thiện toàn bộ tầng phân quyền mở rộng 3 vai trò (`staff`), khóa phiên tức thì (`EnsureUserIsActive`) và kiểm thử hồi quy tự động nên được nhóm hỗ trợ hoàn thiện ở giai đoạn tích hợp cuối; chưa tích hợp đăng nhập OAuth (Google/Facebook).

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** **8/10**  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Đã hoàn thành chức năng đăng nhập, đăng ký và CAPTCHA cốt lõi, nhưng chưa hoàn thiện trọn vẹn phần phân quyền mở rộng & bảo mật nâng cao nên tự đánh giá mức 8/10.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** 10/12/2026 &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 3: LÊ ĐÌNH TUẤN

**Họ và tên:** Lê Đình Tuấn &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** 20230714  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ 13/11/2026 đến 10/12/2026

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| NV3-01 | Xây dựng các chức năng dành cho Khách vãng lai (Trang chủ, Thực đơn, Tìm kiếm/Lọc, Chi tiết bánh) | Trang chủ 7 phân khu + form đăng ký nhận tin `newsletter_subscribers`; Thực đơn lọc đa tiêu chí (từ khóa, danh mục, khoảng giá hiệu lực, sắp xếp, phân trang); Chi tiết món `/menu/{slug}` hiển thị ảnh phụ, tùy chọn kích cỡ, đánh giá đã duyệt và trạng thái mở/đóng cửa quán | HT | `app/Http/Controllers/Client/HomeController.php`, `MenuController.php`, `resources/views/client/home.blade.php`, `client/menu/index.blade.php`, `show.blade.php`, `layouts/client.blade.php`, `partials/navigation.blade.php` |
| NV3-02 | Vẽ toàn bộ sơ đồ Phân tích & Thiết kế hệ thống theo Hướng Đối tượng | Hoàn thiện đủ 9 nhóm sơ đồ chuẩn UML (14 sơ đồ SVG: Activity, Use Case tổng quát & 5 phân rã, Sequence, Class chuẩn hóa, ERD Logic & Vật lý, UI Navigation Map + 7 kịch bản UC + 2 giải thuật giả mã) | HT | `docs/Tong_Hop_So_Do_PTTKHT_CRUMBO.html` |
| NV3-03 | Phối hợp tích hợp giao diện Responsive, QA hồi quy & Triển khai Hosting HTTPS | Chuẩn hóa responsive Mobile/Tablet/Desktop (`0` tràn ngang), sửa 13 lỗi QA hồi quy (**55/55 PHPUnit — 537 assertions PASS**), đóng gói Docker & triển khai HTTPS live trên Railway | HT | `public/css/crumbo.css`, `Dockerfile`, `docker/start.sh`, `tests/Feature/BugFixesRegressionTest.php`, commits `ef1e182`, `43fda0d` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Sử dụng biểu thức SQL `COALESCE(sale_price, price)` trong `MenuController::index()` để bộ lọc khoảng giá và sắp xếp giá luôn phản ánh đúng giá bán thực tế đang khuyến mãi; đồng thời đồng bộ hóa hoàn toàn 9 nhóm sơ đồ UML trong `Tong_Hop_So_Do_PTTKHT_CRUMBO.html` khớp 1-1 với 18 bảng CSDL và luồng Controller thực tế, cũng như cấu hình `TrustProxies` + `URL::forceScheme('https')` + Docker để ứng dụng chạy HTTPS ổn định trên Railway.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `food-ordering/app/Http/Controllers/Client/HomeController.php`, `MenuController.php`
  - `food-ordering/resources/views/client/home.blade.php`, `menu/index.blade.php`, `menu/show.blade.php`, `public/css/crumbo.css`
  - `docs/Tong_Hop_So_Do_PTTKHT_CRUMBO.html`, `docs/Huong_Dan_GitHub_Va_Deploy_HTTPS.md`
  - `food-ordering/Dockerfile`, `docker/start.sh`, `tests/Feature/Module2MenuAndCatalogTest.php`, `BugFixesRegressionTest.php`
  - Minh chứng GitHub: Tài khoản **`@ledinhtuan27052005-sudo`** — commits `ef1e182`, `43fda0d` trên nhánh `main` (đã bật bảo vệ `Protect main`).
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Mở trực tiếp https://crumbo-web-production.up.railway.app trên máy tính và điện thoại để kiểm tra Trang chủ, Thực đơn, Tìm kiếm/Lọc giá, Chi tiết bánh; mở file `docs/Tong_Hop_So_Do_PTTKHT_CRUMBO.html` để xem đủ 9 nhóm sơ đồ; chạy `.\vendor\bin\phpunit` đạt **55/55 tests (537 assertions) PASS**.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Đọc danh mục, món bánh và cấu hình giờ mở cửa từ phần CSDL/Admin của **Đinh Thị Huệ Chi**; chuyển dữ liệu chọn món/kích cỡ/ghi chú sang Giỏ hàng của **Vũ Thị Thu Phương**; hiển thị điểm sao & nhận xét từ phần Đánh giá của **Nguyễn Xuân Hoan**; kiểm duyệt PR và tích hợp toàn dự án.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã xử lý xong lỗi tràn ngang trên màn hình mobile `375px`, lỗi z-index video modal và lỗi tạo thư mục `storage/framework/*` trong Docker.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** **10/10**  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thành trọn vẹn phân hệ Khách vãng lai, toàn bộ 9 nhóm sơ đồ PTTKHT chuẩn hóa, trực tiếp tích hợp mã nguồn, tối ưu Responsive, kiểm thử hồi quy 55/55 tests và triển khai HTTPS live thành công.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** 10/12/2026 &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 4: VŨ THỊ THU PHƯƠNG

**Họ và tên:** Vũ Thị Thu Phương &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** 20230550  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ 13/11/2026 đến 10/12/2026

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| NV4-01 | Chức năng 1: Quản lý Hồ sơ cá nhân & Đổi mật khẩu | Khách cập nhật họ tên, SĐT; đổi mật khẩu bắt buộc xác nhận đúng mật khẩu hiện tại, thông báo qua Flash Session | HT | `app/Http/Controllers/Client/ProfileController.php`, `resources/views/client/profile/edit.blade.php` |
| NV4-02 | Chức năng 2: Quản lý Sổ địa chỉ nhận bánh | Thêm, xóa nhiều địa chỉ giao hàng và đặt 1 địa chỉ mặc định (`is_default = 1`) tự động nạp sang trang đặt bánh | HT | `app/Http/Controllers/Client/AddressController.php`, `app/Models/Address.php`, `resources/views/client/profile/edit.blade.php` |
| NV4-03 | Chức năng 3: Giỏ hàng & Ghi chú chế biến riêng từng món | Thêm/sửa số lượng/cập nhật ghi chú riêng từng món, tách dòng theo tùy chọn kích cỡ, xóa món/xóa giỏ, tự đồng bộ giá & chặn ID phi số (`whereNumber`) | HT | `app/Http/Controllers/Client/CartController.php`, `app/Models/Cart.php`, `CartItem.php`, `resources/views/client/cart/index.blade.php` |
| NV4-04 | Chức năng 4: Đặt hàng an toàn (`DB::transaction`), Áp mã giảm giá & Tính phí giao hàng | Đã xây dựng luồng đặt hàng, tính phí giao hàng và áp mã giảm giá; một số ca biên (tái kiểm tra tồn kho `available` & mã giảm giá nhập tay chưa bấm áp dụng) được nhóm hỗ trợ hoàn thiện bổ sung | MP | `app/Http/Controllers/Client/CheckoutController.php` (`create`, `applyCoupon`, `removeCoupon`, `store`), `resources/views/client/checkout/create.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Cài đặt toàn bộ quy trình đặt hàng trong `CheckoutController::store()` bằng `DB::transaction()` kết hợp **Snapshot Pattern** (chụp cứng tên bánh, đơn giá hiệu lực và tùy chọn kích cỡ sang `order_items`/`order_item_options`) để mọi thay đổi giá sau này không ảnh hưởng hóa đơn lịch sử; đồng thời bắt buộc tái kiểm tra tồn kho (`food_status === 'available'`), giờ mở cửa quán và xác thực mã giảm giá nhập trực tiếp (chặn 1 khách dùng trùng qua bảng `coupon_usages`) ở phía Server.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `food-ordering/app/Http/Controllers/Client/ProfileController.php`, `AddressController.php`, `CartController.php`, `CheckoutController.php`
  - `food-ordering/resources/views/client/profile/edit.blade.php`, `cart/index.blade.php`, `checkout/create.blade.php`
  - `food-ordering/tests/Feature/Module1AuthProfileAddressTest.php`, `Module3CartCouponCheckoutTest.php`
  - Link commit / nhánh GitHub: `[Cập nhật sau khi push/PR của Vũ Thị Thu Phương]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module3CartCouponCheckoutTest.php tests/Feature/Module1AuthProfileAddressTest.php` (100% PASS); đăng nhập `minhanh@gmail.com` để thử sửa hồ sơ, thêm địa chỉ mặc định, thêm bánh kèm ghi chú vào giỏ, áp mã `CRUMBO20` và đặt đơn.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Nhận món bánh/tùy chọn từ trang Thực đơn của **Lê Đình Tuấn**; đọc dữ liệu mã giảm giá & cấu hình phí ship/giờ mở cửa từ phần Admin/CSDL của **Đinh Thị Huệ Chi**; bàn giao đơn vừa tạo sang bước thanh toán trực tuyến, trang thành công và theo dõi đơn hàng của **Nguyễn Xuân Hoan**.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Chưa hoàn thiện đủ một số ca biên ở bước Checkout (xử lý mã giảm giá nhập tay chưa bấm "Áp dụng" và tái kiểm tra món vừa đổi sang hết hàng ngay trước lúc bấm đặt đơn) — đã được nhóm phối hợp rà soát và hoàn thiện khi tích hợp cuối.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** **9/10**  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Đã hoàn thành tốt phần lớn nhóm chức năng 1–4 phía khách hàng đã đăng nhập (hồ sơ, sổ địa chỉ, giỏ bánh, đặt hàng), còn một vài ca biên ở Checkout được nhóm hỗ trợ hoàn thiện nên tự đánh giá mức 9/10.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** 10/12/2026 &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 5: NGUYỄN XUÂN HOAN

**Họ và tên:** Nguyễn Xuân Hoan &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** 20230271  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ 13/11/2026 đến 10/12/2026

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| NV5-01 | Chức năng 5: Thanh toán COD & trực tuyến VNPay / MoMo | Xử lý phương thức COD (`unpaid`), cổng thanh toán trực tuyến VNPay/MoMo, cập nhật bản ghi bảng `payments` và trạng thái `payment_status = 'paid'` | HT | `app/Http/Controllers/Client/CheckoutController.php` (`vnpayGateway`, `vnpayReturn`), `resources/views/client/orders/vnpay.blade.php` |
| NV5-02 | Chức năng 6: Trang Đặt hàng thành công & Gửi Email xác nhận đơn hàng | Hiển thị mã đơn (`order_code`), chi tiết thanh toán; gửi Email HTML xác nhận đơn bọc `try-catch` chống sập giao dịch khi lỗi SMTP | HT | `app/Http/Controllers/Client/CheckoutController.php` (`success`), `app/Mail/OrderPlacedMail.php`, `resources/views/client/orders/success.blade.php` |
| NV5-03 | Chức năng 7: Lịch sử & Theo dõi tiến trình 7 trạng thái đơn hàng | Lọc đơn theo trạng thái, tìm theo mã đơn, hiển thị thanh tiến trình 7 bước & nhật ký `order_status_history`, chặn xem chéo đơn người khác (chống IDOR `403`) | HT | `app/Http/Controllers/Client/OrderController.php` (`index`, `show`), `resources/views/client/orders/index.blade.php`, `show.blade.php` |
| NV5-04 | Chức năng 8: Hủy đơn hàng hợp lệ theo điều kiện | Đã xây dựng chức năng hủy đơn phía khách; phần ràng buộc chỉ hủy khi `pending`, xóa `coupon_usages` và chuyển `refund_pending` được nhóm hỗ trợ hoàn thiện bổ sung | MP | `app/Http/Controllers/Client/OrderController.php` (`cancel`), `app/Models/Order.php` |
| NV5-05 | Chức năng 9: Đánh giá 1–5 sao & nhận xét món bánh | Đã xây dựng form và lưu đánh giá khi đơn `completed`; phần ràng buộc `food_id` thuộc đơn hàng được nhóm rà soát hoàn thiện bổ sung | MP | `app/Http/Controllers/Client/ReviewController.php` (`store`), `app/Models/Review.php`, `resources/views/client/orders/show.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Ràng buộc bảo mật chống IDOR (`$order->user_id === Auth::id()`) trên toàn bộ hành động xem chi tiết, hủy đơn, thanh toán và đánh giá; khi khách hủy đơn `pending`, bọc toàn bộ thao tác đổi trạng thái, hoàn lượt mã giảm giá (`used_count`, xóa `coupon_usages`) và chuyển `payment_status` sang `refund_pending` (nếu đã `paid`) trong `DB::transaction()`. Đồng thời ở `Client\ReviewController::store()` kiểm tra `OrderItem::where('order_id', $order->id)->where('food_id', $foodId)->exists()` nhằm chống giả mạo đánh giá món không thuộc đơn.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `food-ordering/app/Http/Controllers/Client/OrderController.php`, `ReviewController.php`
  - `food-ordering/app/Http/Controllers/Client/CheckoutController.php` (`vnpayGateway`, `vnpayReturn`, `success`), `app/Mail/OrderPlacedMail.php`
  - `food-ordering/resources/views/client/orders/vnpay.blade.php`, `success.blade.php`, `index.blade.php`, `show.blade.php`
  - `food-ordering/tests/Feature/Module4And5OrdersVnpayRefundTest.php`, `Module6ReviewsDashboardSettingsTest.php`
  - Link commit / nhánh GitHub: `[Cập nhật sau khi push/PR của Nguyễn Xuân Hoan]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module4And5OrdersVnpayRefundTest.php tests/Feature/Module6ReviewsDashboardSettingsTest.php` (100% PASS); đăng nhập `baongoc@gmail.com` thử truy cập URL đơn hàng của `minhanh@gmail.com` để xác nhận bị chặn `403`; thử hủy đơn `pending` đã thanh toán để xác nhận chuyển sang `refund_pending` và hoàn lượt mã giảm giá.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Tiếp nhận đơn hàng mới tạo từ bước Checkout của **Vũ Thị Thu Phương**; gửi đơn hủy đã thanh toán (`refund_pending`) sang màn hình đối soát hoàn tiền của **Đinh Thị Huệ Chi**; đồng bộ đánh giá đã duyệt hiển thị lên trang Chi tiết món của **Lê Đình Tuấn**.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Chưa hoàn thiện đủ một số ca biên & ràng buộc an toàn ở bước hủy đơn (hoàn `coupon_usages`, giới hạn chỉ hủy `pending`) và đánh giá (kiểm tra `food_id` thuộc `order_items`) — đã được nhóm rà soát và hoàn thiện ở giai đoạn tích hợp; cổng thanh toán VNPay/MoMo đang ở mức luồng nội bộ.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** **8/10**  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Đã xây dựng các luồng chính của nhóm chức năng 5–9 sau đặt hàng nhưng chưa hoàn thiện đủ các ràng buộc an toàn/ca biên và cần nhóm hỗ trợ hoàn thiện tích hợp nên tự đánh giá mức 8/10.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** 10/12/2026 &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................
