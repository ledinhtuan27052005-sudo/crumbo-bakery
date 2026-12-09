# HỒ SƠ THIẾT KẾ SƠ ĐỒ HỆ THỐNG CHI TIẾT (UML, DATA MODEL & ARCHITECTURE)
**Đề tài:** Xây dựng Hệ thống Hỗ trợ Đặt món và Quản lý Đơn hàng (Mô hình Một cửa hàng - Single-Store F&B)  
**Công nghệ chuẩn hóa (Theo LAB 01–06 & 7 Chương Slide):** Laravel 13 (`^13.0`) · PHP 8.3+ · Eloquent ORM · Blade Template · MySQL (`utf8mb4_unicode_ci`) · `DB::transaction()` · VNPay/MoMo Sandbox · PHPMailer/Mail  

---

# PHẦN 1. PHÂN TÍCH HƯỚNG ĐỐI TƯỢNG (OBJECT-ORIENTED ANALYSIS — UML)

## 1. SƠ ĐỒ HOẠT ĐỘNG (ACTIVITY DIAGRAM)

Hệ thống gồm **02 Sơ đồ Hoạt động (Activity Diagrams)** có chia làn bơi (*Swimlanes*) rõ ràng giữa **Khách hàng (`Customer`)**, **Hệ thống (`Laravel 13`)** và **Quản trị viên / Nhà bếp (`Admin`)**:

### 1.1. Sơ đồ Hoạt động 1: Quy trình Đặt món, Kiểm tra điều kiện bán & Điều phối đơn hàng 7 bước
![Sơ đồ Hoạt động 1 - Quy trình Đặt món và Điều phối đơn hàng](diagrams/07_activity_diagram.svg)

**Giải thích chi tiết luồng hoạt động 1:**
1. **Bước 1 – Chọn món & Ghi chú riêng (`Customer`):** Khách hàng duyệt thực đơn, chọn món ăn đang ở trạng thái *Còn hàng (`available`)*, chọn tùy chọn *Size/Topping* và nhập **ghi chú chế biến riêng cho từng món** (`item_note`, ví dụ: *"1 phần không hành, 1 phần ít cay"*).
2. **Bước 2 – Gửi biểu mẫu Đặt hàng (`POST /checkout`):** Khách chọn địa chỉ nhận hàng từ sổ địa chỉ, chọn thời gian nhận (*Giao ngay* hoặc *Hẹn giờ giao*), nhập mã giảm giá (`Coupon`), chọn phương thức thanh toán (`COD` hoặc `VNPay/MoMo`) và gửi kèm `@csrf` token.
3. **Bước 3 – Kiểm tra điều kiện hợp lệ tại Server (`Decision Node`):**
   - Kiểm tra cửa hàng có đang trong giờ mở cửa (`open_time` – `close_time`) và không bật công tắc *Tạm nghỉ nhận đơn (`is_temporarily_closed = 0`)* trong bảng `store_settings`.
   - Kiểm tra lại toàn bộ món ăn trong giỏ có còn ở trạng thái `available` hay không và tự động lấy lại đơn giá thực tế từ bảng `foods`.
4. **Bước 4 – Khởi tạo đơn hàng trong `DB::transaction()`:**
   - Sinh mã đơn hàng duy nhất (`order_code`, ví dụ: `ORD-20261113-0001`).
   - Lưu bảng `orders` (`order_status = 'pending'`, `payment_status = 'unpaid'`).
   - Lưu bảng `order_items` (**chụp cứng tên món `food_name`, đơn giá `price` tại thời điểm đặt và ghi chú riêng `note`**).
   - Ghi lịch sử bước 1 vào `order_status_history`, xóa giỏ hàng và gửi Email xác nhận đơn hàng.
5. **Bước 5 & 6 – Tiếp nhận, In hóa đơn & Điều phối trên Bảng Kanban (`Admin`):**
   - Quản trị viên tiếp nhận đơn mới trên **Bảng Kanban 4 cột hoạt động** (*Chờ xác nhận → Đang chuẩn bị → Chờ giao hàng → Đang giao*), in hóa đơn chế biến cho nhà bếp và cập nhật tuần tự từng bước.
6. **Bước 7, 8 & 9 – Hoàn tất giao hàng & Mở khóa Đánh giá món ăn:**
   - Khi đơn hàng giao thành công, Admin chuyển trạng thái sang **`6. Hoàn thành (completed)`** và xác nhận **`Đã thanh toán (paid)`**. Hệ thống lập tức khóa chỉnh sửa đơn hàng và mở khóa quyền chấm điểm `1–5 sao` cho khách hàng.

---

### 1.2. Sơ đồ Hoạt động 2: Quy trình Hủy đơn có điều kiện, Từ chối đơn, Hoàn tiền & Đánh giá món ăn
![Sơ đồ Hoạt động 2 - Hủy đơn, Từ chối đơn, Hoàn tiền và Đánh giá](diagrams/10_activity_admin_cancel_refund.svg)

**Giải thích chi tiết luồng hoạt động 2 (Kiểm soát rẽ nhánh nghiệp vụ):**
- **Nhánh Khách hàng yêu cầu hủy đơn (`POST /my-orders/{order}/cancel`):**
  - Hệ thống kiểm tra điều kiện tiên quyết: `order_status === 'pending'` (*1. Chờ xác nhận*).
  - **Nếu Sai** (quán đã xác nhận hoặc bếp đang nấu): Hệ thống từ chối yêu cầu hủy và hiển thị thông báo lỗi.
  - **Nếu Đúng**: Hệ thống chuyển `order_status = 'cancelled'`, lưu lý do hủy vào `cancel_reason` và ghi lịch sử `order_status_history`.
- **Nhánh Quản trị viên từ chối đơn hàng (`PATCH /admin/orders/{order}/status`):**
  - Quản trị viên bắt buộc phải nhập lý do từ chối (`cancel_reason`, ví dụ: *"Quán vừa hết nguyên liệu món Phở bò đặc biệt"*).
- **Nhánh Tự động kích hoạt Hoàn tiền (`Decision: payment_status == 'paid'?`):**
  - Khi đơn hàng bị hủy hoặc bị từ chối, nếu đơn đó đã thanh toán trực tuyến (`payment_status === 'paid'`), hệ thống tự động chuyển `payment_status` sang **`Chờ hoàn tiền (refund_pending)`**.
  - Sau khi cửa hàng hoàn tiền cho khách, Admin xác nhận cập nhật sang **`Đã hoàn tiền (refunded)`**.

---

## 2. SƠ ĐỒ CA SỬ DỤNG (USE CASE DIAGRAM)

### 2.1. Sơ đồ Ca sử dụng Tổng quát (Overview Use Case Diagram)
![Sơ đồ Ca sử dụng Tổng quát](diagrams/04_use_case_diagram.svg)

### 2.2. Sơ đồ Ca sử dụng Chi tiết (Detailed Use Case Diagram — Quan hệ `<<include>>` & `<<extend>>`)
![Sơ đồ Ca sử dụng Chi tiết](diagrams/11_use_case_detailed.svg)

### 2.3. Bảng Phân loại Tác nhân (Actors) và Danh mục Ca sử dụng (Use Cases)

| Mã UC | Tên Ca sử dụng (Use Case) | Tác nhân chính | Quan hệ `<<include>>` (Bắt buộc) | Quan hệ `<<extend>>` (Mở rộng có điều kiện) |
| :---: | :--- | :--- | :--- | :--- |
| **UC-01** | Xem thực đơn, tìm kiếm & xem chi tiết món (`/menu/{slug}`) | `Guest`, `Customer` | Truy vấn trạng thái bán (`food_status`) & giờ mở cửa | Lọc theo danh mục, khoảng giá; Chia sẻ Facebook |
| **UC-02** | Đăng ký tài khoản & Đăng nhập hệ thống | `Guest` | Kiểm tra mã xác thực **CAPTCHA**, băm mật khẩu | Quên mật khẩu / Đổi mật khẩu cá nhân |
| **UC-03** | Quản lý giỏ hàng & Ghi chú chế biến riêng từng món | `Guest`, `Customer` | Kiểm tra món *Còn hàng (`available`)* & đồng bộ giá | Chọn thêm kích cỡ (Size) & Topping (`food_options`) |
| **UC-04** | Đặt hàng (`Checkout`) bằng `DB::transaction()` | `Customer` | Kiểm tra giờ mở cửa; Tính phí giao hàng; Chụp giá `Snapshot`; Gửi Email xác nhận | Áp dụng mã giảm giá (`Coupon`); Thanh toán trực tuyến VNPay/MoMo |
| **UC-05** | Theo dõi tiến trình đơn hàng 7 bước & Lịch sử đơn | `Customer` | Kiểm tra quyền sở hữu đơn (`user_id === auth()->id()`) | **Hủy đơn hàng** (Chỉ mở khi `order_status === 'pending'`) |
| **UC-06** | Đánh giá & Nhận xét món ăn (`1–5 sao`) | `Customer` | Kiểm tra khách đã mua món và đơn đã `completed` | Xem danh sách đánh giá công khai trên trang món ăn |
| **UC-07** | Quản lý Danh mục & Món ăn (`Route::resource`) | `Admin` | Kiểm tra `RoleMiddleware`; Upload ảnh; Ràng buộc `restrictOnDelete()` | Bật/tắt nhanh 3 trạng thái: *Còn hàng / Hết hàng / Ngừng bán* |
| **UC-08** | Điều phối đơn hàng 7 trạng thái, Kanban & In hóa đơn | `Admin` | Kiểm tra thứ tự chuyển trạng thái; Lưu `order_status_history` | Từ chối đơn (bắt buộc nhập `cancel_reason`); In phiếu bếp/hóa đơn |
| **UC-09** | Cấu hình cửa hàng, Đối soát hoàn tiền & Thống kê báo cáo | `Admin` | Cập nhật `store_settings`; Thống kê doanh thu thực thu | Xác nhận hoàn tiền (`refund_pending -> refunded`); Xuất Excel/CSV |

