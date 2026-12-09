# PHÂN CÔNG & ĐÁNH GIÁ CÔNG VIỆC NHÓM + 05 BÁO CÁO CÔNG VIỆC CÁ NHÂN
*(Soạn theo đúng Mẫu trang 9 & Mẫu trang 10 — Hướng dẫn trình bày báo cáo Lập trình Web, Khoa CNTT & KTS)*

---

## PHẦN A: PHÂN CÔNG VÀ ĐÁNH GIÁ CÔNG VIỆC CỦA NHÓM *(Chèn vào Mục 3 — trang `i, ii`)*

**Tên đề tài:** Xây dựng hệ thống Hỗ trợ Đặt Bánh và Quản lý Đơn hàng Trực tuyến — CRUMBO Patisserie  
**Nhóm/lớp:** `[Điền tên nhóm / lớp học phần]`  
**Ngày chốt đánh giá:** `[Điền ngày/tháng/năm]`  
**Kho mã nguồn hoặc nơi lưu minh chứng:** https://github.com/ledinhtuan27052005-sudo/crumbo-bakery  
**Địa chỉ website triển khai (HTTPS):** https://crumbo-web-production.up.railway.app

| STT | Họ tên, mã sinh viên | Công việc được giao và sản phẩm chính | Kết quả thực tế; trạng thái | Minh chứng / Mã nhiệm vụ | Tự đánh giá* | Giảng viên đánh giá* |
| :---: | :--- | :--- | :--- | :--- | :---: | :---: |
| 1 | **Duy Đại**<br>MSV: `[Điền MSV]` | **Module 1 (20%):** Xác thực tài khoản (Đăng nhập, Đăng ký + CAPTCHA, Đăng xuất), Hồ sơ cá nhân, Sổ địa chỉ nhận bánh; Phân quyền RBAC 3 vai trò (`customer`/`staff`/`admin`), Middleware khóa tài khoản tức thì & Bảo mật HTTP Headers (`RoleMiddleware`, `EnsureUserIsActive`, `SecurityHeaders`); Trang Quản lý nhân sự Staff & tài khoản (`/admin/users`). | Hoàn thành đầy đủ chức năng, điều hướng đúng theo 3 vai trò, chặn tài khoản bị khóa ngay trong phiên đang chạy.<br>**Trạng thái: HT** | Nhánh `feature/dai-auth-rbac`<br>Tests: `Module1AuthProfileAddressTest`, `StaffRoleRbacTest`, `SecurityHeadersTest` (PASS 100%)<br>Commit: `[Dán mã commit]` | `[VD: 9.0]` | |
| 2 | **Thu Phương**<br>MSV: `[Điền MSV]` | **Module 2 (20%):** Trang chủ (Banner, danh mục, bánh nổi bật, đăng ký nhận tin `newsletter_subscribers`), Thực đơn bánh ngọt & bộ lọc giá/danh mục/tìm kiếm (`/menu`), Chi tiết bánh kèm ảnh/video & chọn tùy chọn kích cỡ (`/menu/{slug}`); Admin CRUD Danh mục, Món bánh, Ảnh & Tùy chọn; Staff/Admin đổi nhanh trạng thái tồn kho (`available`/`out_of_stock`/`inactive`). | Hoàn thành đầy đủ giao diện khách & quản trị danh mục/sản phẩm, đồng bộ kiểm tra tồn kho và bảng `newsletter_subscribers`.<br>**Trạng thái: HT** | Nhánh `feature/phuong-home-menu`<br>Tests: `Module2MenuAndCatalogTest`, `BugFixesRegressionTest` (PASS 100%)<br>Commit: `[Dán mã commit]` | `[VD: 9.0]` | |
| 3 | **Lê Đình Tuấn**<br>MSV: `[Điền MSV]` | **Module 3 (20%):** Giỏ hàng (`Cart`, `CartItem`, ghi chú món & tách dòng theo tùy chọn), Đặt hàng an toàn với `DB::transaction()` & Snapshot giá (`OrderItem`, `OrderItemOption`), tái kiểm tra tồn kho & giờ mở cửa, xác thực mã giảm giá nhập tay & chống dùng trùng (`Coupon`, `CouponUsage`), gửi Email HTML xác nhận bọc `try-catch`, luồng thanh toán COD / VNPay / MoMo và Admin quản lý Coupon. | Hoàn thành đầy đủ luồng Checkout an toàn giao dịch, chống race-condition/lệch giá, chống lạm dụng mã giảm giá.<br>**Trạng thái: HT** | Nhánh `feature/tuan-cart-checkout`<br>Tests: `Module3CartCouponCheckoutTest`, `BugFixesRegressionTest` (PASS 100%)<br>Commit: `[Dán mã commit]` | `[VD: 9.0]` | |
| 4 | **Đinh Chi**<br>MSV: `[Điền MSV]` | **Module 4 (20%):** Theo dõi đơn hàng 7 trạng thái phía khách (`/my-orders`), Khách hủy đơn khi `pending` (tự động hoàn `used_count` + xóa `coupon_usages` + kích hoạt `refund_pending` nếu đã thanh toán); Bảng điều phối bếp **Kanban 4 cột** & danh sách đơn dùng chung cho **Staff & Admin**, chuyển trạng thái tiến không cho đi lùi, cửa hàng hủy đơn có lý do, và trang In hóa đơn động theo `store_settings`. | Hoàn thành đầy đủ quy trình 7 trạng thái, Kanban bếp vận hành mượt cho cả Staff và Admin, lịch sử `order_status_history` đầy đủ.<br>**Trạng thái: HT** | Nhánh `feature/chi-orders-kanban`<br>Tests: `Module4And5OrdersVnpayRefundTest`, `StaffRoleRbacTest` (PASS 100%)<br>Commit: `[Dán mã commit]` | `[VD: 9.0]` | |
| 5 | **Xuân Hoan**<br>MSV: `[Điền MSV]` | **Module 5 & 6 (20%):** Đối soát thanh toán & xác nhận hoàn tiền (`Admin\PaymentController`, độc quyền Admin — chặn Staff `403`), Khách đánh giá 1–5 sao khi đơn `completed` (ràng buộc `food_id` thuộc đơn), Admin kiểm duyệt đánh giá, Cấu hình cửa hàng (`store_settings`), Dashboard thống kê doanh thu & xuất CSV chống Formula Injection; Tích hợp kiểm thử hồi quy toàn hệ thống & Cấu hình triển khai HTTPS (`Dockerfile`, `TrustProxies`). | Hoàn thành đầy đủ đối soát hoàn tiền, đánh giá, cấu hình, báo cáo CSV an toàn và gói triển khai Hosting HTTPS; tổng bộ kiểm thử đạt **50/50 PASS (511 assertions)**.<br>**Trạng thái: HT** | Nhánh `feature/hoan-payment-dashboard`<br>Tests: `Module6ReviewsDashboardSettingsTest`, `BugFixesRegressionTest` (PASS 100%)<br>Commit: `[Dán mã commit]` | `[VD: 9.0]` | |

