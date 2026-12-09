# CRUMBO Patisserie — Hệ thống Đặt Bánh & Quản lý Đơn hàng Trực tuyến

Website đặt bánh ngọt thủ công và điều phối bếp trực tuyến xây dựng bằng **PHP 8.2 · Laravel 9 MVC · Bootstrap 5 · MySQL 8 (18 bảng)**.

- **Địa chỉ triển khai HTTPS (Live):** https://crumbo-web-production.up.railway.app
- **Hồ sơ phân công & báo cáo cá nhân:** [docs/Phan_Cong_Va_Bao_Cao_Ca_Nhan_CRUMBO.md](docs/Phan_Cong_Va_Bao_Cao_Ca_Nhan_CRUMBO.md)
- **Phiếu đánh giá mức độ hoàn thành công việc (PDF):** [docs/Phieu_Danh_Gia_Hoan_Thanh_Cong_Viec_Nhom_01.pdf](docs/Phieu_Danh_Gia_Hoan_Thanh_Cong_Viec_Nhom_01.pdf)
- **Lược đồ & dữ liệu mẫu CSDL (18 bảng):** `database/food_ordering.sql`

## Cấu trúc thư mục
- `food-ordering/` — Mã nguồn chính Laravel 9 (18 Controllers, 17 Models, 3 Middleware RBAC/Bảo mật, 55 PHPUnit tests, `Dockerfile` + `docker/start.sh`).
- `database/` — File SQL chuẩn 18 bảng (`food_ordering.sql`).
- `docs/` — Hồ sơ phân công, báo cáo cá nhân (`Phan_Cong_Va_Bao_Cao_Ca_Nhan_CRUMBO.md`) và phiếu đánh giá hoàn thành công việc (`Phieu_Danh_Gia_Hoan_Thanh_Cong_Viec_Nhom_01.pdf`).

## Tính năng cốt lõi
- **Phân quyền 3 vai trò (RBAC):** `customer` (Khách hàng), `staff` (Nhân viên bếp — Kanban, Đơn hàng, In hóa đơn, Tồn kho), `admin` (Chủ tiệm — Toàn quyền, Dashboard/CSV, Hoàn tiền, Nhân sự, Coupon, Cấu hình) + `Guest`.
- **Giao dịch an toàn:** `DB::transaction()` kết hợp **Snapshot Pattern** (`order_items`, `order_item_options`), tái kiểm tra tồn kho (`available`) & mã giảm giá (`coupon_usages`).
- **Quy trình 7 trạng thái & Kanban bếp 4 cột:** Chống đi lùi trạng thái, tự động hoàn lượt & xóa `coupon_usages` khi hủy, kích hoạt `refund_pending` cho đơn đã thanh toán.
- **Bảo mật & Responsive:** HTTPS/HSTS, OWASP Security Headers (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`), Bcrypt, CSRF, chống IDOR & CSV Formula Injection, thích nghi đầy đủ Desktop / Tablet / Mobile.

## Tài khoản mẫu (Mật khẩu chung: `password`)
| Vai trò | Email | Trạng thái |
|---|---|---|
| Quản trị viên (Admin) | `admin@crumbo.vn` | Hoạt động |
| Nhân viên bếp (Staff) | `staff@crumbo.vn` | Hoạt động |
| Khách hàng 1 | `minhanh@gmail.com` | Hoạt động (có đơn mẫu) |
| Khách hàng 2 | `baongoc@gmail.com` | Hoạt động |
| Khách hàng bị khóa | `hoangnam@gmail.com` | Bị khóa (test bảo mật) |

## Chạy kiểm thử tự động (PHPUnit)
```bash
cd food-ordering
./vendor/bin/phpunit
# Kết quả: OK (55 tests, 537 assertions)
```
