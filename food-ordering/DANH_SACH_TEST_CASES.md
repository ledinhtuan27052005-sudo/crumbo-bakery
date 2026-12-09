# DANH SÁCH KIỂM TRA CHỨC NĂNG WEBSITE TIỆM BÁNH CRUMBO
*(Hướng dẫn từng bước dễ hiểu dành cho người dùng kiểm tra hệ thống)*

Tài liệu này liệt kê đầy đủ **93 trường hợp kiểm tra** theo dạng danh sách đánh dấu (`[ ]`). Bạn chỉ cần làm theo phần **"Cách làm"** và đối chiếu với phần **"Kết quả đúng"** trên màn hình.

---

## 0. THÔNG TIN ĐĂNG NHẬP ĐỂ KIỂM TRA

- **Địa chỉ mở trang web**: Mở trình duyệt và vào `http://localhost:8080`
- **Tài khoản Quản lý tiệm bánh (Admin) duy nhất có sẵn**:
  - Email: `admin@gmail.com` | Mật khẩu: `admin123`
- **Tài khoản Khách mua bánh**:
  - Hệ thống đã xóa toàn bộ tài khoản khách có sẵn. Bạn tạo tài khoản khách mới ở **Bước 1 (Đăng ký tài khoản mới)** để kiểm tra các chức năng mua bánh.
- **Mã giảm giá dùng thử có sẵn**:
  - `CRUMBO20`: Giảm ngay 20.000đ cho đơn từ 90.000đ
  - `SWEET10`: Giảm 10% (tối đa 35.000đ) cho đơn từ 120.000đ
- **Phí giao hàng mặc định của tiệm**:
  - Đơn dưới **180.000đ**: Phí ship **15.000đ**
  - Đơn từ **180.000đ** trở lên: **Miễn phí giao hàng (0đ)**

---

## PHẦN 1: TÀI KHOẢN, ĐĂNG NHẬP, HỒ SƠ CÁ NHÂN & SỔ ĐỊA CHỈ

### 1.1. Đăng ký tài khoản mới
- [ ] **1. Đăng ký tài khoản mới thành công**
  - *Cách làm*: Bấm nút **Tài khoản** ở góc phải trên cùng -> Chọn **Đăng ký tài khoản mới** -> Điền Họ tên, Email mới (chưa từng đăng ký), Số điện thoại (10 số chưa từng dùng), Mật khẩu (từ 6 ký tự trở lên), Nhập lại mật khẩu giống hệt và **tự nhập chính xác mã CAPTCHA hiển thị bên trái** -> Bấm **Hoàn tất đăng ký**.
  - *Kết quả đúng*: Ô CAPTCHA ban đầu để trống (không tự điền sẵn). Khi nhập đúng toàn bộ thông tin, hệ thống tạo tài khoản thành công, tự động đăng nhập vào trang chủ và góc phải trên cùng hiện hình đại diện tròn (Avatar).
- [ ] **2. Thử đăng ký bằng Email hoặc Số điện thoại đã có người dùng**
  - *Cách làm*: Mở trang Đăng ký, nhập Email hoặc Số điện thoại trùng với tài khoản vừa tạo ở Bước 1 (hoặc `admin@gmail.com` / `0901234567`) rồi bấm **Hoàn tất đăng ký**.
  - *Kết quả đúng*: Hệ thống không cho tạo mới và báo rõ *"Email này đã được đăng ký"* hoặc *"Số điện thoại này đã được đăng ký trên hệ thống"*.
- [ ] **3. Thử đăng ký với mật khẩu ngắn, xác nhận không khớp hoặc sai mã CAPTCHA**
  - *Cách làm*: Nhập mật khẩu dưới 6 ký tự, nhập lại mật khẩu không khớp hoặc cố tình gõ sai mã CAPTCHA.
  - *Kết quả đúng*: Hệ thống chặn lại và báo lỗi chi tiết tương ứng ngay tại ô bị sai.
- [ ] **4. Thử đăng ký khi bỏ trống thông tin**
  - *Cách làm*: Để trống ô Họ tên, Số điện thoại hoặc mã CAPTCHA rồi bấm **Hoàn tất đăng ký**.
  - *Kết quả đúng*: Hệ thống nhắc nhở yêu cầu điền đầy đủ các ô bắt buộc.

### 1.2. Đăng nhập, Đăng xuất & Nút Hình đại diện (Avatar) góc phải
- [ ] **5. Đăng nhập tài khoản Khách hàng**
  - *Cách làm*: Vào trang Đăng nhập, điền Email và Mật khẩu tài khoản khách bạn vừa tạo ở Bước 1 -> Bấm **Đăng nhập ngay**.
  - *Kết quả đúng*: Đăng nhập thành công, góc trên bên phải xuất hiện **nút hình đại diện tròn (Avatar)**.
- [ ] **6. Kiểm tra menu khi bấm vào Avatar của Khách hàng**
  - *Cách làm*: Khi đang đăng nhập bằng tài khoản khách vừa tạo, bấm vào nút Avatar tròn góc phải.
  - *Kết quả đúng*: Hiện bảng menu gồm: *Hồ sơ cá nhân, Sổ địa chỉ nhận bánh, Theo dõi Đơn hàng, Đổi mật khẩu, Đăng xuất*. **Không hiện** nút vào trang Quản trị Admin.
- [ ] **7. Đăng nhập tài khoản Quản lý (Admin)**
  - *Cách làm*: Đăng xuất khách, rồi đăng nhập bằng `admin@gmail.com` / `admin123`, sau đó bấm vào nút Avatar tròn ở góc phải.
  - *Kết quả đúng*: Vào được trang Quản trị và trong menu Avatar hiện khu vực **Quản trị hệ thống (Admin)** để đi vào trang quản lý tiệm bánh.
- [ ] **8. Thử đăng nhập sai mật khẩu**
  - *Cách làm*: Nhập đúng Email nhưng gõ sai mật khẩu -> Bấm **Đăng nhập ngay**.
  - *Kết quả đúng*: Hệ thống chặn lại và báo *"Email hoặc mật khẩu không chính xác"*.