*\* Ghi điểm hoặc mức đánh giá theo thang do giảng viên công bố. Cột của giảng viên để trống khi nhóm nộp.*  
**Quy ước trạng thái:** HT = hoàn thành; MP = hoàn thành một phần; CHT = chưa hoàn thành.

**Công việc phối hợp hoặc thay đổi phân công đáng chú ý:**  
- Toàn nhóm thống nhất bổ sung vai trò **Nhân viên bếp (`staff`)** ở giai đoạn hoàn thiện để phân tách rõ quyền vận hành bếp (xử lý đơn, Kanban, in hóa đơn, cập nhật tồn kho) với quyền quản trị cấp cao của Chủ tiệm (`admin`); **Duy Đại** phụ trách tầng phân quyền & quản lý nhân sự Staff, **Thu Phương** & **Đinh Chi** phối hợp mở đúng tuyến vận hành cho Staff, **Xuân Hoan** kiểm tra chặn `403` các tuyến nhạy cảm và chạy hồi quy toàn hệ thống.

**Ý kiến khác nhau hoặc nội dung cần giảng viên xem xét, nếu có:** Không có.

**Xác nhận đã đọc và có cơ hội phản hồi nội dung phân công:**
- Thành viên 1 (Duy Đại): ..........................
- Thành viên 2 (Thu Phương): ......................
- Thành viên 3 (Lê Đình Tuấn): ....................
- Thành viên 4 (Đinh Chi): ..........................
- Thành viên 5 (Xuân Hoan): .......................
- Nhóm trưởng: ........................................