---

## 3. KỊCH BẢN CA SỬ DỤNG CHI TIẾT (USE CASE SCENARIOS / SPECIFICATIONS)

Dưới đây là đặc tả kịch bản chi tiết cho **06 Ca sử dụng cốt lõi nhất** của hệ thống theo đúng chuẩn báo cáo UML:

### 3.1. Kịch bản `UC-02`: Đăng ký tài khoản tích hợp CAPTCHA & Đăng nhập
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-02: Đăng ký tài khoản khách hàng (tích hợp CAPTCHA) và Đăng nhập** |
| **Tác nhân (Actor)** | Khách vãng lai (`Guest`) |
| **Tiền điều kiện (Preconditions)** | Người dùng chưa đăng nhập vào hệ thống (`guest` middleware). |
| **Hậu điều kiện (Postconditions)** | Tài khoản mới được lưu vào bảng `users` với mật khẩu đã mã hóa `bcrypt` (`Hash::make`), `role = 'customer'`, `status = 'active'`; phiên đăng nhập (`Session`) được khởi tạo an toàn. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Khách vãng lai truy cập trang Đăng ký (`GET /register`).<br>2. Hệ thống hiển thị biểu mẫu gồm: Họ tên, Email, Số điện thoại, Mật khẩu, Xác nhận mật khẩu và hình ảnh **CAPTCHA**.<br>3. Khách nhập đầy đủ thông tin và nhấn nút **"Đăng ký"** (`POST /register` kèm `@csrf`).<br>4. `AuthController` thực thi `$request->validate()` kiểm tra định dạng, kiểm tra Email chưa tồn tại (`Rule::unique('users', 'email')`) và đối chiếu mã CAPTCHA trong `Session`.<br>5. Hệ thống băm mật khẩu bằng `Hash::make()`, tạo bản ghi `User` mới và tự động đăng nhập.<br>6. Hệ thống tái tạo Session ID (`$request->session()->regenerate()`) và chuyển hướng về Trang chủ kèm thông báo Flash thành công. |
| **Luồng ngoại lệ (Exception Flows)** | - **4a. Nhập sai mã CAPTCHA hoặc Email đã tồn tại:** Hệ thống hủy yêu cầu tạo tài khoản, giữ lại dữ liệu cũ bằng `old()`, tạo mã CAPTCHA mới và hiển thị lỗi tiếng Việt ngay dưới ô nhập (`@error`).<br>- **4b. Tài khoản bị khóa (`status === 'locked'`) khi đăng nhập:** Hệ thống từ chối đăng nhập và thông báo *"Tài khoản của bạn đã bị khóa do vi phạm quy định đặt hàng"*. |

---

### 3.2. Kịch bản `UC-03`: Quản lý Giỏ hàng & Ghi chú chế biến riêng từng món
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-03: Thêm món vào giỏ hàng, chọn Size/Topping và nhập ghi chú riêng từng món** |
| **Tác nhân (Actor)** | Khách vãng lai (`Guest`) hoặc Khách hàng đã đăng nhập (`Customer`) |
| **Tiền điều kiện (Preconditions)** | Món ăn đang ở trạng thái **Còn hàng (`food_status = 'available'`)** và cửa hàng đang mở nhận đơn. |
| **Hậu điều kiện (Postconditions)** | Món ăn, số lượng, tùy chọn Size/Topping và ghi chú chế biến riêng (`item_note`) được lưu vào Session và đồng bộ vào bảng `carts`, `cart_items`. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Khách xem trang chi tiết món ăn (`GET /menu/{slug}`).<br>2. Khách chọn kích cỡ (`Size M / Size L`), chọn `Topping` đi kèm, nhập số lượng (`>= 1`) và nhập **ghi chú chế biến riêng cho phần ăn đó** (ví dụ: *"Không hành, ít cay, nhiều nước sốt"*).<br>3. Khách nhấn **"Thêm vào giỏ hàng"** (`POST /cart/add`).<br>4. `CartService` kiểm tra lại trạng thái `food_status === 'available'` từ CSDL, tính đơn giá món + giá cộng thêm của Size/Topping (`extra_price`).<br>5. Hệ thống lưu dòng món ăn vào giỏ hàng (nếu cùng một món nhưng khác ghi chú chế biến hoặc khác Size/Topping thì tách thành 2 dòng riêng biệt trong giỏ để nhà bếp làm đúng từng phần).<br>6. Hệ thống cập nhật tổng số món trên biểu tượng Giỏ hàng và hiển thị thông báo *"Đã thêm món vào giỏ hàng"*. |
| **Luồng ngoại lệ (Exception Flows)** | - **4a. Món ăn vừa chuyển sang *Tạm hết hàng (`out_of_stock`)* hoặc *Ngừng bán (`discontinued`)*:** Hệ thống chặn thêm vào giỏ, tự động cập nhật lại giao diện và thông báo *"Món ăn này vừa tạm hết hàng, vui lòng chọn món khác"*. |

---

### 3.3. Kịch bản `UC-04`: Đặt hàng (`Checkout`) an toàn bằng `DB::transaction()`
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-04: Đặt hàng (`Checkout`), tính phí giao hàng, áp mã giảm giá và tạo đơn bằng Transaction** |
| **Tác nhân (Actor)** | Khách hàng đã đăng nhập (`Customer`) |
| **Tiền điều kiện (Preconditions)** | Khách đã đăng nhập; giỏ hàng có ít nhất 1 món ăn hợp lệ; cửa hàng đang mở cửa nhận đơn. |
| **Hậu điều kiện (Postconditions)** | Bản ghi mới được tạo đồng bộ trong `orders`, `order_items` (lưu cứng giá `price` và `food_name`), `order_item_options`, `order_status_history`, `payments`; giỏ hàng được làm trống; email xác nhận được gửi tới khách; chuyển hướng tới **Trang đặt hàng thành công**. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Khách truy cập trang Đặt hàng (`GET /checkout`).<br>2. Hệ thống tự động điền địa chỉ mặc định từ bảng `addresses`, hiển thị danh sách món kèm ghi chú riêng từng món, phí giao hàng (`shipping_fee` từ `store_settings`) và tổng thanh toán.<br>3. Khách chọn hình thức giao (**Giao ngay** hoặc **Hẹn giờ giao**), nhập ghi chú chung toàn đơn (`order_note`), nhập mã giảm giá (`Coupon` nếu có), chọn phương thức thanh toán (**COD** hoặc **VNPay/MoMo**) và nhấn **"Xác nhận Đặt hàng"** (`POST /checkout`).<br>4. `OrderService` kiểm tra giờ hoạt động của cửa hàng, kiểm tra mọi món trong giỏ đều `available` và tự động tính lại tổng tiền tại Server: `total_amount = subtotal + shipping_fee - discount_amount`.<br>5. Hệ thống mở `DB::beginTransaction()`:<br>   - Sinh mã đơn hàng duy nhất (`order_code`, ví dụ: `ORD-20261113-0001`).<br>   - Tạo bản ghi `orders` (`order_status = 'pending'`, `payment_status = 'unpaid'`).<br>   - Duyệt từng món trong giỏ để lưu vào `order_items` (**lưu cứng `food_name`, `price` tại thời điểm đặt, `quantity`, `note`**).<br>   - Ghi mốc lịch sử đầu tiên vào `order_status_history` và tạo bản ghi giao dịch trong `payments`.<br>   - Ghi nhận lượt dùng mã giảm giá vào `coupon_usages` và xóa giỏ hàng.<br>6. Hệ thống thực thi `DB::commit()`, gửi Email xác nhận đơn hàng (`OrderConfirmationMail`) và chuyển hướng `302` tới **Trang đặt hàng thành công (`/orders/{order}/success`)**. |
| **Luồng rẽ nhánh (Alternative Flows)** | - **6a. Khách chọn Thanh toán trực tuyến (`VNPay / MoMo Sandbox`):** Sau khi `DB::commit()`, `PaymentService` tạo URL thanh toán có chữ ký `HMAC-SHA512` và chuyển hướng khách sang cổng thanh toán. Khi cổng thanh toán trả về callback hợp lệ, hệ thống cập nhật `payment_status = 'paid'` và `paid_at = now()`. |
| **Luồng ngoại lệ (Exception Flows)** | - **4a. Cửa hàng vừa đóng cửa hoặc bật chế độ *Tạm nghỉ nhận đơn*:** Hệ thống chặn tạo đơn và thông báo khung giờ mở cửa.<br>- **4b. Món trong giỏ bị đổi giá hoặc hết hàng trong lúc khách đang ở trang Checkout:** Hệ thống cập nhật lại giá mới nhất từ CSDL và yêu cầu khách xác nhận lại giỏ hàng.<br>- **5a. Xảy ra lỗi CSDL ở bất kỳ bước nào trong mục 5:** Hệ thống tự động gọi `DB::rollBack()`, khôi phục toàn bộ trạng thái ban đầu (không sinh đơn hàng rỗng hoặc lệch tiền). |