- [ ] **9. Thử đăng nhập bằng tài khoản đã bị Quản lý khóa**
  - *Cách làm*: Dùng một tài khoản khách hàng đã bị Admin bấm khóa để đăng nhập.
  - *Kết quả đúng*: Hệ thống không cho vào và báo *"Tài khoản của bạn hiện đang bị khóa"*.
- [ ] **10. Đăng xuất khỏi hệ thống**
  - *Cách làm*: Bấm vào nút Avatar tròn góc phải -> Chọn **Đăng xuất tài khoản**.
  - *Kết quả đúng*: Thoát tài khoản, nút Avatar biến mất và thay bằng nút **Tài khoản**.

### 1.3. Kiểm tra bảo mật giữa Khách và Quản lý (Admin)
- [ ] **11. Chưa đăng nhập mà cố vào trang Hồ sơ hoặc Đơn hàng**
  - *Cách làm*: Khi đã đăng xuất, gõ trực tiếp địa chỉ `http://localhost:8080/profile` hoặc `http://localhost:8080/my-orders` lên thanh địa chỉ trình duyệt.
  - *Kết quả đúng*: Hệ thống tự động chuyển về trang **Đăng nhập**, không cho xem nếu chưa đăng nhập.
- [ ] **12. Chưa đăng nhập mà cố vào trang Quản lý tiệm bánh**
  - *Cách làm*: Khi đã đăng xuất, gõ địa chỉ `http://localhost:8080/admin/dashboard`.
  - *Kết quả đúng*: Hệ thống tự động đưa về trang **Đăng nhập**.
- [ ] **13. Tài khoản Khách hàng cố tình vào trang Quản lý (Admin)**
  - *Cách làm*: Đăng nhập bằng tài khoản khách (tạo ở Bước 1), sau đó gõ địa chỉ `http://localhost:8080/admin/dashboard` hoặc `http://localhost:8080/admin/foods`.
  - *Kết quả đúng*: Hệ thống chặn lại và báo lỗi **Không có quyền truy cập (403)**, đảm bảo khách không thể vào trang của chủ tiệm.

### 1.4. Cập nhật Hồ sơ cá nhân & Đổi mật khẩu
- [ ] **14. Sửa Họ tên và Số điện thoại cá nhân**
  - *Cách làm*: Bấm vào Avatar góc phải -> Chọn **Hồ sơ cá nhân** -> Đổi Họ tên hoặc Số điện thoại mới rồi bấm **Lưu thay đổi**.
  - *Kết quả đúng*: Hệ thống báo cập nhật thành công và hiển thị ngay tên mới.
- [ ] **15. Đổi mật khẩu mới thành công**
  - *Cách làm*: Tại trang Hồ sơ cá nhân, kéo tới mục **Đổi mật khẩu** -> Nhập đúng mật khẩu hiện tại, nhập mật khẩu mới và xác nhận mật khẩu mới -> Bấm **Cập nhật mật khẩu**.
  - *Kết quả đúng*: Báo đổi mật khẩu thành công (lần sau đăng nhập bằng mật khẩu mới).
- [ ] **16. Thử đổi mật khẩu nhưng nhập sai mật khẩu hiện tại**
  - *Cách làm*: Nhập sai ô "Mật khẩu hiện tại" rồi bấm **Cập nhật mật khẩu**.
  - *Kết quả đúng*: Hệ thống không cho đổi và báo *"Mật khẩu hiện tại không chính xác"*.

### 1.5. Sổ địa chỉ nhận bánh của Khách hàng
- [ ] **17. Thêm địa chỉ nhận bánh mới**
  - *Cách làm*: Bấm vào Avatar góc phải -> Chọn **Sổ địa chỉ nhận bánh** -> Điền Tên người nhận, Số điện thoại, Địa chỉ giao bánh, tích chọn *Đặt làm địa chỉ mặc định* -> Bấm **Thêm địa chỉ**.
  - *Kết quả đúng*: Địa chỉ mới xuất hiện trong danh sách kèm nhãn **MẶC ĐỊNH**.
- [ ] **18. Sửa lại địa chỉ đã lưu**
  - *Cách làm*: Trong danh sách địa chỉ đã lưu, bấm nút **Sửa** ở một địa chỉ -> Thay đổi số nhà/tên đường hoặc số điện thoại -> Bấm **Cập nhật địa chỉ**.
  - *Kết quả đúng*: Địa chỉ đó được cập nhật đúng thông tin mới vừa sửa.
- [ ] **19. Đổi địa chỉ khác làm Mặc định**
  - *Cách làm*: Bấm nút **Đặt mặc định** ở một địa chỉ phụ.
  - *Kết quả đúng*: Nhãn **MẶC ĐỊNH** chuyển sang địa chỉ đó (khi đi đặt bánh hệ thống sẽ tự động lấy địa chỉ này điền sẵn).
- [ ] **20. Xóa bớt địa chỉ không dùng nữa**
  - *Cách làm*: Bấm nút **Xóa** ở một địa chỉ trong sổ địa chỉ.
  - *Kết quả đúng*: Địa chỉ đó biến mất khỏi danh sách.

### 1.6. Quản lý tài khoản Khách hàng (Dành cho Admin)
- [ ] **21. Tìm kiếm khách hàng trong trang Admin**
  - *Cách làm*: Đăng nhập Admin -> Bấm menu **Quản Lý Khách Hàng** ở thanh bên trái -> Gõ tên, email hoặc số điện thoại khách vào ô tìm kiếm.
  - *Kết quả đúng*: Bảng chỉ hiển thị đúng khách hàng cần tìm kèm số lượng đơn bánh họ đã đặt.
- [ ] **22. Khóa và Mở khóa tài khoản khách hàng**
  - *Cách làm*: Tại bảng **Quản Lý Khách Hàng**, bấm nút **Khóa** ở dòng của một khách hàng -> Sau đó bấm lại nút **Mở khóa**.
  - *Kết quả đúng*: Khi bị khóa, trạng thái hiện *Đã khóa* (khách không đăng nhập được nữa); khi mở lại thì hiện *Hoạt động* bình thường. (Admin không thể tự khóa tài khoản của chính mình).

---

## PHẦN 2: TRANG CHỦ, THỰC ĐƠN BÁNH, CHI TIẾT BÁNH & QUẢN LÝ SẢN PHẨM

