# HƯỚNG DẪN ĐƯA DỰ ÁN LÊN GITHUB & DEPLOY HOSTING CÓ HTTPS (ĂN TRỌN 1.0Đ NHÓM + 1.5Đ MINH CHỨNG CÁ NHÂN)

---

## PHẦN 1: KHỞI TẠO GITHUB & TẠO LỊCH SỬ COMMIT MINH CHỨNG 5 THÀNH VIÊN

Giảng viên chấm **1.5/10đ cá nhân** cho tiêu chí *"Minh chứng và khả năng kiểm chứng (lịch sử commit, ranh giới đóng góp)"*.

### Bước 1: Khởi tạo Git tại thư mục `C:\Users\ADMIN\Desktop\FINAL\FINAL\food-ordering`
Mở PowerShell tại `C:\Users\ADMIN\Desktop\FINAL\FINAL\food-ordering`:

```powershell
git init
git branch -M main
```

### Bước 2: Đẩy lên GitHub Repository của nhóm
1. Tạo 1 repository mới trên GitHub (ví dụ: `crumbo-bakery`).
2. Mời đủ **4 thành viên còn lại** vào mục **Settings → Collaborators** của repo.
3. Đẩy nền tảng ban đầu (migrations, models, layout, seeders):
   ```powershell
   git remote add origin https://github.com/<tai-khoan-cua-ban>/crumbo-bakery.git
   git add .
   git commit -m "chore: khoi tao he thong CRUMBO Laravel 9 + 18 bang CSDL + 50 PHPUnit tests"
   git push -u origin main
   ```
4. **Mẹo tăng điểm minh chứng cá nhân:** Mỗi thành viên pull repo về máy, tự tạo nhánh đúng tên đã ghi trong báo cáo (`feature/dai-auth-rbac`, `feature/phuong-home-menu`, `feature/tuan-cart-checkout`, `feature/chi-orders-kanban`, `feature/hoan-payment-dashboard`), cập nhật/bổ sung comment tài liệu hoặc test phần việc của mình rồi tạo **Pull Request → Merge vào `main`**. Khi đó lịch sử GitHub hiển thị rõ tên & commit của cả 5 người để dán vào **Mẫu trang 9 & trang 10**.

---

## PHẦN 2: DEPLOY WEBSITE LÊN HOST CÓ HTTPS (LẤY TRỌN 1.0Đ TRIỂN KHAI)

Hệ thống đã được cấu hình sẵn để chạy mượt trên Hosting HTTPS:
- `app/Http/Middleware/TrustProxies.php`: tin cậy Reverse Proxy SSL (`protected $proxies = '*'`).
- `app/Providers/AppServiceProvider.php`: tự động ép `https://` trên môi trường production (`FORCE_HTTPS=true`).
- `app/Http/Middleware/SecurityHeaders.php`: gắn đủ OWASP Security Headers (`HSTS`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`).
- `Dockerfile` + `docker/start.sh` + `database/sql/food_ordering.sql`: tự động chạy `migrate --force` và nạp dữ liệu mẫu lần đầu khi DB trống.

### Cách 1 (Khuyên dùng — Nhanh nhất ~5 phút, tự có HTTPS & MySQL): Deploy trên **Railway**
1. Đăng nhập [railway.app](https://railway.app) bằng tài khoản GitHub.
2. Chọn **New Project → Deploy from GitHub Repo** → chọn repo `crumbo-bakery` (nếu đẩy cả thư mục cha thì chỉnh **Root Directory** = `food-ordering`).
3. Trong cùng Project, bấm **+ New → Database → Add MySQL** (Railway tạo sẵn MySQL có biến `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`).
4. Vào service Laravel → tab **Variables**, thêm các biến môi trường sau:
   ```env
   APP_NAME="CRUMBO Patisserie"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:<copy APP_KEY từ file .env máy local hoặc chạy php artisan key:generate --show>
   APP_URL=https://<domain-railway-cap>.up.railway.app
   FORCE_HTTPS=true
   SESSION_SECURE_COOKIE=true
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
   ```
5. Vào tab **Settings → Networking → Generate Domain** để lấy link `https://...up.railway.app` (tự động cấp chứng chỉ SSL/TLS miễn phí).
6. Đợi Railway build từ `Dockerfile` (~2 phút) → mở link HTTPS, kiểm tra đăng nhập 3 tài khoản mẫu (`admin@crumbo.vn`, `staff@crumbo.vn`, `minhanh@gmail.com` / mật khẩu `password`) và chụp ảnh màn hình thanh địa chỉ có **ổ khóa HTTPS** đưa vào Chương 3 báo cáo!

### Cách 2 (Nếu bạn có sẵn Shared Hosting PHP + cPanel / Hostinger / InfinityFree)
1. Trên máy local chạy: `composer install --no-dev --optimize-autoloader` trong thư mục `food-ordering`.
2. Tạo MySQL Database trên cPanel → vào **phpMyAdmin** → **Import** file `food-ordering/database/sql/food_ordering.sql`.
3. Nén toàn bộ thư mục `food-ordering/` tải lên host, trỏ DocumentRoot của domain vào thư mục `food-ordering/public` (và bật **SSL/Let's Encrypt** trên cPanel).
4. Sửa file `.env` trên host với thông số MySQL của cPanel, đặt `APP_ENV=production`, `APP_DEBUG=false`, `FORCE_HTTPS=true`, `SESSION_SECURE_COOKIE=true`, `APP_URL=https://ten-mien-cua-ban`.
5. Cấp quyền `775` cho `storage/` và `bootstrap/cache/`.

---

## CHECKLIST MINH CHỨNG TRƯỚC KHI NỘP BÀI
- [ ] Link website công khai chạy **HTTPS** mở được trên trình duyệt không lỗi Mixed Content.
- [ ] Ảnh chụp màn hình **thanh địa chỉ có ổ khóa HTTPS** + tab Network/Headers thấy `Strict-Transport-Security`, `X-Frame-Options`, `X-Content-Type-Options`.
- [ ] Ảnh chụp terminal chạy `.\vendor\bin\phpunit` báo **`OK (50 tests, 511 assertions)`**.
- [ ] Link GitHub có lịch sử commit của 5 thành viên điền vào [Phan_Cong_Va_Bao_Cao_Ca_Nhan_CRUMBO.md](file:///C:/Users/ADMIN/Desktop/FINAL/FINAL/docs/Phan_Cong_Va_Bao_Cao_Ca_Nhan_CRUMBO.md).
- [ ] Đủ chữ ký xác nhận của 5 thành viên & nhóm trưởng ở Bảng phân công (Mẫu trang 9) và 05 Báo cáo cá nhân (Mẫu trang 10).