---

### 3.4. Kịch bản `UC-05`: Theo dõi tiến trình 7 bước & Khách hủy đơn có điều kiện
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-05: Xem tiến trình đơn hàng 7 trạng thái và Hủy đơn hàng khi còn Chờ xác nhận** |
| **Tác nhân (Actor)** | Khách hàng đã đăng nhập (`Customer`) |
| **Tiền điều kiện (Preconditions)** | Khách đã đăng nhập và là chủ sở hữu hợp pháp của đơn hàng (`$order->user_id === auth()->id()`). |
| **Hậu điều kiện (Postconditions)** | Khách xem được tiến trình trực quan 7 bước; nếu hủy đơn hợp lệ ở bước 1 thì `order_status` chuyển sang `'cancelled'` kèm lưu `cancel_reason`. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Khách truy cập trang Chi tiết đơn hàng của tôi (`GET /my-orders/{order}`).<br>2. Hệ thống kiểm tra quyền sở hữu đơn hàng, truy vấn đơn hàng kèm `items.options`, `statusHistories`, `payment` và hiển thị thanh tiến trình 7 bước cùng hai nhãn tách biệt: **Trạng thái đơn hàng** và **Trạng thái thanh toán**.<br>3. Nếu đơn hàng đang ở trạng thái `1. Chờ xác nhận (pending)`, hệ thống hiển thị nút **"Hủy đơn hàng"**.<br>4. Khách nhấn **"Hủy đơn hàng"**, nhập lý do hủy (ví dụ: *"Đặt nhầm địa chỉ nhận hàng"*) và xác nhận (`POST /my-orders/{order}/cancel`).<br>5. `OrderService` kiểm tra lại trong `DB::transaction()` rằng `order_status === 'pending'`.<br>6. Hệ thống cập nhật `order_status = 'cancelled'`, lưu `cancel_reason`, ghi nhận vào `order_status_history`; nếu đơn đã thanh toán Online (`paid`) thì tự động chuyển `payment_status = 'refund_pending'`. |
| **Luồng ngoại lệ (Exception Flows)** | - **2a. Khách cố tình sửa ID trên URL để xem đơn của người khác:** Hệ thống trả về mã lỗi `403 Forbidden`.<br>- **5a. Quán vừa bấm xác nhận đơn (`confirmed`) trước khi khách bấm hủy 1 giây:** Hệ thống kiểm tra thấy `order_status !== 'pending'` nên chặn lệnh hủy và thông báo *"Cửa hàng đã xác nhận và đang chuẩn bị món, bạn không thể hủy đơn lúc này"*. |

---

### 3.5. Kịch bản `UC-08`: Quản trị viên Điều phối đơn hàng 7 bước trên Bảng Kanban, Từ chối đơn & In hóa đơn
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-08: Điều phối đơn hàng theo 7 trạng thái, xử lý Bảng Kanban 4 cột, Từ chối đơn & In hóa đơn** |
| **Tác nhân (Actor)** | Quản trị viên (`Admin`) |
| **Tiền điều kiện (Preconditions)** | Người dùng đã đăng nhập với tài khoản `role === 'admin'` (vượt qua `RoleMiddleware`). |
| **Hậu điều kiện (Postconditions)** | Trạng thái đơn hàng được chuyển tiếp tuần tự hợp lệ; lịch sử chuyển trạng thái được lưu vào `order_status_history`; hóa đơn được kết xuất chuẩn in ấn. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Admin mở **Bảng điều phối Kanban (`GET /admin/orders/kanban`)** hoặc Danh sách đơn hàng (`GET /admin/orders`).<br>2. Hệ thống hiển thị các đơn hàng đang hoạt động phân thành 4 cột trực quan: *Chờ xác nhận (`pending`) → Đang chuẩn bị (`confirmed`/`preparing`) → Chờ giao hàng (`ready_to_ship`) → Đang giao (`shipping`)*.<br>3. Admin kiểm tra món ăn và ghi chú chế biến riêng từng món, nhấn nút **"Xác nhận đơn"** để chuyển đơn từ `pending` sang `confirmed`, sau đó bấm **"In hóa đơn"** (`GET /admin/orders/{order}/invoice`) để in phiếu cho nhà bếp và shipper.<br>4. Khi bếp nấu xong và shipper giao hàng thành công, Admin chuyển tuần tự trạng thái qua `preparing -> ready_to_ship -> shipping -> completed`.<br>5. Ở bước `completed`, hệ thống tự động cập nhật `payment_status = 'paid'` (nếu là đơn COD), ghi lịch sử vào `order_status_history` và khóa chỉnh sửa đơn hàng. |
| **Luồng rẽ nhánh (Alternative Flows)** | - **3a. Admin Từ chối đơn hàng (`cancelled`):** Khi quán hết nguyên liệu hoặc sự cố, Admin bấm **"Từ chối đơn"**, hệ thống bắt buộc nhập lý do (`cancel_reason`). Nếu đơn đã thanh toán trực tuyến (`paid`), hệ thống tự động chuyển `payment_status` sang **`Chờ hoàn tiền (`refund_pending`)`**. |
| **Luồng ngoại lệ (Exception Flows)** | - **4a. Admin cố tình cập nhật nhảy cóc hoặc lùi trạng thái (ví dụ từ `pending` nhảy thẳng sang `completed`, hoặc sửa đơn đã `completed`):** `OrderService` kiểm tra ma trận chuyển trạng thái hợp lệ, chặn thao tác và báo lỗi vi phạm quy trình. |

---

### 3.6. Kịch bản `UC-06`: Khách hàng Đánh giá & Nhận xét món ăn sau khi hoàn tất đơn
| Mục đặc tả | Nội dung chi tiết |
| :--- | :--- |
| **Mã & Tên Use Case** | **UC-06: Chấm điểm sao (`1–5 sao`) và viết nhận xét cho món ăn đã mua** |
| **Tác nhân (Actor)** | Khách hàng đã đăng nhập (`Customer`) |
| **Tiền điều kiện (Preconditions)** | Đơn hàng chứa món ăn đó phải thuộc về khách hàng hiện tại và đã đạt trạng thái **`6. Hoàn thành (`order_status === 'completed'`)`**. |
| **Hậu điều kiện (Postconditions)** | Đánh giá mới được lưu vào bảng `reviews` (`rating`, `comment`, `status = 'visible'`) và điểm sao trung bình trên trang chi tiết món ăn được cập nhật. |
| **Luồng sự kiện chính (Main Success Scenario)** | 1. Khách mở chi tiết đơn hàng đã hoàn thành (`GET /my-orders/{order}`).<br>2. Hệ thống hiển thị nút **"Đánh giá món ăn"** bên cạnh từng món trong đơn hàng.<br>3. Khách chọn mức điểm từ `1` đến `5 sao`, nhập nội dung nhận xét (`comment`) và nhấn **"Gửi đánh giá"** (`POST /my-orders/{order}/reviews`).<br>4. `ReviewController` kiểm tra: (a) đơn hàng thuộc về `auth()->id()`, (b) `order_status === 'completed'`, (c) món ăn `food_id` có nằm trong `order_items` của đơn đó, và (d) khách chưa đánh giá món đó trong đơn này.<br>5. Hệ thống lưu bản ghi vào bảng `reviews` và hiển thị thông báo cảm ơn. |
| **Luồng ngoại lệ (Exception Flows)** | - **4a. Đơn hàng chưa hoàn thành hoặc khách chưa từng mua món ăn đó:** Hệ thống từ chối lưu đánh giá (`403 Forbidden`). |

---

## 4. SƠ ĐỒ TUẦN TỰ (SEQUENCE DIAGRAM)

### 4.1. Sơ đồ Tuần tự 1: Luồng Đặt hàng an toàn với `DB::transaction()` & Gửi Email xác nhận
![Sơ đồ Tuần tự 1 - Luồng Đặt hàng với Transaction và PHPMailer](diagrams/05_sequence_diagram.svg)