### 2.1. Trang chủ Tiệm bánh
- [ ] **23. Xem Banner bánh lớn ở đầu Trang chủ & Chuyển đổi 6 mẫu bánh**
  - *Cách làm*: Mở Trang chủ (`Bread & Home`), bấm vào 6 ô bánh nhỏ bên dưới hoặc bấm mũi tên Trái / Phải trên Banner.
  - *Kết quả đúng*: Hình chiếc bánh lớn ở giữa, tên bánh, giá tiền và các trái cây trang trí xung quanh tự động đổi mượt mà theo từng loại bánh.
- [ ] **24. Tạm dừng / Cho chạy tiếp hiệu ứng tự chuyển bánh trên Banner**
  - *Cách làm*: Bấm nút Tạm dừng (Pause) trên Banner trang chủ, sau đó bấm lại nút Tiếp tục (Play).
  - *Kết quả đúng*: Banner dừng lại ở chiếc bánh đang xem hoặc tiếp tục tự động chuyển cảnh.
- [ ] **25. Xem Video làm bánh thực tế & Phóng to màn hình rạp chiếu**
  - *Cách làm*: Kéo xuống mục Video Reels trên trang chủ -> Bấm biểu tượng chiếc loa để bật/tắt tiếng; bấm trực tiếp vào khung video để mở to.
  - *Kết quả đúng*: Hiện khung xem video cỡ lớn sắc nét kèm thông tin chiếc bánh trong video và nút bấm đặt mua ngay.

### 2.2. Trang Thực đơn bánh (`Pastry Menu`) & Bộ lọc bên trái
- [ ] **26. Kiểm tra giao diện trang Thực đơn & Thẻ bánh mới**
  - *Cách làm*: Bấm vào mục **Pastry Menu** trên thanh menu trên cùng.
  - *Kết quả đúng*:
    - Bên trái là cột **Bộ lọc tìm kiếm** nằm gọn gàng.
    - Bên phải là danh sách thẻ bánh: ảnh bánh tràn viền phía trên, tên bánh chữ nghệ thuật màu đỏ rượu, mô tả ngắn gọn, giá tiền nằm góc trái dưới và nút dấu cộng (`+`) tròn màu đỏ rượu ở góc phải dưới.
- [ ] **27. Tìm bánh theo tên**
  - *Cách làm*: Ở cột Bộ lọc bên trái, gõ tên bánh (ví dụ: `Croissant` hoặc `Matcha`) vào ô từ khóa -> Bấm **Áp dụng bộ lọc**.
  - *Kết quả đúng*: Màn hình chỉ hiện các món bánh có tên hoặc mô tả trùng với chữ vừa gõ.
- [ ] **28. Xem bánh theo từng Danh mục**
  - *Cách làm*: Chọn một loại danh mục ở cột bên trái (hoặc bấm vào các nút danh mục nhanh ở phía trên danh sách bánh).
  - *Kết quả đúng*: Chỉ hiển thị các món bánh thuộc danh mục đó.
- [ ] **29. Lọc bánh theo túi tiền (Khoảng giá)**
  - *Cách làm*: Ở cột bên trái, nhập *Giá từ* `40000` đến *Giá tối đa* `80000` -> Bấm **Áp dụng bộ lọc**.
  - *Kết quả đúng*: Chỉ hiện những món bánh có giá bán từ 40.000đ đến 80.000đ.
- [ ] **30. Sắp xếp bánh theo giá tăng dần / giảm dần**
  - *Cách làm*: Ở ô *Sắp xếp theo* bên cột trái, chọn **Giá: Thấp đến Cao** hoặc **Giá: Cao xuống Thấp** -> Bấm **Áp dụng bộ lọc**.
  - *Kết quả đúng*: Danh sách bánh được xếp lại theo đúng thứ tự từ rẻ nhất đến đắt nhất (hoặc ngược lại).
- [ ] **31. Bấm nút Xóa bộ lọc**
  - *Cách làm*: Bấm nút **Xóa lọc** ở cột bên trái.
  - *Kết quả đúng*: Xóa hết các điều kiện đang lọc và hiện lại toàn bộ thực đơn bánh.

### 2.3. Trang Chi tiết món bánh
- [ ] **32. Xem chi tiết bánh, chọn Kích cỡ / Phụ kiện và Ghi chú chữ viết lên bánh**
  - *Cách làm*: Bấm vào hình hoặc tên một chiếc bánh để mở trang chi tiết -> Chọn thêm tùy chọn (ví dụ: *Size lớn*, *Thêm nến sinh nhật*), chọn số lượng, gõ lời chúc muốn viết lên bánh (ví dụ: *"Chúc mừng sinh nhật Mẹ"*) -> Bấm **Thêm vào giỏ bánh**.
  - *Kết quả đúng*: Bánh được đưa vào giỏ kèm theo đúng kích cỡ, lời chúc và giá tiền đã cộng thêm phụ phí của tùy chọn.
- [ ] **33. Xem đánh giá sao của khách hàng và các vị bánh cùng loại ở trang Chi tiết món bánh**
  - *Cách làm*: Bấm vào 1 chiếc bánh bất kỳ để vào trang Chi tiết món bánh, sau đó kéo xuống bên dưới.
  - *Kết quả đúng*: Thấy mục **Đánh giá từ khách hàng đã thưởng thức** (hiển thị nhận xét nếu đã có người đánh giá, hoặc thông báo chưa có đánh giá) và mục **Các vị bánh cùng loại** gợi ý bên dưới.

### 2.4. Quản lý Danh mục bánh (Dành cho Admin — Đăng nhập bằng `admin@gmail.com` / `admin123`)
- [ ] **34. Thêm một danh mục bánh mới**
  - *Cách làm*: Đảm bảo đang đăng nhập tài khoản **Admin** (`admin@gmail.com`) -> Bấm menu **Danh Mục Sản Phẩm** -> Điền Tên danh mục mới (VD: *Bánh Trung Thu Pháp*), Thứ tự hiển thị, Mô tả -> Bấm **Lưu danh mục**.
  - *Kết quả đúng*: Danh mục mới xuất hiện ngay trong bảng danh sách.