*Chữ ký xác nhận việc đã đọc, không thay thế đánh giá độc lập của giảng viên. Nếu có ý kiến khác nhau, ghi nhận và cung cấp minh chứng; không ép thành viên ký xác nhận nội dung không đồng ý.*

---
---

## PHẦN B: 05 BÁO CÁO CÔNG VIỆC CÁ NHÂN *(Chèn vào Phụ lục A — đúng Mẫu trang 10)*

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 1: DUY ĐẠI

**Họ và tên:** Duy Đại &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** `[Điền MSV]`  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ `[dd/mm/yyyy]` đến `[dd/mm/yyyy]`

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| M1-01 | Xây dựng luồng Đăng nhập, Đăng ký kèm CAPTCHA, Đăng xuất & điều hướng theo 3 vai trò (`customer`, `staff`, `admin`) | Hoàn thiện trang đăng nhập/đăng ký, xác thực CAPTCHA lưu Session, băm mật khẩu Bcrypt, điều hướng Staff → Kanban, Admin → Dashboard | HT | `app/Http/Controllers/Auth/AuthController.php`, `resources/views/client/auth/login.blade.php`, `register.blade.php` |
| M1-02 | Xây dựng quản lý Hồ sơ cá nhân, Đổi mật khẩu & Sổ địa chỉ nhận bánh mặc định | Khách cập nhật thông tin, thêm/sửa/xóa nhiều địa chỉ và chọn 1 địa chỉ mặc định | HT | `app/Http/Controllers/Client/ProfileController.php`, `AddressController.php`, `app/Models/Address.php` |
| M1-03 | Thiết kế phân quyền RBAC đa vai trò, khóa tài khoản tức thì và HTTP Security Headers | Tạo `RoleMiddleware` hỗ trợ `role:admin,staff` và `role:admin`; `EnsureUserIsActive` tự đăng xuất tài khoản vừa bị khóa; `SecurityHeaders` chuẩn OWASP | HT | `app/Http/Middleware/RoleMiddleware.php`, `EnsureUserIsActive.php`, `SecurityHeaders.php`, `app/Http/Kernel.php` |
| M1-04 | Xây dựng trang Admin Quản lý tài khoản & nhân sự Staff | Admin tạo mới tài khoản `staff`, chuyển đổi vai trò `customer ↔ staff`, khóa/mở khóa tài khoản (chặn tự khóa chính mình) | HT | `app/Http/Controllers/Admin/UserController.php`, `resources/views/admin/users/index.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Thiết kế middleware `EnsureUserIsActive` chạy trên mọi request nhóm `web` để kiểm tra cột `users.status === 'locked'`; khi Admin khóa một tài khoản đang đăng nhập ở phiên khác, hệ thống lập tức hủy phiên (`Auth::logout()`, `invalidate()`, `regenerateToken()`) thay vì chờ hết hạn session. Đồng thời nâng cấp `RoleMiddleware` nhận tham số biến thiên `...$roles` để phân tách chính xác quyền giữa `staff` và `admin`.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `app/Models/User.php` (`isAdmin()`, `isStaff()`, `isCustomer()`, `canOperateOrders()`, `addresses()`, `orders()`)
  - `app/Models/Address.php`, `app/Http/Controllers/Auth/AuthController.php` (`showLogin`, `login`, `showRegister`, `register`, `logout`)
  - `app/Http/Controllers/Client/ProfileController.php`, `AddressController.php`, `app/Http/Controllers/Admin/UserController.php` (`index`, `store`, `updateRole`, `toggleStatus`)
  - `app/Http/Middleware/RoleMiddleware.php`, `EnsureUserIsActive.php`, `SecurityHeaders.php`
  - Link commit / nhánh GitHub: `[Dán link nhánh feature/dai-auth-rbac hoặc commit hash]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module1AuthProfileAddressTest.php tests/Feature/StaffRoleRbacTest.php tests/Feature/SecurityHeadersTest.php` (100% PASS); hoặc đăng nhập thử 3 tài khoản `admin@crumbo.vn`, `staff@crumbo.vn`, `hoangnam@gmail.com` (bị khóa) để kiểm chứng luồng điều hướng và chặn `403`.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Cung cấp dữ liệu Sổ địa chỉ (`addresses`) sang trang Checkout của **Lê Đình Tuấn**; phối hợp **Đinh Chi** và **Thu Phương** gắn middleware `role:admin,staff` cho Kanban/Đơn hàng/Tồn kho; phối hợp **Xuân Hoan** khóa chặt các route Dashboard/Hoàn tiền chỉ cho `role:admin`.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã hoàn thành toàn bộ; lưu ý chưa tích hợp đăng nhập OAuth bên thứ 3 (Google/Facebook) — ghi nhận làm hướng phát triển sau.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** `[Điền điểm]`  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thành đầy đủ 100% chức năng phân công, bổ sung vai trò `staff` và kiểm thử tự động bảo mật vượt yêu cầu ban đầu.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** `[dd/mm/yyyy]` &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 2: THU PHƯƠNG

**Họ và tên:** Thu Phương &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** `[Điền MSV]`  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ `[dd/mm/yyyy]` đến `[dd/mm/yyyy]`

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| M2-01 | Xây dựng Trang chủ CRUMBO & chức năng đăng ký nhận tin khuyến mãi (`newsletter_subscribers`) | Giao diện Trang chủ đầy đủ danh mục, món nổi bật, mã giảm giá còn hiệu lực, video showcase và form đăng ký nhận tin chống trùng `contact` | HT | `app/Http/Controllers/Client/HomeController.php` (`index`, `subscribeNewsletter`), `resources/views/client/home.blade.php` |
| M2-02 | Xây dựng Thực đơn bánh ngọt, bộ lọc đa tiêu chí & Chi tiết sản phẩm | Lọc theo danh mục, khoảng giá (dùng `COALESCE(sale_price, price)`), từ khóa, sắp xếp; trang chi tiết hiển thị thư viện ảnh phụ, tùy chọn kích cỡ và đánh giá | HT | `app/Http/Controllers/Client/MenuController.php` (`index`, `show`), `resources/views/client/menu/index.blade.php`, `show.blade.php` |
| M2-03 | Xây dựng Admin CRUD Danh mục & Món bánh, Tùy chọn kích cỡ (`FoodOption`) | Quản lý thêm/sửa/xóa danh mục, sản phẩm, ảnh sản phẩm (`FoodImage`) và nhóm tùy chọn (kích cỡ/giá cộng thêm) | HT | `app/Http/Controllers/Admin/CategoryController.php`, `FoodController.php`, `resources/views/admin/categories/index.blade.php`, `admin/foods/*` |
| M2-04 | Hỗ trợ Staff & Admin cập nhật nhanh trạng thái tồn kho món | Route `PATCH /admin/foods/{food}/status` cho phép Staff & Admin chuyển nhanh `available` / `out_of_stock` / `inactive` | HT | `app/Http/Controllers/Admin/FoodController.php` (`index`, `updateStatus`), `resources/views/admin/foods/index.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Áp dụng biểu thức giá hiệu lực `COALESCE(sale_price, price)` khi lọc và sắp xếp giá trên thực đơn để khách tìm đúng mức giá thực tế đang giảm; đồng thời chuẩn hóa cột `food_status` (`available`, `out_of_stock`, `inactive`) kết hợp ràng buộc độ dài chuỗi ở `FoodOption` và `newsletter_subscribers` nhằm đồng bộ trạng thái còn hàng giữa bếp (`staff`) và trang đặt bánh.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `app/Models/Category.php`, `app/Models/Food.php`, `app/Models/FoodImage.php`, `app/Models/FoodOption.php`
  - `app/Http/Controllers/Client/HomeController.php`, `MenuController.php`
  - `app/Http/Controllers/Admin/CategoryController.php`, `Admin/FoodController.php`
  - `resources/views/client/home.blade.php`, `menu/index.blade.php`, `menu/show.blade.php`, `resources/views/admin/categories/*`, `admin/foods/*`
  - Link commit / nhánh GitHub: `[Dán link nhánh feature/phuong-home-menu hoặc commit hash]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module2MenuAndCatalogTest.php` (100% PASS); truy cập `/`, `/menu`, `/menu/{slug}` và `/admin/foods` bằng tài khoản Staff và Admin để kiểm tra quyền CRUD vs quyền đổi tồn kho.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Gửi dữ liệu `food_id`, `selected_options`, `quantity`, `item_note` từ trang Chi tiết bánh sang `CartController` của **Lê Đình Tuấn**; nhận danh sách đánh giá đã duyệt (`visible`) từ **Xuân Hoan** để hiển thị sao trung bình; phối hợp **Duy Đại** phân quyền Staff chỉ đổi trạng thái tồn kho, không tạo/xóa món.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã khắc phục lỗi thiếu bảng `newsletter_subscribers` và lỗi z-index modal video bị thanh điều hướng che khuất trong quá trình kiểm thử E2E.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** `[Điền điểm]`  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thiện trọn vẹn trải nghiệm giao diện mặt tiền (Storefront) và quản trị thực đơn, dữ liệu hiển thị chính xác.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** `[dd/mm/yyyy]` &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 3: LÊ ĐÌNH TUẤN

**Họ và tên:** Lê Đình Tuấn &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** `[Điền MSV]`  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ `[dd/mm/yyyy]` đến `[dd/mm/yyyy]`

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| M3-01 | Xây dựng Giỏ hàng (`Cart`, `CartItem`) hỗ trợ chọn kích cỡ & ghi chú riêng từng món | Thêm món, cập nhật hàng loạt số lượng/ghi chú, tách dòng khi khác tùy chọn, xóa món/xóa giỏ, chặn ID phi số (`whereNumber`) | HT | `app/Http/Controllers/Client/CartController.php`, `app/Models/Cart.php`, `CartItem.php`, `resources/views/client/cart/index.blade.php` |
| M3-02 | Xây dựng luồng Đặt bánh an toàn với `DB::transaction()` & Snapshot giá | Tái kiểm tra giờ mở cửa, trạng thái `food_status === 'available'`, xác thực coupon nhập tay, chụp cứng giá món & tùy chọn vào `order_items` + `order_item_options`, tạo `payments` và gửi Email HTML bọc `try-catch` | HT | `app/Http/Controllers/Client/CheckoutController.php` (`create`, `store`, `applyCoupon`, `vnpayGateway`, `vnpayReturn`, `success`) |
| M3-03 | Xây dựng quản lý Mã giảm giá (`Coupon`) & kiểm soát lượt dùng từng khách (`CouponUsage`) | Admin tạo/bật-tắt/xóa mã giảm giá; kiểm tra hạn dùng, đơn tối thiểu, tổng lượt và giới hạn mỗi tài khoản chỉ dùng 1 lần | HT | `app/Http/Controllers/Admin/CouponController.php`, `app/Models/Coupon.php`, `CouponUsage.php`, `resources/views/admin/coupons/index.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Thiết kế toàn bộ quá trình tạo đơn hàng trong `CheckoutController::store()` nằm gọn trong `DB::transaction()` kết hợp **Snapshot Pattern** (sao chép tên món, giá hiệu lực, tên nhóm tùy chọn và giá cộng thêm sang `order_items` & `order_item_options`) để mọi thay đổi giá sau này của Admin không bao giờ làm sai lệch hóa đơn lịch sử. Ngoài ra, Server tự tính lại toàn bộ `subtotal`, `shipping_fee`, `discount_amount`, `total_amount` và xác thực lại mã giảm giá nhập trực tiếp + tình trạng `available` của từng món trước khi ghi CSDL.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `app/Models/Cart.php`, `CartItem.php`, `Coupon.php`, `CouponUsage.php`, `OrderItemOption.php`
  - `app/Http/Controllers/Client/CartController.php`, `CheckoutController.php`
  - `app/Http/Controllers/Admin/CouponController.php`
  - `resources/views/client/cart/index.blade.php`, `checkout/create.blade.php`, `orders/success.blade.php`, `orders/vnpay.blade.php`, `admin/coupons/index.blade.php`
  - Link commit / nhánh GitHub: `[Dán link nhánh feature/tuan-cart-checkout hoặc commit hash]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module3CartCouponCheckoutTest.php tests/Feature/BugFixesRegressionTest.php` (100% PASS); thử đặt đơn COD và VNPay/MoMo, thử nhập mã giảm giá sai/hết hạn/đã dùng hoặc món vừa đổi sang `out_of_stock` để kiểm chứng hệ thống từ chối an toàn.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Nhận Sổ địa chỉ từ **Duy Đại**, nhận món/tùy chọn từ **Thu Phương**, đọc cấu hình giờ mở cửa & phí giao hàng từ **Xuân Hoan**, và bàn giao đơn mới tạo sang luồng theo dõi 7 trạng thái/Kanban của **Đinh Chi**.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã xử lý triệt để lỗi không tái kiểm tra tồn kho và lỗi bỏ qua mã coupon nhập tay chưa bấm áp dụng trong đợt QA hồi quy.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** `[Điền điểm]`  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Xử lý trọn vẹn nghiệp vụ lõi phức tạp nhất của hệ thống (Transaction + Snapshot + Coupon), vượt qua 100% ca kiểm thử tự động.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** `[dd/mm/yyyy]` &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 4: ĐINH CHI

**Họ và tên:** Đinh Chi &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** `[Điền MSV]`  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ `[dd/mm/yyyy]` đến `[dd/mm/yyyy]`

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| M4-01 | Xây dựng trang Lịch sử & Theo dõi tiến trình 7 bước của Khách hàng (`/my-orders`) | Lọc đơn theo trạng thái, tìm theo mã đơn, hiển thị thanh tiến trình 7 bước, chi tiết món/tùy chọn và nhật ký `order_status_history`; chống xem chéo IDOR | HT | `app/Http/Controllers/Client/OrderController.php` (`index`, `show`), `resources/views/client/orders/index.blade.php`, `show.blade.php` |
| M4-02 | Xây dựng nghiệp vụ Khách hủy đơn có điều kiện & hoàn lượt mã giảm giá | Chỉ cho phép khách hủy khi `pending`, bắt buộc lý do, tự động giảm `coupons.used_count`, xóa `coupon_usages` và chuyển `refund_pending` nếu đã `paid` | HT | `app/Http/Controllers/Client/OrderController.php` (`cancel`), `app/Models/Order.php` (`canCustomerCancel()`) |
| M4-03 | Xây dựng Bảng Kanban 4 cột & điều phối 7 trạng thái cho Staff & Admin | Hiển thị 4 cột Kanban trực quan, chặn đi lùi trạng thái hoặc sửa đơn `completed`/`cancelled`, cửa hàng hủy đơn có lý do + hoàn mã + ghi lịch sử | HT | `app/Http/Controllers/Admin/OrderController.php` (`kanban`, `index`, `show`, `updateStatus`), `resources/views/admin/orders/*` |
| M4-04 | Xây dựng trang In hóa đơn bếp/giao hàng động theo cấu hình tiệm | Trang in khổ nhiệt rõ ràng mã đơn, ghi chú món, tùy chọn, thông tin tiệm đồng bộ từ `store_settings` | HT | `app/Http/Controllers/Admin/OrderController.php` (`invoice`), `resources/views/admin/orders/invoice.blade.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Cài đặt máy trạng thái 7 bước có xếp hạng (`pending → confirmed → preparing → ready_to_ship → shipping → completed` và nhánh `cancelled`) trong `Admin\OrderController::updateStatus()` đảm bảo chỉ tiến lên (`$targetRank > $currentRank`), tuyệt đối không cho lùi trạng thái hay mở lại đơn đã kết thúc. Khi hủy đơn (cả từ phía khách lẫn Staff/Admin), toàn bộ thao tác đổi trạng thái, chuyển `payment_status` sang `refund_pending` (nếu đã `paid`), giảm `used_count` và xóa `coupon_usages` đều bọc trong `DB::transaction()`.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `app/Models/Order.php`, `OrderItem.php`, `OrderStatusHistory.php`
  - `app/Http/Controllers/Client/OrderController.php`, `app/Http/Controllers/Admin/OrderController.php`
  - `resources/views/client/orders/index.blade.php`, `show.blade.php`, `resources/views/admin/orders/kanban.blade.php`, `index.blade.php`, `show.blade.php`, `invoice.blade.php`
  - Link commit / nhánh GitHub: `[Dán link nhánh feature/chi-orders-kanban hoặc commit hash]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit tests/Feature/Module4And5OrdersVnpayRefundTest.php tests/Feature/StaffRoleRbacTest.php` (100% PASS); đăng nhập bằng `staff@crumbo.vn` vào `/admin/orders/kanban` để kéo/chuyển trạng thái và in hóa đơn, đồng thời kiểm chứng khách 2 không thể xem/hủy đơn của khách 1.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Nhận đơn mới từ **Lê Đình Tuấn**; khi đơn hủy đã `paid` tự động đẩy sang trạng thái `refund_pending` cho luồng đối soát hoàn tiền của **Xuân Hoan**; khi đơn đạt `completed` tự động mở khóa khung đánh giá của **Xuân Hoan**; đồng bộ tiêu đề hóa đơn từ `store_settings` của **Xuân Hoan**.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã sửa triệt để lỗi chưa xóa `coupon_usages` khi cửa hàng hủy đơn và đồng bộ địa chỉ/hotline hóa đơn theo `store_settings`.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** `[Điền điểm]`  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thành trọn vẹn quy trình vận hành xuyên suốt 7 trạng thái và bảng Kanban bếp cho cả Staff lẫn Admin.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** `[dd/mm/yyyy]` &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................

---

### BÁO CÁO CÔNG VIỆC CÁ NHÂN — THÀNH VIÊN 5: XUÂN HOAN

**Họ và tên:** Xuân Hoan &nbsp;&nbsp;&nbsp;&nbsp; **Mã sinh viên:** `[Điền MSV]`  
**Lớp/nhóm:** `[Điền lớp/nhóm]` &nbsp;&nbsp;&nbsp;&nbsp; **Tên đề tài:** Website Đặt Bánh & Quản lý Đơn hàng CRUMBO  
**Thời gian báo cáo:** Từ `[dd/mm/yyyy]` đến `[dd/mm/yyyy]`

#### 1. Công việc và kết quả
| Mã nhiệm vụ | Công việc được giao; vai trò của tôi | Sản phẩm/kết quả thực tế | Trạng thái | Minh chứng và vị trí cụ thể |
| :---: | :--- | :--- | :---: | :--- |
| M5-01 | Xây dựng Đối soát thanh toán & Xác nhận hoàn tiền (độc quyền Admin) | Admin xác nhận thu tiền COD (`unpaid → paid` khi đơn chưa hủy) hoặc xác nhận đã hoàn tiền (`refund_pending → refunded`), lưu `refund_note ≤ 255` & ghi `OrderStatusHistory`; chặn Staff `403` | HT | `app/Http/Controllers/Admin/PaymentController.php` (`confirmRefund`), `app/Models/Payment.php` |
| M6-01 | Xây dựng Đánh giá sản phẩm 1–5 sao & Kiểm duyệt đánh giá | Khách chỉ đánh giá khi đơn `completed` và `food_id` thực sự thuộc đơn đó; Admin ẩn/hiện (`visible`/`hidden`) hoặc xóa nhận xét | HT | `app/Http/Controllers/Client/ReviewController.php`, `Admin/ReviewController.php`, `app/Models/Review.php` |
| M6-02 | Xây dựng Cấu hình quán (`store_settings`), Dashboard thống kê & Xuất CSV an toàn | Quản lý giờ mở/đóng cửa, tạm nghỉ nhận đơn, phí giao hàng, địa chỉ/hotline; Dashboard lọc theo ngày, thống kê doanh thu và xuất CSV chống Formula Injection | HT | `app/Http/Controllers/Admin/SettingController.php`, `DashboardController.php`, `app/Models/StoreSetting.php`, `resources/views/admin/dashboard.blade.php`, `settings.blade.php` |
| M6-03 | Tích hợp kiểm thử hồi quy toàn hệ thống & Đóng gói triển khai HTTPS | Xây dựng bộ kiểm thử hồi quy 13 nhóm lỗi QA (`50/50 tests — 511 assertions PASS`), cấu hình `TrustProxies`, ép HTTPS production và `Dockerfile`/`start.sh` | HT | `tests/Feature/BugFixesRegressionTest.php`, `Module6ReviewsDashboardSettingsTest.php`, `Dockerfile`, `docker/start.sh`, `AppServiceProvider.php` |

#### 2. Mô tả phần đóng góp có thể kiểm chứng
- **Một xử lý hoặc quyết định kỹ thuật do tôi thực hiện:** Cài đặt hàm làm sạch ô xuất CSV chống **CSV Formula Injection** (chặn các ký tự đầu dòng `=`, `+`, `-`, `@`, tab/CR bằng tiền tố an toàn) trong `DashboardController`; ràng buộc ở `Client\ReviewController::store()` kiểm tra `OrderItem::where('order_id', $order->id)->where('food_id', $foodId)->exists()` nhằm chống giả mạo đánh giá món không mua; đồng thời cấu hình `TrustProxies` + `URL::forceScheme('https')` + `Dockerfile` để ứng dụng sẵn sàng chạy HTTPS trên môi trường Hosting.
- **Tệp/lớp/hàm hoặc tài liệu liên quan; mã phiên bản hoặc liên kết:**
  - `app/Models/Payment.php`, `Review.php`, `StoreSetting.php`
  - `app/Http/Controllers/Admin/PaymentController.php`, `ReviewController.php`, `SettingController.php`, `DashboardController.php`
  - `app/Http/Controllers/Client/ReviewController.php`, `app/Providers/AppServiceProvider.php`, `Dockerfile`, `docker/start.sh`
  - `tests/Feature/Module6ReviewsDashboardSettingsTest.php`, `BugFixesRegressionTest.php`
  - Link commit / nhánh GitHub: `[Dán link nhánh feature/hoan-payment-dashboard hoặc commit hash]`
- **Cách kiểm tra hoặc chạy thử phần việc của tôi:** Chạy `.\vendor\bin\phpunit` toàn dự án đạt **50/50 tests (511 assertions) PASS**; truy cập `/admin/dashboard` (lọc ngày & xuất CSV), `/admin/settings`, `/admin/reviews` bằng tài khoản Admin và thử truy cập bằng Staff để xác nhận trả `403 Forbidden`.
- **Phần phối hợp với người khác và ranh giới đóng góp của tôi:** Cung cấp cấu hình `store_settings` cho Checkout (**Lê Đình Tuấn**) và In hóa đơn (**Đinh Chi**); tiếp nhận đơn `refund_pending` từ **Đinh Chi** để đối soát hoàn tiền; cung cấp đánh giá `visible` hiển thị tại trang Chi tiết bánh của **Thu Phương**; tổng hợp kiểm thử toàn hệ thống với cả 4 thành viên.
- **Công việc chưa hoàn thành, khó khăn hoặc lỗi còn tồn tại:** Đã xử lý xong toàn bộ lỗi QA và nâng cấp cấu hình triển khai; cần hoàn tất thao tác gắn biến môi trường DB trên Hosting thực tế sau khi đẩy mã nguồn lên GitHub.

#### 3. Tự đánh giá và cam kết
**Tự đánh giá theo thang giảng viên công bố:** `[Điền điểm]`  
**Lý do và đề xuất giảng viên xem xét, nếu có:** Hoàn thành trọn vẹn 2 mô-đun đối soát/quản trị, kiểm thử tự động toàn hệ thống và chuẩn hóa gói triển khai HTTPS.

*Tôi cam kết thông tin trên phản ánh đúng phần việc của mình; các sản phẩm phối hợp và nội dung sử dụng từ nguồn khác đã được nêu rõ.*  
**Ngày:** `[dd/mm/yyyy]` &nbsp;&nbsp;&nbsp;&nbsp; **Sinh viên ký và ghi rõ họ tên:** ........................................