**Giải thích thông điệp tuần tự (Messages 1 → 8):**
- **Thông điệp 1 & 2:** `Customer` gửi `POST /checkout` kèm CSRF Token tới `CheckoutController`. Controller kiểm tra dữ liệu đầu vào (`validate()`) và gọi `OrderService` kiểm tra giờ mở cửa cửa hàng + trạng thái món ăn `available`.
- **Thông điệp 3, 4 & 5:** `OrderService` mở giao dịch `PDO::beginTransaction()` (`DB::transaction()`), thực thi chuỗi lệnh `INSERT` vào `orders`, `order_items` (lưu cứng giá `price` và tên món `food_name`), `order_status_history`, `payments`, xóa giỏ hàng và gọi `PDO::commit()`. Nếu bất kỳ lệnh SQL nào lỗi, hệ thống gọi `PDO::rollBack()` ngay lập tức.
- **Thông điệp 6, 7 & 8:** Sau khi commit thành công, hệ thống trả về mã đơn hàng `order_code`, kích hoạt `PHPMailer / Laravel Mail` gửi email xác nhận HTML và chuyển hướng `Redirect 302` tới trang Đặt hàng thành công (`/orders/{order}/success`).

---

### 4.2. Sơ đồ Tuần tự 2: Luồng Admin Điều phối 7 Trạng thái, Từ chối đơn & Xử lý Hoàn tiền
![Sơ đồ Tuần tự 2 - Luồng Admin Điều phối 7 Trạng thái và Hoàn tiền](diagrams/12_sequence_admin_order.svg)

**Giải thích thông điệp tuần tự (Messages 1 → 8):**
- **Thông điệp 1, 2 & 3:** `Admin` thao tác chuyển trạng thái trên Bảng Kanban hoặc trang Chi tiết đơn (`PATCH /admin/orders/{id}/status`). `AdminOrderController` gọi `OrderService::transitionStatus($order, $newStatus, $reason)` để kiểm tra xem bước chuyển có tuân thủ đúng máy trạng thái 7 bước hay không.
- **Khung rẽ nhánh `alt [Chuyển trạng thái bình thường]` (4a, 5a):** Cập nhật cột `order_status` trong bảng `orders` và ghi thêm 1 dòng lịch sử vào `order_status_history` (lưu `old_status`, `new_status`, `changed_by`).
- **Khung rẽ nhánh `alt [Admin Từ chối đơn: $newStatus == 'cancelled']` (4b, 5b, 6b):** Bắt buộc lưu lý do từ chối vào `cancel_reason`, sau đó gọi `PaymentService::markRefundPendingIfPaid($order)` để kiểm tra nếu `payment_status === 'paid'` thì tự động chuyển sang **`refund_pending` (*Chờ hoàn tiền*)**.

---

## 5. SƠ ĐỒ LỚP HOÀN THIỆN (REFINED CLASS DIAGRAM)

### 5.1. Sơ đồ Lớp Hoàn thiện (Controllers, Services & Eloquent Models)
![Sơ đồ Lớp Hoàn thiện Refined Class Diagram](diagrams/08_class_diagram.svg)

### 5.2. Bảng Đặc tả Chi tiết các Lớp (Classes) trong Hệ thống

| Nhóm Lớp | Tên Lớp (Class) | Thuộc tính chính (`#[Fillable]` / Properties) | Phương thức chính (Methods & Eloquent Relationships) |
| :--- | :--- | :--- | :--- |
| **Tầng Models (15 lớp)** | `User` | `+id`, `+full_name`, `+email`, `-password`, `+phone`, `+role`, `+status` | `+addresses(): HasMany`, `+orders(): HasMany`, `+reviews(): HasMany`, `+isAdmin(): bool` |
| | `Address` | `+id`, `+user_id`, `+recipient_name`, `+phone`, `+address_line`, `+is_default` | `+user(): BelongsTo` |
| | `Category` | `+id`, `+name`, `+slug`, `+description`, `+sort_order`, `+status` | `+foods(): HasMany` *(Ràng buộc `restrictOnDelete()`)* |
| | `Food` | `+id`, `+category_id`, `+name`, `+slug`, `+price`, `+sale_price`, `+food_status`, `+is_featured` | `+category(): BelongsTo`, `+images(): HasMany`, `+options(): HasMany`, `+reviews(): HasMany`, `+effectivePrice(): float` |
| | `FoodOption` | `+id`, `+food_id`, `+option_group`, `+option_name`, `+extra_price`, `+is_available` | `+food(): BelongsTo` |
| | `Cart` & `CartItem` | `+id`, `+user_id`, `+session_id`, `+food_id`, `+quantity`, `+selected_options`, `+item_note` | `+user(): BelongsTo`, `+items(): HasMany`, `+food(): BelongsTo` |
| | `Order` | `+id`, `+order_code`, `+user_id`, `+coupon_id`, `+subtotal`, `+shipping_fee`, `+discount_amount`, `+total_amount`, `+order_status`, `+payment_status`, `+cancel_reason` | `+user(): BelongsTo`, `+items(): HasMany`, `+statusHistories(): HasMany`, `+payment(): HasOne`, `+coupon(): BelongsTo`, `+canCustomerCancel(): bool` |
| | `OrderItem` | `+id`, `+order_id`, `+food_id`, `+food_name`, `+price`, `+quantity`, `+note`, `+line_total` | `+order(): BelongsTo`, `+food(): BelongsTo`, `+options(): HasMany` |
| | `OrderStatusHistory` | `+id`, `+order_id`, `+old_status`, `+new_status`, `+note`, `+changed_by`, `+created_at` | `+order(): BelongsTo`, `+changer(): BelongsTo` |
| | `Payment` | `+id`, `+order_id`, `+payment_method`, `+amount`, `+transaction_code`, `+status`, `+paid_at`, `+confirmed_at` | `+order(): BelongsTo` |
| | `Coupon` & `CouponUsage` | `+id`, `+code`, `+discount_type`, `+discount_value`, `+min_order_amount`, `+usage_limit`, `+used_count` | `+usages(): HasMany`, `+isValidFor(float $subtotal): bool`, `+calculateDiscount(float $subtotal): float` |
| | `Review` | `+id`, `+user_id`, `+food_id`, `+order_id`, `+rating`, `+comment`, `+status` | `+user(): BelongsTo`, `+food(): BelongsTo`, `+order(): BelongsTo` |
| | `StoreSetting` | `+id`, `+setting_key`, `+setting_value`, `+description` | `+isStoreOpenNow(): bool`, `+getDefaultShippingFee(): float` |
| **Tầng Services (3 lớp)** | `CartService` | `-session`, `-cartModel` | `+addItem()`, `+updateQuantity()`, `+syncPricesFromDatabase()`, `+calculateTotals()` |
| | `OrderService` | `-cartService`, `-paymentService` | `+placeOrder(User $user, array $data): Order`, `+transitionStatus(Order $order, string $nextStatus, ?string $reason): void`, `+customerCancelOrder(Order $order, string $reason): void` |
| | `PaymentService` | `-vnpayConfig` | `+createPaymentRecord()`, `+buildVnpayUrl(Order $order): string`, `+verifyCallback(array $input): bool`, `+markRefundPendingIfPaid(Order $order): void` |

---

# PHẦN 2. THIẾT KẾ CHUNG (GENERAL SYSTEM & DATABASE DESIGN)

## 6. SƠ ĐỒ ĐIỀU HƯỚNG GIAO DIỆN (INTERFACE NAVIGATION MAP)

### 6.1. Sơ đồ Điều hướng Tổng thể 18 Màn hình Giao diện (`Client` & `Admin`)
![Sơ đồ Điều hướng Giao diện Interface Navigation Map](diagrams/06_ui_navigation.svg)

### 6.2. Bảng Ánh xạ Điều hướng Giao diện, Route & Phân quyền Truy cập