- [ ] **35. Sửa tên hoặc mô tả danh mục**
  - *Cách làm*: Bấm nút **Sửa** (biểu tượng cây bút) ở một danh mục -> Đổi lại tên hoặc mô tả -> Bấm **Cập nhật**.
  - *Kết quả đúng*: Tên và mô tả danh mục được đổi theo nội dung mới.
- [ ] **36. Thử xóa danh mục đang có bánh bên trong**
  - *Cách làm*: Bấm nút **Xóa** (biểu tượng thùng rác) ở một danh mục đang có sẵn nhiều món bánh.
  - *Kết quả đúng*: Hệ thống **không cho xóa** và nhắc nhở phải chuyển hoặc xóa bánh bên trong trước để tránh mất dữ liệu.
- [ ] **37. Xóa danh mục trống (chưa có bánh nào)**
  - *Cách làm*: Bấm nút **Xóa** ở danh mục vừa mới tạo ở bước 34 (chưa có món bánh nào).
  - *Kết quả đúng*: Xóa danh mục thành công.

### 2.5. Quản lý Món bánh & Cửa sổ (Popup) Chỉnh Vị Trí Hình Ảnh (Dành cho Admin)
- [ ] **38. Tìm kiếm và lọc món bánh trong trang Admin**
  - *Cách làm*: Vào menu **Danh Sách Sản Phẩm** bên trái -> Tìm theo tên bánh, lọc theo Danh mục hoặc Trạng thái (*Đang bán / Tạm hết hàng / Ngừng bán*).
  - *Kết quả đúng*: Bảng hiện đúng các món bánh cần tìm với dòng chữ và hình thu nhỏ gọn gàng.
- [ ] **39. Đổi nhanh trạng thái Đang bán / Tạm hết hàng ngay trên bảng**
  - *Cách làm*: Tại bảng **Danh Sách Sản Phẩm**, bấm vào ô trạng thái của 1 món bánh và đổi từ **Đang bán** sang **Tạm hết hàng**.
  - *Kết quả đúng*: Hệ thống lưu ngay lập tức; ngoài trang khách hàng món bánh đó sẽ hiện nhãn *Tạm hết hàng* và không cho khách bấm mua.
- [ ] **40. Tải ảnh lên và mở Cửa sổ (Popup) Chỉnh Vị Trí Hình Ảnh**
  - *Cách làm*: Bấm menu **Thêm Hàng Hóa Vào Menu** ở thanh bên trái -> Tại mục *Hình ảnh sản phẩm*, bấm chọn 1 tấm ảnh bánh từ máy tính -> Sau đó bấm nút **"Chỉnh vị trí hình ảnh"**.
  - *Kết quả đúng*: Một **cửa sổ tối (Popup)** hiện lên nổi ở chính giữa màn hình để căn chỉnh ảnh.
- [ ] **41. Kéo thả, phóng to/thu nhỏ và cắt ảnh trong Cửa sổ (Popup)**
  - *Cách làm*: Trong cửa sổ chỉnh ảnh:
    - Dùng chuột kéo tấm ảnh qua trái/phải/lên/xuống (hoặc bấm 4 phím mũi tên trên bàn phím) để đưa chiếc bánh vào đúng tâm khung sáng.
    - Kéo thanh trượt màu xanh bên dưới để phóng to hoặc thu nhỏ chiếc bánh.
    - Thử bấm chuyển qua lại giữa *Khung tròn Hero (1:1)* và *Khung thẻ Menu (4:3)*.
    - Bấm nút **Lưu** màu xanh ở góc dưới cửa sổ.
  - *Kết quả đúng*: Cửa sổ đóng lại, ảnh xem trước hiển thị đúng phần bánh vừa căn chỉnh kèm dòng chữ *"Đã áp dụng căn chỉnh"*.
- [ ] **42. Lưu món bánh mới vào thực đơn**
  - *Cách làm*: Sau khi đã chỉnh ảnh ở bước 41, điền Tên món bánh, chọn Danh mục, nhập Giá niêm yết (VD: `85000`), Giá khuyến mãi (VD: `75000`), Mô tả hương vị -> Bấm **Lưu Hàng Hóa Vào Menu**.
  - *Kết quả đúng*: Món bánh mới được thêm thành công kèm tấm ảnh đã cắt gọn đẹp mắt.
- [ ] **43. Kiểm tra báo lỗi khi nhập Giá khuyến mãi cao hơn Giá gốc**
  - *Cách làm*: Khi thêm hoặc sửa bánh, thử nhập Giá gốc là `50000` nhưng Giá khuyến mãi là `65000` -> Bấm Lưu.
  - *Kết quả đúng*: Hệ thống chặn lại và báo lỗi *"Giá khuyến mãi phải nhỏ hơn giá niêm yết"*.
- [ ] **44. Sửa món bánh cũ & Chỉnh lại vị trí ảnh đang có**
  - *Cách làm*: Ở bảng **Danh Sách Sản Phẩm**, bấm nút **Sửa** (cây bút) ở 1 món bánh -> Bấm nút **"Mở Popup chỉnh vị trí ảnh"** -> Kéo chỉnh lại ảnh rồi bấm **Lưu** và **Cập Nhật Sản Phẩm**.
  - *Kết quả đúng*: Thông tin bánh và hình ảnh mới được cập nhật thành công.
- [ ] **45. Thêm và Xóa các lựa chọn Kích cỡ / Phụ kiện cho món bánh**
  - *Cách làm*: Trong trang **Sửa món bánh**, kéo xuống khung **Quản lý Tùy chọn Kích cỡ / Phụ kiện bánh** -> Nhập tên tùy chọn (VD: *Size 20cm*), Giá cộng thêm (`120000`) -> Bấm **Thêm tùy chọn**; sau đó thử bấm nút **Xóa** ở 1 tùy chọn.
  - *Kết quả đúng*: Tùy chọn kích cỡ được thêm vào hoặc xóa đi ngay lập tức, ngoài trang khách sẽ thấy ngay lựa chọn này khi mua bánh.
- [ ] **46. Xóa món bánh (Bảo vệ lịch sử đơn hàng cũ)**
  - *Cách làm*: Tại bảng **Danh Sách Sản Phẩm**, bấm nút **Xóa** (thùng rác) ở một món bánh.
  - *Kết quả đúng*:
    - Nếu là món bánh mới tạo (chưa có ai đặt mua): Xóa hẳn khỏi danh sách.
    - Nếu là món bánh đã từng có khách đặt mua trong các đơn hàng trước đây: Hệ thống tự động chuyển món bánh sang trạng thái **Ngừng bán** (để các hóa đơn cũ của khách không bị mất tên bánh).

---

## PHẦN 3: GIỎ HÀNG, MÃ GIẢM GIÁ & ĐẶT BÁNH (CHECKOUT)

### 3.1. Giỏ bánh ngọt của Khách
- [ ] **47. Thêm bánh vào giỏ từ trang Thực đơn**
  - *Cách làm*: Ở trang **Pastry Menu**, bấm nút dấu cộng (`+`) tròn màu đỏ rượu ở góc dưới thẻ bánh.
  - *Kết quả đúng*: Bánh được thêm vào giỏ, con số trên biểu tượng Giỏ hàng ở góc trên bên phải tăng thêm 1.
- [ ] **48. Tự động cộng dồn số lượng khi mua thêm cùng 1 món bánh giống hệt**
  - *Cách làm*: Bấm mua thêm 1 lần nữa đúng món bánh đó (cùng kích cỡ và cùng ghi chú).
  - *Kết quả đúng*: Trong giỏ hàng không bị tách thành 2 dòng trùng nhau mà tự động tăng số lượng từ `1` lên `2`.
- [ ] **49. Tự động tách dòng riêng khi mua 2 chiếc bánh cùng loại nhưng viết chữ khác nhau**
  - *Cách làm*: Mua chiếc bánh kem thứ nhất ghi chú *"Tặng Mẹ"*, sau đó mua tiếp chiếc bánh kem y hệt nhưng ghi chú *"Tặng Bố"*.
  - *Kết quả đúng*: Trong giỏ hàng tách thành 2 dòng riêng biệt để thợ làm bánh viết đúng chữ lên từng chiếc.
- [ ] **50. Không cho phép mua món bánh đang Tạm hết hàng**
  - *Cách làm*: Xem một món bánh đang ở trạng thái *Tạm hết hàng*.
  - *Kết quả đúng*: Nút mua bị khóa, khách không thể thêm món đã hết vào giỏ.
- [ ] **51. Thay đổi số lượng nhiều món và lời chúc ngay trong Giỏ hàng**
  - *Cách làm*: Bấm vào biểu tượng **Giỏ hàng** -> Đổi số lượng bánh (VD: từ 1 lên 3), sửa lại ô ghi chú lời chúc -> Bấm nút **Cập nhật giỏ bánh**.
  - *Kết quả đúng*: Thành tiền của từng món và tổng số tiền đơn hàng được nhân lại chính xác.
- [ ] **52. Xóa 1 món hoặc Làm trống toàn bộ giỏ hàng**
  - *Cách làm*: Trong Giỏ hàng, bấm nút thùng rác ở 1 món để xóa món đó; hoặc bấm nút **Làm trống giỏ bánh**.
  - *Kết quả đúng*: Món bánh bị xóa khỏi giỏ (hoặc toàn bộ giỏ trở về trống).

### 3.2. Sử dụng & Quản lý Mã giảm giá (Coupons)
- [ ] **53. Nhập mã giảm giá theo Phần trăm (`SWEET10`)**
  - *Cách làm*: Khi đơn bánh có tiền bánh từ 120.000đ trở lên, sang trang **Thanh toán (Checkout)** -> Nhập mã `SWEET10` -> Bấm **Áp dụng**.
  - *Kết quả đúng*: Hệ thống báo áp dụng thành công và trừ 10% tiền bánh (tối đa giảm 35.000đ).
- [ ] **54. Nhập mã giảm giá trừ tiền trực tiếp (`CRUMBO20`)**
  - *Cách làm*: Khi đơn bánh từ 90.000đ trở lên, nhập mã `CRUMBO20` -> Bấm **Áp dụng**.
  - *Kết quả đúng*: Tổng tiền cần thanh toán được trừ thẳng 20.000đ.
- [ ] **55. Thử nhập mã giảm giá khi đơn bánh chưa đủ số tiền tối thiểu**
  - *Cách làm*: Chỉ mua 1 chiếc bánh giá dưới 90.000đ (VD: 45.000đ) rồi nhập mã `CRUMBO20` (yêu cầu đơn từ 90.000đ).
  - *Kết quả đúng*: Hệ thống không trừ tiền và báo rõ đơn hàng chưa đạt giá trị tối thiểu để dùng mã này.
- [ ] **56. Thử nhập mã giảm giá sai, đã hết hạn hoặc hết lượt dùng**
  - *Cách làm*: Nhập một mã không có thật (VD: `GIAM999`) rồi bấm **Áp dụng**.
  - *Kết quả đúng*: Hệ thống báo lỗi mã giảm giá không hợp lệ hoặc đã hết hạn.
- [ ] **57. Quản lý thêm mới, sửa và xóa Mã giảm giá (Dành cho Admin)**
  - *Cách làm*: Đăng nhập Admin -> Vào menu **Mã Giảm Giá (Coupons)**:
    - Điền thông tin tạo 1 mã mới -> Bấm Lưu.
    - Bấm nút **Sửa** (cây bút) ở 1 mã trong bảng -> Đổi số tiền giảm hoặc số lượt dùng -> Bấm Cập nhật.
    - Bấm nút **Xóa** (thùng rác) ở mã không dùng nữa.
  - *Kết quả đúng*: Các thao tác Thêm, Sửa, Xóa mã giảm giá đều cập nhật ngay trên bảng danh sách.

### 3.3. Đặt bánh (Checkout), Tính phí giao hàng, Giờ mở cửa & Gửi Email
- [ ] **58. Chọn nhanh địa chỉ đã lưu hoặc nhập địa chỉ mới khi Thanh toán**
  - *Cách làm*: Tại trang Thanh toán, thử chọn một địa chỉ trong danh sách thả xuống *"Chọn nhanh từ Sổ địa chỉ đã lưu"*; sau đó thử đổi về dòng *"-- Nhập địa chỉ giao bánh mới bên dưới --"*.
  - *Kết quả đúng*: Khi chọn địa chỉ đã lưu, các ô Họ tên, SĐT và Địa chỉ tự động điền đúng thông tin; khi chọn nhập địa chỉ mới, ô Địa chỉ được làm trống để bạn tự điền mới (không tự điền địa chỉ mẫu ảo).