| STT | Tên Màn hình Giao diện | File Blade View (`resources/views/`) | Route & Phương thức HTTP | Quyền truy cập | Điều hướng chuyển tiếp tới |
| :---: | :--- | :--- | :--- | :---: | :--- |
| **01** | Trang chủ | `client/home.blade.php` | `GET /` (`home`) | `Public` | Trang thực đơn (`/menu`), Chi tiết món (`/menu/{slug}`), Đăng nhập |
| **02** | Trang thực đơn & Bộ lọc | `client/menu/index.blade.php` | `GET /menu` (`menu.index`) | `Public` | Chi tiết món (`/menu/{slug}`), Thêm nhanh vào Giỏ hàng |
| **03** | Trang chi tiết món ăn | `client/menu/show.blade.php` | `GET /menu/{slug}` (`menu.show`) | `Public` | Thêm vào giỏ (`POST /cart/add`), Xem đánh giá, Share Facebook |
| **04** | Trang đăng nhập | `client/auth/login.blade.php` | `GET / POST /login` | `Guest` | Trang chủ (`/`) hoặc `/admin/dashboard` (nếu là Admin) |
| **05** | Trang đăng ký (`CAPTCHA`) | `client/auth/register.blade.php` | `GET / POST /register` | `Guest` | Tự động đăng nhập & chuyển về Trang chủ (`/`) |
| **06** | Trang giỏ hàng | `client/cart/index.blade.php` | `GET /cart` (`cart.index`) | `Public` | Cập nhật số lượng/ghi chú món, chuyển tới Trang đặt hàng (`/checkout`) |
| **07** | Trang đặt hàng (`Checkout`) | `client/checkout/create.blade.php` | `GET / POST /checkout` | `Customer` | Trang đặt hàng thành công (`/orders/{order}/success`) hoặc Cổng VNPay |
| **08** | Trang đặt hàng thành công | `client/orders/success.blade.php` | `GET /orders/{order}/success` | `Customer` | Trang theo dõi tiến trình đơn hàng (`/my-orders/{order}`) |
| **09** | Trang lịch sử đơn hàng | `client/orders/index.blade.php` | `GET /my-orders` | `Customer` | Trang chi tiết & theo dõi tiến trình đơn (`/my-orders/{order}`) |
| **10** | Trang tiến trình 7 bước & Đánh giá | `client/orders/show.blade.php` | `GET /my-orders/{order}` | `Customer` | Hủy đơn (`POST .../cancel` khi `pending`), Đánh giá sao (`POST .../reviews` khi `completed`) |
| **11** | Trang hồ sơ & Sổ địa chỉ | `client/profile/edit.blade.php` | `GET / PUT /profile`, `/addresses` | `Customer` | Thêm/Sửa/Xóa địa chỉ nhận hàng mặc định |
| **12** | Trang Dashboard Admin | `admin/dashboard.blade.php` | `GET /admin/dashboard` | `Admin` | Xuất báo cáo Excel/CSV, chuyển nhanh tới Đơn mới chờ xác nhận |
| **13** | Trang cấu hình cửa hàng | `admin/settings.blade.php` | `GET / PUT /admin/settings` | `Admin` | Cập nhật giờ mở cửa/đóng cửa, tạm nghỉ nhận đơn, phí giao hàng |
| **14** | Quản lý Danh mục món | `admin/categories/index & form` | `Route::resource('admin/categories')` | `Admin` | Thêm/Sửa danh mục dùng chung `form.blade.php`, ẩn danh mục |
| **15** | Quản lý Món ăn & 3 trạng thái | `admin/foods/index & form` | `Route::resource('admin/foods')` | `Admin` | Thêm/Sửa món + Upload ảnh + Size/Topping, đổi nhanh *Còn/Hết/Ngừng bán* |
| **16** | Danh sách & Chi tiết đơn Admin | `admin/orders/index & show` | `GET /admin/orders/{order}` | `Admin` | Cập nhật 7 trạng thái, nhập lý do từ chối đơn, xác nhận thu tiền/hoàn tiền |
| **17** | Bảng điều phối Kanban 4 cột | `admin/orders/kanban.blade.php` | `GET /admin/orders/kanban` | `Admin` | Chuyển nhanh trạng thái đơn giữa 4 cột hoạt động, mở trang In hóa đơn |
| **18** | Xem & In hóa đơn + QL Khác | `admin/orders/invoice.blade.php` | `GET /admin/orders/{order}/invoice` | `Admin` | In phiếu chế biến nhà bếp & phiếu giao hàng; QL Khách hàng, Coupon, Đánh giá |

---

## 7. MÔ HÌNH DỮ LIỆU LOGIC (LOGICAL DATA MODEL — LDM)

### 7.1. Sơ đồ Mô hình Dữ liệu Logic chuẩn hóa 3NF (Logical Data Model)
![Mô hình Dữ liệu Logic Logical Data Model](diagrams/13_logical_data_model.svg)

### 7.2. Nguyên tắc Thiết kế Logic & Chuẩn hóa Dữ liệu (3NF + Snapshot Pattern)
1. **Đạt chuẩn 3NF (Third Normal Form):**
   - Mọi thuộc tính không khóa trong 15 thực thể đều phụ thuộc hoàn toàn vào khóa chính (`PK`) của thực thể đó, không có phụ thuộc bắc cầu.
   - Tách riêng **Sổ địa chỉ (`Address`)** khỏi **Người dùng (`User`)** theo quan hệ `1:N` để một khách hàng lưu được nhiều địa chỉ nhận hàng.
   - Tách riêng **Lịch sử trạng thái đơn hàng (`OrderStatusHistory`)** theo quan hệ `1:N` với `Order` để truy vết đầy đủ thời gian chuyển qua từng bước trong 7 trạng thái.
   - Tách riêng **Giao dịch thanh toán (`Payment`)** theo quan hệ `1:1` với `Order` để lưu mã giao dịch cổng thanh toán (`transaction_code`), mốc thời gian trả tiền (`paid_at`) và thời gian xác nhận hoàn tiền (`confirmed_at`).
2. **Thiết kế Lưu trữ Bất biến Lịch sử Giá (`Historical Price Snapshot Pattern` trên `OrderItem`):**
   - Trong thực tế kinh doanh F&B, giá món ăn (`foods.price`) và tên món (`foods.name`) có thể thay đổi theo thời gian.
   - Do đó, thực thể `OrderItem` **bắt buộc lưu cố định `food_name`, `price` (đơn giá tại thời điểm đặt) và `note` (ghi chú chế biến riêng từng món)** để đảm bảo tổng tiền của các hóa đơn lịch sử không bao giờ bị sai lệch khi Admin cập nhật giá món ăn mới.

---

## 8. MÔ HÌNH DỮ LIỆU VẬT LÝ (PHYSICAL DATA MODEL — PDM)

### 8.1. Sơ đồ Quan hệ Thực thể Vật lý MySQL (Physical ERD — 15 Bảng InnoDB)
![Mô hình Dữ liệu Vật lý Physical ERD 15 Bảng](diagrams/03_erd_database.svg)

### 8.2. Đặc tả Vật lý Chi tiết 15 Bảng Cơ sở Dữ liệu MySQL (`utf8mb4_unicode_ci`)

#### Bảng 1: `users` (Tài khoản Khách hàng & Quản trị viên)
| Tên cột vật lý | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính tự tăng |
| `full_name` | `VARCHAR(120)` | `NOT NULL` | Họ và tên người dùng |
| `email` | `VARCHAR(150)` | `NOT NULL, UNIQUE` | Email đăng nhập duy nhất |
| `phone` | `VARCHAR(20)` | `NOT NULL, INDEX` | Số điện thoại liên hệ |
| `password` | `VARCHAR(255)` | `NOT NULL` | Mật khẩu băm `bcrypt` (`Hash::make`) |
| `role` | `ENUM('customer','admin')` | `NOT NULL, DEFAULT 'customer'` | Phân quyền hệ thống |
| `status` | `ENUM('active','locked')` | `NOT NULL, DEFAULT 'active'` | Trạng thái hoạt động của tài khoản |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Thời gian tạo và cập nhật |

#### Bảng 2: `addresses` (Sổ địa chỉ nhận hàng của khách)
| Tên cột vật lý | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính |
| `user_id` | `BIGINT UNSIGNED` | `FK -> users(id) ON DELETE CASCADE` | Chủ sở hữu địa chỉ |
| `recipient_name` | `VARCHAR(120)` | `NOT NULL` | Tên người nhận hàng |
| `phone` | `VARCHAR(20)` | `NOT NULL` | Số điện thoại nhận hàng |
| `address_line` | `VARCHAR(255)` | `NOT NULL` | Số nhà, tên đường, phường/xã, quận/huyện |
| `is_default` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Địa chỉ mặc định (`1`: Mặc định) |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Thời gian tạo và cập nhật |

#### Bảng 3: `categories` (Danh mục món ăn)
| Tên cột vật lý | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính |
| `name` | `VARCHAR(120)` | `NOT NULL` | Tên danh mục (Món chính, Đồ uống, Combo...) |
| `slug` | `VARCHAR(140)` | `NOT NULL, UNIQUE` | Đường dẫn thân thiện (`mon-chinh`, `do-uong`) |
| `description` | `TEXT` | `NULLABLE` | Mô tả danh mục |
| `sort_order` | `INT` | `NOT NULL, DEFAULT 0` | Thứ tự ưu tiên hiển thị |
| `status` | `ENUM('active','hidden')` | `NOT NULL, DEFAULT 'active'` | Trạng thái hiển thị |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Thời gian tạo và cập nhật |

#### Bảng 4: `foods` (Món ăn & 3 Tình trạng bán)
| Tên cột vật lý | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính |
| `category_id` | `BIGINT UNSIGNED` | `FK -> categories(id) ON DELETE RESTRICT` | Khóa ngoại chuẩn LAB 06 (Chặn xóa danh mục đang có món) |
| `name` | `VARCHAR(150)` | `NOT NULL, INDEX` | Tên món ăn |
| `slug` | `VARCHAR(170)` | `NOT NULL, UNIQUE` | Đường dẫn tĩnh chuẩn LAB 02 (`/menu/{slug}`) |
| `description` | `TEXT` | `NULLABLE` | Mô tả thành phần món ăn |
| `image` | `VARCHAR(255)` | `NULLABLE` | Đường dẫn ảnh đại diện chính |
| `price` | `DECIMAL(12,2)` | `NOT NULL` | Giá bán gốc (VNĐ) |
| `sale_price` | `DECIMAL(12,2)` | `NULLABLE` | Giá khuyến mãi (nếu có) |
| `food_status` | `ENUM('available','out_of_stock','discontinued')` | `NOT NULL, DEFAULT 'available'` | **3 trạng thái bán:** Còn hàng / Hết hàng / Ngừng bán |
| `is_featured` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Món ăn nổi bật trên Trang chủ |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Thời gian tạo và cập nhật |