- [ ] **59. Kiểm tra tự động Miễn phí giao hàng cho đơn từ 180.000đ**
  - *Cách làm*:
    - Khi tổng tiền bánh dưới 180.000đ: Xem dòng *Phí giao bánh*.
    - Khi tổng tiền bánh từ 180.000đ trở lên: Xem dòng *Phí giao bánh*.
  - *Kết quả đúng*: Đơn dưới 180.000đ tính phí ship `15.000đ`; đơn từ 180.000đ trở lên tự động hiện **Miễn phí (`0đ`)**.
- [ ] **60. Đặt bánh chọn trả tiền mặt khi nhận hàng (COD)**
  - *Cách làm*: Điền thông tin người nhận, chọn phương thức **Thanh toán tiền mặt (COD)** -> Bấm **Xác nhận đặt bánh ngay**.
  - *Kết quả đúng*: Đặt bánh thành công, hiện trang thông báo mã đơn hàng (VD: `ORD-...`), giỏ hàng trở về trống (`0` món).
- [ ] **61. Đặt bánh chọn Chuyển khoản QR / Ví VNPay**
  - *Cách làm*: Chọn phương thức **Chuyển khoản QR / Ví VNPay** -> Bấm **Xác nhận đặt bánh ngay**.
  - *Kết quả đúng*: Hệ thống tự động chuyển sang màn hình cổng thanh toán VNPay / QR kèm mã đơn và số tiền thanh toán.
- [ ] **62. Kiểm tra tự động chặn đặt bánh khi Tiệm đang đóng cửa**
  - *Cách làm*:
    - Mở trang Admin -> Vào menu **Cấu Hình Giờ Mở Cửa** -> Bật chế độ tạm nghỉ (hoặc chỉnh giờ mở cửa thành khung giờ đã qua) rồi bấm Lưu.
    - Quay sang trang khách hàng, thử bấm **Xác nhận đặt bánh ngay** (hình thức Giao ngay).
  - *Kết quả đúng*: Hệ thống **không cho đặt đơn** và hiện thông báo tiệm bánh hiện đang tạm nghỉ / ngoài khung giờ phục vụ. *(Kiểm tra xong nhớ bật lại trạng thái Mở cửa trong Admin)*.
- [ ] **63. Kiểm tra gửi Email xác nhận đơn hàng cho khách**
  - *Cách làm*: Sau khi đặt thành công 1 đơn hàng khi đang đăng nhập tài khoản có Email.
  - *Kết quả đúng*: Trang Đặt bánh thành công hiện dòng thông báo *"Thư xác nhận đơn hàng đã được gửi tới email: ..."* và nội dung thư xác nhận được ghi nhận đầy đủ trong nhật ký gửi thư (`storage/logs/laravel.log` ở môi trường máy tính cá nhân).

---

## PHẦN 4: THEO DÕI ĐƠN HÀNG, HỦY ĐƠN & XỬ LÝ ĐƠN PHÍA TIỆM BÁNH

### 4.1. Khách hàng theo dõi đơn & Hủy đơn
- [ ] **65. Xem danh sách đơn hàng đã đặt & Lọc theo trạng thái**
  - *Cách làm*: Bấm vào Avatar góc phải -> Chọn **Theo dõi Đơn hàng** -> Bấm thử vào các tab trạng thái (*Chờ xác nhận, Đang làm bánh, Đang giao, Hoàn tất, Đã hủy*).
  - *Kết quả đúng*: Hiển thị đúng các đơn hàng của khách theo từng trạng thái tương ứng.
- [ ] **66. Xem chi tiết tiến trình 7 bước của một đơn hàng**
  - *Cách làm*: Bấm nút **Xem chi tiết** ở một đơn hàng trong danh sách.
  - *Kết quả đúng*: Thấy rõ thanh tiến trình đơn hàng đang ở bước nào, danh sách từng chiếc bánh đã đặt, lời chúc viết trên bánh và thời gian từng bước xử lý.
- [ ] **67. Bảo mật không cho khách này xem trộm đơn hàng của khách khác**
  - *Cách làm*: Đăng nhập bằng tài khoản `khach2@gmail.com`, sau đó gõ địa chỉ đơn hàng số 1 của Khách 1 (`http://localhost:8080/my-orders/1`).
  - *Kết quả đúng*: Hệ thống chặn lại ngay và báo **Không có quyền truy cập (403)**.
- [ ] **68. Khách hàng hủy đơn khi đơn mới đặt (Đang chờ tiệm xác nhận)**
  - *Cách làm*: Mở chi tiết một đơn hàng vừa mới đặt (đang ở bước *Chờ xác nhận*), gõ lý do muốn hủy (VD: *"Đặt nhầm địa chỉ nhận bánh"*) -> Bấm **Hủy đơn hàng**.
  - *Kết quả đúng*: Đơn hàng được chuyển sang trạng thái **Đã hủy**, lưu lại rõ lý do hủy của khách.
- [ ] **69. Thử bấm hủy đơn nhưng không chịu ghi lý do**
  - *Cách làm*: Để trống ô lý do hủy rồi bấm **Hủy đơn hàng**.
  - *Kết quả đúng*: Hệ thống nhắc nhở yêu cầu khách phải nhập lý do hủy đơn.
- [ ] **70. Không cho khách tự ý hủy đơn khi bếp đã xác nhận và đang nướng bánh**
  - *Cách làm*: Mở một đơn hàng đã được tiệm bánh chuyển sang bước *Đã xác nhận*, *Đang làm bánh* hoặc *Đang giao hàng*.
  - *Kết quả đúng*: Nút hủy đơn không còn hiển thị (nếu cố tình gửi lệnh hủy, hệ thống sẽ từ chối vì bếp đã làm bánh).

### 4.2. Quản lý & Điều phối đơn hàng (Dành cho Admin)
- [ ] **71. Tìm kiếm đơn hàng theo Mã đơn hoặc Số điện thoại khách**
  - *Cách làm*: Trong trang Admin, vào menu **Đơn Hàng & Hoàn Tiền** -> Nhập mã đơn `ORD-...` hoặc số điện thoại khách vào ô tìm kiếm.
  - *Kết quả đúng*: Bảng hiện ra ngay đơn hàng cần tìm.
- [ ] **72. Điều phối đơn bánh nhanh trên Bảng tiến độ 4 cột (Kanban)**
  - *Cách làm*: Tại trang **Đơn Hàng & Hoàn Tiền**, bấm nút **Bảng điều phối Kanban** -> Xem 4 cột công việc của bếp (*Chờ xác nhận -> Đang làm bánh -> Sẵn sàng giao -> Đang giao*) và bấm nút chuyển bước ngay trên thẻ đơn.
  - *Kết quả đúng*: Thẻ đơn hàng tự động nhảy sang cột công việc kế tiếp rất trực quan cho bộ phận bếp.
- [ ] **73. Cập nhật từng bước trạng thái đơn hàng trong trang Chi tiết đơn**
  - *Cách làm*: Bấm **Chi tiết** ở 1 đơn hàng -> Chọn chuyển trạng thái lần lượt từ *Chờ xác nhận -> Đã xác nhận -> Đang làm bánh -> Sẵn sàng giao -> Đang giao -> Hoàn tất* kèm ghi chú -> Bấm **Cập nhật**.
  - *Kết quả đúng*: Trạng thái đơn được đổi mới và bên dưới ghi lại đầy đủ nhật ký thời gian ai đã đổi trạng thái lúc mấy giờ.
- [ ] **74. Tự động chuyển thành "Đã thu tiền" khi đơn hàng giao "Hoàn tất"**
  - *Cách làm*: Chuyển trạng thái một đơn hàng trả tiền mặt (COD) sang **Hoàn tất (completed)**.
  - *Kết quả đúng*: Trạng thái thanh toán của đơn tự động chuyển từ *Chưa thanh toán* sang **Đã thanh toán**.
- [ ] **74. Admin hủy đơn hàng khi khách gọi điện báo hủy**
  - *Cách làm*: Trong trang Chi tiết đơn hàng phía Admin (khi đơn chưa hoàn tất), kéo tới khung đỏ **HỦY / TỪ CHỐI ĐƠN HÀNG**, nhập lý do hủy rồi bấm **Xác nhận hủy đơn hàng này**.
  - *Kết quả đúng*: Đơn hàng chuyển ngay sang trạng thái Đã hủy, hiển thị thông báo thành công và lưu lý do hủy rõ ràng trong Nhật ký lịch sử đơn.
- [ ] **76. In Phiếu Bếp & Hóa đơn giao hàng cho Shipper**
  - *Cách làm*: Tại trang chi tiết đơn hàng trong Admin, bấm nút **In Hóa Đơn Bếp & Shipper**.
  - *Kết quả đúng*: Mở ra trang phiếu in gọn đẹp có đầy đủ Mã đơn, Tên & SĐT người nhận, Địa chỉ giao, Danh sách bánh kèm lời chúc viết lên bánh, Số tiền cần thu và nút **In phiếu ngay**.

---

## PHẦN 5: THANH TOÁN VNPAY & HOÀN TIỀN CHO KHÁCH

- [ ] **77. Kiểm tra màn hình cổng thanh toán VNPay**
  - *Cách làm*: Đặt một đơn hàng và chọn thanh toán qua **VNPay**.
  - *Kết quả đúng*: Màn hình hiện giao diện thanh toán VNPay với đúng số tiền của đơn bánh, mã đơn hàng và thông tin thẻ ngân hàng thử nghiệm.
- [ ] **78. Bấm xác nhận Thanh toán VNPay thành công**
  - *Cách làm*: Trên màn hình VNPay, bấm nút **Xác nhận Thanh toán thành công**.
  - *Kết quả đúng*: Hệ thống báo thanh toán thành công, đơn hàng được gắn nhãn **Đã thanh toán (paid)** kèm mã giao dịch ngân hàng `VNP...`.
- [ ] **79. Khách bấm Hủy bỏ tại màn hình VNPay (không thanh toán nữa)**
  - *Cách làm*: Trên màn hình VNPay, bấm nút **Hủy giao dịch**.
  - *Kết quả đúng*: Đơn hàng vẫn giữ trạng thái **Chưa thanh toán** và hiện thông báo giao dịch chưa hoàn tất.
- [ ] **80. Tự động báo "Chờ hoàn tiền" khi đơn hàng Đã trả tiền qua VNPay bị hủy**
  - *Cách làm*: Lấy một đơn hàng đã thanh toán thành công qua VNPay (nhưng tiệm chưa làm bánh), sau đó bấm **Hủy đơn hàng**.
  - *Kết quả đúng*: Đơn hàng chuyển sang *Đã hủy* và trạng thái tiền tự động đổi từ *Đã thanh toán* sang **Chờ hoàn tiền (`refund_pending`)** để nhắc kế toán hoàn lại tiền cho khách.
- [ ] **81. Admin xác nhận Đã hoàn lại tiền cho khách**
  - *Cách làm*: Trong trang Admin, mở chi tiết đơn hàng đang có trạng thái **Chờ hoàn tiền** -> Bấm nút màu xanh **Xác nhận đã hoàn tiền cho khách**.
  - *Kết quả đúng*: Trạng thái thanh toán đổi sang **Đã hoàn tiền (`refunded`)** và ghi nhận thời gian hoàn tiền vào lịch sử đơn.
- [ ] **82. Không cho bấm Hoàn tiền đối với đơn chưa thu tiền**
  - *Cách làm*: Mở một đơn hàng COD khách chưa trả tiền.
  - *Kết quả đúng*: Không hiện nút hoàn tiền (hệ thống chỉ cho phép hoàn tiền với những đơn đã thu tiền trước đó).

---

## PHẦN 6: ĐÁNH GIÁ SAO, BÁO CÁO DOANH THU, XUẤT FILE EXCEL & CÀI ĐẶT TIỆM

### 6.1. Khách đánh giá chất lượng bánh & Admin kiểm duyệt
- [ ] **83. Khách gửi đánh giá 1–5 sao sau khi đã nhận bánh xong**
  - *Cách làm*: Đăng nhập tài khoản khách -> Mở một đơn hàng đã giao **Hoàn tất** -> Chọn món bánh trong đơn, chọn số sao (từ 1 đến 5 sao), viết lời nhận xét -> Bấm **Gửi đánh giá**.
  - *Kết quả đúng*: Báo gửi đánh giá thành công, lời khen và số sao xuất hiện ngay trên trang giới thiệu món bánh đó.