#### Bảng 5 & 6: `food_images` (Ảnh phụ món ăn) & `food_options` (Tùy chọn Size / Topping)
| Bảng | Các cột vật lý & Kiểu dữ liệu chính | Ràng buộc khóa ngoại |
| :--- | :--- | :--- |
| `food_images` | `id` (`BIGINT PK`), `food_id` (`BIGINT UNSIGNED`), `image_path` (`VARCHAR(255)`), `sort_order` (`INT DEFAULT 0`), `timestamps` | `FK (food_id) -> foods(id) ON DELETE CASCADE` |
| `food_options` | `id` (`BIGINT PK`), `food_id` (`BIGINT UNSIGNED`), `option_group` (`VARCHAR(60)` — *Size / Topping*), `option_name` (`VARCHAR(100)`), `extra_price` (`DECIMAL(12,2) DEFAULT 0`), `is_available` (`TINYINT(1) DEFAULT 1`), `timestamps` | `FK (food_id) -> foods(id) ON DELETE CASCADE` |

#### Bảng 7 & 8: `carts` & `cart_items` (Giỏ hàng & Ghi chú riêng từng món)
| Bảng | Các cột vật lý & Kiểu dữ liệu chính | Ràng buộc khóa ngoại |
| :--- | :--- | :--- |
| `carts` | `id` (`BIGINT PK`), `user_id` (`BIGINT UNSIGNED NULLABLE`), `session_id` (`VARCHAR(100) INDEX`), `timestamps` | `FK (user_id) -> users(id) ON DELETE CASCADE` |
| `cart_items` | `id` (`BIGINT PK`), `cart_id` (`BIGINT UNSIGNED`), `food_id` (`BIGINT UNSIGNED`), `quantity` (`INT UNSIGNED DEFAULT 1`), `selected_options` (`JSON NULLABLE`), **`item_note` (`VARCHAR(255) NULLABLE`)**, `timestamps` | `FK (cart_id) -> carts(id) ON DELETE CASCADE`<br>`FK (food_id) -> foods(id) ON DELETE CASCADE` |

#### Bảng 9: `orders` (Đơn hàng — Tách biệt 7 Trạng thái Đơn & 4 Trạng thái Thanh toán)
| Tên cột vật lý | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính |
| `order_code` | `VARCHAR(30)` | `NOT NULL, UNIQUE` | Mã đơn hàng riêng (`ORD-20261113-0001`) |
| `user_id` | `BIGINT UNSIGNED` | `FK -> users(id) ON DELETE RESTRICT` | Khách hàng đặt đơn |
| `coupon_id` | `BIGINT UNSIGNED` | `NULLABLE, FK -> coupons(id) ON DELETE SET NULL` | Mã giảm giá đã áp dụng |
| `recipient_name` | `VARCHAR(120)` | `NOT NULL` | Tên người nhận tại thời điểm đặt |
| `phone` | `VARCHAR(20)` | `NOT NULL, INDEX` | SĐT người nhận |
| `delivery_address` | `VARCHAR(255)` | `NOT NULL` | Địa chỉ giao hàng cụ thể |
| `delivery_type` | `ENUM('immediate','scheduled')` | `NOT NULL, DEFAULT 'immediate'` | Giao ngay hoặc Hẹn giờ giao |
| `delivery_time` | `DATETIME` | `NULLABLE` | Thời gian hẹn giao cụ thể |
| `order_note` | `TEXT` | `NULLABLE` | Ghi chú chung cho toàn bộ đơn hàng |
| `subtotal` | `DECIMAL(12,2)` | `NOT NULL` | Tổng tiền món ăn tạm tính |
| `shipping_fee` | `DECIMAL(12,2)` | `NOT NULL, DEFAULT 0.00` | Phí giao hàng |
| `discount_amount` | `DECIMAL(12,2)` | `NOT NULL, DEFAULT 0.00` | Số tiền được giảm giá |
| `total_amount` | `DECIMAL(12,2)` | `NOT NULL` | Tổng thanh toán cuối cùng |
| `payment_method` | `ENUM('cod','vnpay','momo')` | `NOT NULL, DEFAULT 'cod'` | Phương thức thanh toán |
| `payment_status` | `ENUM('unpaid','paid','refund_pending','refunded')` | `NOT NULL, DEFAULT 'unpaid'` | **4 trạng thái thanh toán độc lập** |
| `order_status` | `ENUM('pending','confirmed','preparing','ready_to_ship','shipping','completed','cancelled')` | `NOT NULL, DEFAULT 'pending'` | **7 trạng thái vòng đời đơn hàng** |
| `cancel_reason` | `VARCHAR(255)` | `NULLABLE` | Lý do khách hủy hoặc cửa hàng từ chối đơn |
| `cancelled_by` | `ENUM('customer','admin')` | `NULLABLE` | Đối tượng thực hiện hủy đơn |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Thời gian đặt đơn và cập nhật |

#### Bảng 10 & 11: `order_items` (Chi tiết dòng đơn hàng Snapshot) & `order_item_options`
| Tên cột vật lý (`order_items`) | Kiểu dữ liệu MySQL | Ràng buộc (Constraints) | Mô tả chi tiết |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY, AUTO_INCREMENT` | Khóa chính |
| `order_id` | `BIGINT UNSIGNED` | `FK -> orders(id) ON DELETE CASCADE` | Thuộc đơn hàng nào |
| `food_id` | `BIGINT UNSIGNED` | `FK -> foods(id) ON DELETE RESTRICT` | Tham chiếu món ăn gốc |
| `food_name` | `VARCHAR(150)` | `NOT NULL` | **Tên món lưu cố định lúc đặt (Snapshot)** |
| `price` | `DECIMAL(12,2)` | `NOT NULL` | **Đơn giá lưu cố định lúc đặt (Snapshot)** |
| `quantity` | `INT UNSIGNED` | `NOT NULL` | Số lượng đặt (`>= 1`) |
| `note` | `VARCHAR(255)` | `NULLABLE` | **Ghi chú chế biến riêng của từng món** |
| `line_total` | `DECIMAL(12,2)` | `NOT NULL` | Thành tiền dòng món (`(price + options) * quantity`) |
| *Bảng phụ `order_item_options`* | `id`, `order_item_id`, `option_name` (`VARCHAR(100)`), `extra_price` (`DECIMAL(12,2)`) | `FK -> order_items(id) ON DELETE CASCADE` | Lưu cố định tên Size/Topping và giá cộng thêm lúc đặt |

#### Bảng 12, 13, 14 & 15: `order_status_history`, `payments`, `coupons` (`coupon_usages`), `reviews`, `store_settings`
| Bảng | Các cột vật lý & Kiểu dữ liệu chính | Ràng buộc & Mục đích |
| :--- | :--- | :--- |
| `order_status_history` | `id` (`BIGINT PK`), `order_id` (`BIGINT FK`), `old_status` (`VARCHAR(30) NULLABLE`), `new_status` (`VARCHAR(30) NOT NULL`), `note` (`VARCHAR(255) NULLABLE`), `changed_by` (`BIGINT FK -> users(id)`), `created_at` (`TIMESTAMP`) | Lưu vết toàn bộ lịch sử 7 bước chuyển trạng thái đơn hàng. |
| `payments` | `id` (`BIGINT PK`), `order_id` (`BIGINT UNIQUE FK`), `payment_method` (`ENUM('cod','vnpay','momo')`), `amount` (`DECIMAL(12,2)`), `transaction_code` (`VARCHAR(100) NULLABLE`), `status` (`ENUM('unpaid','paid','refund_pending','refunded')`), `paid_at` (`DATETIME NULLABLE`), `confirmed_at` (`DATETIME NULLABLE`), `timestamps` | Quản lý giao dịch thu tiền COD, chữ ký cổng thanh toán và hoàn tiền. |
| `coupons` & `coupon_usages` | `id` (`BIGINT PK`), `code` (`VARCHAR(50) UNIQUE`), `discount_type` (`ENUM('percent','fixed')`), `discount_value` (`DECIMAL(12,2)`), `min_order_amount` (`DECIMAL(12,2)`), `usage_limit` (`INT`), `used_count` (`INT DEFAULT 0`), `start_date`, `end_date`, `status` | Quản lý mã khuyến mãi và kiểm soát lượt sử dụng của từng khách. |
| `reviews` | `id` (`BIGINT PK`), `user_id` (`BIGINT FK`), `food_id` (`BIGINT FK`), `order_id` (`BIGINT FK`), `rating` (`TINYINT UNSIGNED` `1..5`), `comment` (`TEXT`), `status` (`ENUM('visible','hidden') DEFAULT 'visible'`), `timestamps` | Lưu đánh giá sao và nhận xét của khách sau khi đơn đạt `completed`. |
| `store_settings` | `id` (`BIGINT PK`), `setting_key` (`VARCHAR(100) UNIQUE`), `setting_value` (`TEXT`), `description` (`VARCHAR(255)`), `timestamps` | Lưu cấu hình `open_time`, `close_time`, `is_temporarily_closed`, `default_shipping_fee`. |

---

## 9. THIẾT KẾ MÃ GIẢ & LƯU ĐỒ THUẬT TOÁN (PSEUDOCODE DESIGN)

### 9.1. Lưu đồ Thuật toán Xử lý Đặt hàng An toàn (`OrderService::placeOrder`)
![Lưu đồ Thuật toán Đặt hàng DB Transaction](diagrams/14_pseudocode_flowchart.svg)

### 9.2. Sơ đồ Máy trạng thái 7 Bước Đơn hàng & 4 Bước Thanh toán (`State Machine`)
![Sơ đồ Vòng đời 7 Trạng thái Đơn hàng và 4 Trạng thái Thanh toán](diagrams/02_trang_thai_don_hang.svg)

### 9.3. Mã giả (Pseudocode) cho 3 Thuật toán Nghiệp vụ Trọng tâm

#### Thuật toán 1: Khởi tạo đơn hàng an toàn với `DB::transaction()` và Chụp dữ liệu giá (`Snapshot`)
```text
ALGORITHM PlaceOrder_With_Transaction(user, checkoutRequest)
INPUT:
    user: Tài khoản khách hàng đang đăng nhập (User Entity)
    checkoutRequest: {recipient_name, phone, delivery_address, delivery_type, delivery_time, order_note, coupon_code, payment_method}
OUTPUT:
    order: Bản ghi Đơn hàng hợp lệ (Order Entity) hoặc ném ngoại lệ ValidationException

BEGIN
    // Bước 1: Kiểm tra giờ mở cửa và trạng thái nhận đơn của cửa hàng
    storeSettings <- StoreSettingRepository.getAll()
    IF storeSettings.is_temporarily_closed == TRUE OR CurrentTime() NOT BETWEEN (storeSettings.open_time, storeSettings.close_time) THEN
        THROW ValidationException("Cửa hàng hiện đang đóng cửa hoặc tạm nghỉ nhận đơn.")
    END IF

    // Bước 2: Lấy giỏ hàng và kiểm tra trạng thái từng món ăn trực tiếp từ Database
    cartItems <- CartRepository.getItemsByUser(user.id)
    IF cartItems IS EMPTY THEN
        THROW ValidationException("Giỏ hàng của bạn đang trống.")
    END IF

    subtotal <- 0
    FOR EACH item IN cartItems DO
        food <- FoodRepository.findById(item.food_id)
        IF food == NULL OR food.food_status != 'available' THEN
            THROW ValidationException("Món '" + item.food_name + "' vừa tạm hết hàng hoặc ngừng bán. Vui lòng cập nhật lại giỏ hàng.")
        END IF
        unitPrice <- (food.sale_price != NULL AND food.sale_price < food.price) ? food.sale_price : food.price
        optionsExtra <- SumExtraPrice(item.selected_options)
        item.snapshot_price <- unitPrice + optionsExtra
        item.line_total <- item.snapshot_price * item.quantity
        subtotal <- subtotal + item.line_total
    END FOR

    // Bước 3: Tính phí giao hàng và kiểm tra mã giảm giá (Coupon) ở phía Server
    shippingFee <- (subtotal >= storeSettings.free_shipping_min) ? 0 : storeSettings.default_shipping_fee
    discountAmount <- 0
    coupon <- NULL

    IF checkoutRequest.coupon_code IS NOT EMPTY THEN
        coupon <- CouponRepository.findValidByCode(checkoutRequest.coupon_code, subtotal)
        IF coupon == NULL THEN
            THROW ValidationException("Mã giảm giá không hợp lệ, đã hết hạn hoặc chưa đạt giá trị đơn tối thiểu.")
        END IF
        discountAmount <- coupon.calculateDiscount(subtotal)
    END IF

    totalAmount <- MAX(0, subtotal + shippingFee - discountAmount)

    // Bước 4: Mở Transaction đảm bảo tính nguyên tử (Atomicity)
    DB.beginTransaction()
    TRY
        orderCode <- GenerateUniqueOrderCode("ORD", CurrentDate()) // Ví dụ: ORD-20261113-0001

        order <- OrderRepository.create({
            order_code: orderCode,
            user_id: user.id,
            coupon_id: (coupon != NULL) ? coupon.id : NULL,
            recipient_name: checkoutRequest.recipient_name,
            phone: checkoutRequest.phone,
            delivery_address: checkoutRequest.delivery_address,
            delivery_type: checkoutRequest.delivery_type,
            delivery_time: checkoutRequest.delivery_time,
            order_note: checkoutRequest.order_note,
            subtotal: subtotal,
            shipping_fee: shippingFee,
            discount_amount: discountAmount,
            total_amount: totalAmount,
            payment_method: checkoutRequest.payment_method,
            payment_status: 'unpaid',
            order_status: 'pending'
        })

        // Lưu chi tiết từng dòng món kèm Snapshot tên món, đơn giá và ghi chú riêng
        FOR EACH item IN cartItems DO
            orderItem <- OrderItemRepository.create({
                order_id: order.id,
                food_id: item.food_id,
                food_name: item.food.name,       // Snapshot tên món tại thời điểm đặt
                price: item.snapshot_price,      // Snapshot đơn giá tại thời điểm đặt
                quantity: item.quantity,
                note: item.item_note,            // Ghi chú chế biến riêng từng món
                line_total: item.line_total
            })
            OrderItemOptionRepository.insertOptions(orderItem.id, item.selected_options)
        END FOR

        // Lưu lịch sử trạng thái bước 1 và khởi tạo bản ghi Payment
        OrderStatusHistoryRepository.create({
            order_id: order.id,
            old_status: NULL,
            new_status: 'pending',
            note: "Khách hàng khởi tạo đơn hàng mới",
            changed_by: user.id
        })

        PaymentRepository.create({
            order_id: order.id,
            payment_method: checkoutRequest.payment_method,
            amount: totalAmount,
            status: 'unpaid'
        })

        IF coupon != NULL THEN
            CouponRepository.incrementUsage(coupon.id, user.id, order.id)
        END IF

        CartRepository.clearCart(user.id)
        DB.commit()
    CATCH (Exception e)
        DB.rollBack()
        THROW e
    END TRY

    // Bước 5: Gửi email xác nhận bất đồng bộ / an toàn
    MailService.sendOrderConfirmation(user.email, order)
    RETURN order
END
```

---

#### Thuật toán 2: Máy trạng thái kiểm soát chuyển tiếp 7 bước đơn hàng & Tự động kích hoạt Hoàn tiền
```text
ALGORITHM TransitionOrderStatus(adminOrCustomer, order, targetStatus, cancelReason)
INPUT:
    adminOrCustomer: Người thực hiện (User Entity)
    order: Đơn hàng hiện tại (Order Entity)
    targetStatus: Trạng thái đích muốn chuyển tới
    cancelReason: Lý do hủy / từ chối đơn (bắt buộc nếu targetStatus == 'cancelled')
OUTPUT:
    Cập nhật trạng thái đơn hàng, trạng thái thanh toán và ghi lịch sử