- [ ] **84. Không cho đánh giá khi đơn bánh chưa giao xong**
  - *Cách làm*: Mở xem một đơn hàng đang ở bước *Chờ xác nhận*, *Đang làm bánh* hoặc *Đã hủy*.
  - *Kết quả đúng*: Không hiện khung đánh giá sao (chỉ những khách đã nhận bánh hoàn tất mới được đánh giá).
- [ ] **85. Không cho 1 đơn hàng đánh giá trùng lặp nhiều lần cho cùng 1 món**
  - *Cách làm*: Sau khi đã gửi đánh giá cho món bánh ở bước 83, thử gửi đánh giá thêm lần thứ 2 cho chính món bánh đó trong cùng đơn hàng.
  - *Kết quả đúng*: Hệ thống báo món bánh này đã được bạn đánh giá rồi.
- [ ] **86. Admin Ẩn / Hiện hoặc Xóa các bình luận đánh giá không phù hợp**
  - *Cách làm*: Đăng nhập Admin -> Vào menu **Kiểm Duyệt Đánh Giá** -> Lọc theo số sao, bấm nút **Ẩn / Hiện** hoặc nút **Xóa** ở một dòng đánh giá.
  - *Kết quả đúng*: Khi bấm *Ẩn*, bình luận đó sẽ biến mất khỏi trang bán hàng của khách; bấm *Hiện* sẽ xuất hiện trở lại; bấm *Xóa* sẽ xóa hẳn bình luận.

### 6.2. Bảng thống kê doanh thu (Dashboard) & Xuất file báo cáo Excel
- [ ] **87. Xem bảng tổng hợp doanh thu và biểu đồ bán hàng**
  - *Cách làm*: Đăng nhập Admin -> Vào menu **Tổng Quan Doanh Thu** (trang đầu tiên của Admin).
  - *Kết quả đúng*: Hiển thị rõ ràng Tổng doanh thu, Tổng số đơn, Số đơn đang chờ xử lý, Biểu đồ doanh thu 7 ngày gần nhất và Top 5 món bánh bán chạy nhất tiệm.
- [ ] **88. Xem doanh thu theo khoảng ngày tự chọn**
  - *Cách làm*: Trên trang **Tổng Quan Doanh Thu**, chọn *Từ ngày* và *Đến ngày* rồi bấm **Lọc thống kê**.
  - *Kết quả đúng*: Các con số doanh thu và danh sách đơn hàng tự động tính lại đúng trong những ngày vừa chọn.
- [ ] **89. Tải file báo cáo doanh thu về máy để mở bằng Excel**
  - *Cách làm*: Trên trang **Tổng Quan Doanh Thu**, bấm nút **Xuất báo cáo CSV**.
  - *Kết quả đúng*: Trình duyệt tải về máy tính 1 file bảng tính báo cáo doanh thu, mở lên bằng phần mềm Excel hiển thị tiếng Việt rõ ràng, đầy đủ Mã đơn, Tên khách, Số điện thoại, Tổng tiền và Ngày đặt.

### 6.3. Cài đặt Giờ mở cửa, Phí giao hàng & Thông báo tiệm bánh
- [ ] **90. Thay đổi Giờ mở cửa, Phí ship và Thông báo của tiệm**
  - *Cách làm*: Trong trang Admin, vào menu **Cấu Hình Giờ Mở Cửa** -> Đổi thử khung giờ mở cửa/đóng cửa, phí ship mặc định hoặc hạn mức miễn phí ship -> Bấm **Lưu cấu hình**.
  - *Kết quả đúng*: Hệ thống lưu thành công và dòng thông báo giờ mở cửa của bếp ở góc trên trang web cập nhật ngay theo giờ mới.

---

## PHẦN 7: KIỂM TRA GIAO DIỆN & ĐỘ TIỆN DỤNG

- [ ] **91. Đóng / Mở thanh menu dọc bên trái ở trang Admin**
  - *Cách làm*: Khi đang ở trang Admin, bấm vào nút thu gọn/mở rộng (biểu tượng 3 gạch ngang) ở góc trái phía trên màn hình.
  - *Kết quả đúng*: Thanh menu bên trái thu gọn vào hoặc mở ra mượt mà, bảng nội dung bên phải tự động mở rộng ra toàn màn hình; khi chuyển sang trang khác hoặc tải lại trang vẫn nhớ đúng trạng thái đóng/mở vừa chọn.
- [ ] **92. Kiểm tra màu sắc thanh menu bên trái trang Admin (Không có thanh cuộn thừa)**
  - *Cách làm*: Quan sát thanh menu dọc bên trái ở trang Admin.
  - *Kết quả đúng*: Thanh menu có tông màu kem sáng ấm áp, chữ rõ nét, mục đang chọn nổi bật màu đỏ rượu và **không bị xuất hiện thanh cuộn dọc** ở mép phải.
- [ ] **93. Kiểm tra các bảng danh sách trong trang Admin gọn gàng, chuyên nghiệp**
  - *Cách làm*: Mở lần lượt các bảng Danh sách sản phẩm, Đơn hàng, Danh mục, Mã giảm giá, Đánh giá, Khách hàng.
  - *Kết quả đúng*: Cỡ chữ vừa vặn như các phần mềm quản lý chuyên nghiệp (không bị phóng quá to), hình ảnh bánh thu nhỏ vuông vắn, các dòng bảng đều và gọn.
- [ ] **94. Kiểm tra thanh menu trên cùng của trang Khách hàng tinh gọn**
  - *Cách làm*: Mở trang chủ hoặc trang thực đơn của khách hàng.
  - *Kết quả đúng*: Ở giữa thanh menu chỉ để 2 mục chính (`Bread & Home` và `Pastry Menu`); toàn bộ các mục cá nhân được cất gọn vào nút **Avatar tròn** ở góc phải khi đăng nhập; thanh chọn nhanh *"Xem nhanh 18 Giao diện"* ở góc dưới màn hình đã được gỡ bỏ hoàn toàn.