BEGIN
    // 1. Khóa tuyệt đối các đơn hàng đã ở trạng thái kết thúc
    IF order.order_status IN ['completed', 'cancelled'] THEN
        THROW DomainException("Đơn hàng đã kết thúc, không được phép thay đổi trạng thái.")
    END IF

    // 2. Nếu người gọi là Khách hàng (Customer): Chỉ được hủy khi đơn đang ở bước 1 ('pending')
    IF adminOrCustomer.role == 'customer' THEN
        IF targetStatus != 'cancelled' OR order.order_status != 'pending' THEN
            THROW DomainException("Bạn chỉ có thể hủy đơn hàng khi cửa hàng chưa xác nhận.")
        END IF
        IF cancelReason IS EMPTY THEN
            THROW ValidationException("Vui lòng nhập lý do hủy đơn hàng.")
        END IF
    END IF

    // 3. Nếu người gọi là Admin: Kiểm tra ma trận chuyển tiếp tuần tự hợp lệ
    ALLOWED_TRANSITIONS <- {
        'pending'       : ['confirmed', 'cancelled'],
        'confirmed'     : ['preparing', 'cancelled'],
        'preparing'     : ['ready_to_ship', 'cancelled'],
        'ready_to_ship' : ['shipping', 'cancelled'],
        'shipping'      : ['completed', 'cancelled']
    }

    IF targetStatus NOT IN ALLOWED_TRANSITIONS[order.order_status] THEN
        THROW DomainException("Không thể chuyển nhảy cóc hoặc lùi từ '" + order.order_status + "' sang '" + targetStatus + "'.")
    END IF

    IF targetStatus == 'cancelled' AND cancelReason IS EMPTY THEN
        THROW ValidationException("Quản trị viên bắt buộc phải nhập lý do từ chối/hủy đơn hàng.")
    END IF

    // 4. Thực thi cập nhật trong DB::transaction()
    DB.beginTransaction()
    oldStatus <- order.order_status
    order.order_status <- targetStatus

    IF targetStatus == 'cancelled' THEN
        order.cancel_reason <- cancelReason
        order.cancelled_by <- adminOrCustomer.role
        // Nếu đơn đã thanh toán trực tuyến ('paid') mà bị hủy -> Tự động chuyển sang 'refund_pending'
        IF order.payment_status == 'paid' THEN
            order.payment_status <- 'refund_pending'
            PaymentRepository.updateStatusByOrder(order.id, 'refund_pending')
        END IF
    ELSE IF targetStatus == 'completed' THEN
        // Khi giao hàng hoàn tất -> Đơn COD được xác nhận đã thu tiền ('paid')
        order.payment_status <- 'paid'
        PaymentRepository.markAsPaid(order.id, CurrentTime())
    END IF

    OrderRepository.save(order)

    OrderStatusHistoryRepository.create({
        order_id: order.id,
        old_status: oldStatus,
        new_status: targetStatus,
        note: (targetStatus == 'cancelled') ? cancelReason : "Chuyển trạng thái sang " + targetStatus,
        changed_by: adminOrCustomer.id
    })
    DB.commit()
END
```

---

# PHẦN 3. CHƯƠNG 3 – TRIỂN KHAI HỆ THỐNG (SYSTEM IMPLEMENTATION)

## 10. SƠ ĐỒ KIẾN TRÚC HỆ THỐNG (SYSTEM ARCHITECTURE DIAGRAM)

### 10.1. Sơ đồ Kiến trúc 4 Tầng Hệ thống Laravel 13 MVC + Service Layer
![Sơ đồ Kiến trúc Hệ thống System Architecture Diagram](diagrams/01_kien_truc_mvc.svg)

### 10.2. Giải thích Chi tiết 4 Tầng Kiến trúc Triển khai
1. **Tầng Giao diện Người dùng (`Presentation Layer — Blade Views & Bootstrap 5 / Tailwind`):**
   - Gồm 18 màn hình giao diện tách biệt thành 2 khu vực: `resources/views/client/*` (dành cho Khách vãng lai & Khách đăng nhập) và `resources/views/admin/*` (dành cho Quản trị viên).
   - Kế thừa từ 2 layout gốc (`layouts/client.blade.php` và `layouts/admin.blade.php`) theo chuẩn **LAB 02 & LAB 03**; tích hợp `@csrf`, `old()`, `@error` trên mọi biểu mẫu.
2. **Tầng Điều khiển & Bảo mật (`HTTP Routing, Middleware & Controller Layer`):**
   - Định tuyến tập trung tại `routes/web.php` sử dụng `Route::prefix()`, `Route::name()`, `Route::resource()` và ràng buộc biểu thức chính quy cho `{slug}`.
   - Bảo vệ phân quyền bằng `AuthMiddleware` (kiểm tra đăng nhập) và `RoleMiddleware` (kiểm tra `role === 'admin'`).
   - Gồm 7 Controllers phía Khách hàng (`HomeController`, `MenuController`, `AuthController`, `CartController`, `CheckoutController`, `ClientOrderController`, `ReviewController`) và 7 Controllers phía Admin (`DashboardController`, `AdminCategoryController`, `AdminFoodController`, `AdminOrderController`, `AdminCouponController`, `AdminUserController`, `AdminSettingController`).
3. **Tầng Dịch vụ Nghiệp vụ & Mô hình Dữ liệu (`Business Service & Eloquent ORM Layer`):**
   - Tách riêng 3 lớp dịch vụ lõi (`CartService`, `OrderService`, `PaymentService`) để xử lý các quy tắc nghiệp vụ phức tạp (đồng bộ giá giỏ hàng, `DB::transaction()`, máy trạng thái 7 bước, chữ ký số cổng thanh toán).
   - 15 lớp Eloquent Models khai báo `#[Fillable([...])]` (chuẩn **LAB 04**) và các mối quan hệ `hasMany()`, `belongsTo()`, `hasOne()`, `withCount()` (chuẩn **LAB 06**).
4. **Tầng Cơ sở Dữ liệu & Dịch vụ Tích hợp Ngoài (`Persistence & External Integration Layer`):**
   - Hệ quản trị CSDL quan hệ **MySQL 8.0 (`InnoDB`, `utf8mb4_unicode_ci`)** kết nối qua PDO chuẩn bị sẵn (`Prepared Statements` chống SQL Injection).
   - Tích hợp dịch vụ gửi thư điện tử **SMTP / PHPMailer (`OrderConfirmationMail`)** và cổng thanh toán thử nghiệm **VNPay / MoMo Sandbox**.

---

## 11. SƠ ĐỒ LUỒNG DỮ LIỆU GIỮA CÁC MODULE (MODULE DATA FLOW DIAGRAM — DFD)

### 11.1. Sơ đồ Luồng Tương tác Dữ liệu giữa 6 Module Hệ thống (Module Data Flow Diagram)
![Sơ đồ Luồng dữ liệu giữa 6 Module Hệ thống](diagrams/09_module_interactions.svg)

### 11.2. Bảng Đặc tả Luồng Dữ liệu Đầu vào (Input) – Đầu ra (Output) giữa 6 Module

| Luồng kết nối | Module Nguồn (Source) | Module Đích (Destination) | Dữ liệu truyền đi (Data Flow Payload) | Mục đích xử lý trong hệ thống |
| :---: | :--- | :--- | :--- | :--- |
| **DF-01** | **Module 1** *(Tài khoản & Địa chỉ)* | **Module 3** *(Giỏ hàng & Đặt món)* | `user_id`, `recipient_name`, `phone`, `address_line` (`is_default = 1`) | Tự động điền thông tin người nhận mặc định lên biểu mẫu Checkout và gắn giỏ hàng theo tài khoản. |
| **DF-02** | **Module 2** *(Thực đơn & Món ăn)* | **Module 3** *(Giỏ hàng & Đặt món)* | `food_id`, `name`, `price`, `sale_price`, `food_status`, `food_options` | Cung cấp trạng thái *Còn hàng (`available`)* và đơn giá thực tế từ Server để đồng bộ giỏ hàng & chụp giá Snapshot. |
| **DF-03** | **Module 6** *(Cấu hình & Đánh giá)* | **Module 3** *(Giỏ hàng & Đặt món)* | `open_time`, `close_time`, `is_temporarily_closed`, `default_shipping_fee` | Kiểm tra cửa hàng có đang mở nhận đơn hay không và cung cấp mức phí giao hàng khi tính tổng đơn. |
| **DF-04** | **Module 3** *(Giỏ hàng & Đặt món)* | **Module 4** *(Điều phối Đơn hàng)* | Bản ghi `orders` (`order_code`, `pending`), `order_items` (`note`), `order_status_history` | Khởi tạo đơn hàng mới từ `DB::transaction()` để đưa vào hàng đợi cột 1 (*Chờ xác nhận*) trên Bảng Kanban. |
| **DF-05** | **Module 3** *(Giỏ hàng & Đặt món)* | **Module 5** *(Thanh toán & Hoàn tiền)* | `order_id`, `total_amount`, `payment_method` (`cod / vnpay / momo`) | Khởi tạo giao dịch thanh toán (`unpaid`) hoặc sinh URL chuyển hướng sang cổng thanh toán VNPay/MoMo. |
| **DF-06** | **Module 4** *(Điều phối Đơn hàng)* | **Module 5** *(Thanh toán & Hoàn tiền)* | Sự kiện `order_status -> cancelled` hoặc `order_status -> completed` | Tự động chuyển `payment_status` sang `refund_pending` (nếu đơn đã trả tiền bị hủy) hoặc sang `paid` (khi đơn COD hoàn tất). |
| **DF-07** | **Module 4** *(Điều phối Đơn hàng)* | **Module 6** *(Đánh giá & Thống kê)* | Trạng thái `order_status === 'completed'` và danh sách `order_items` | Mở khóa quyền chấm điểm `1–5 sao` cho khách hàng đã mua và cộng số liệu đơn hoàn thành vào Dashboard. |
| **DF-08** | **Module 6** *(Đánh giá & Thống kê)* | **Module 2** *(Thực đơn & Món ăn)* | Điểm trung bình `AVG(rating)` và danh sách `reviews` (`status = 'visible'`) | Hiển thị số sao đánh giá và nhận xét thực tế của khách hàng trên trang Chi tiết món ăn (`/menu/{slug}`). |

