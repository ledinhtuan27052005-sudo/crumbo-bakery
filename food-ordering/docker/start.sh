#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Cập nhật cổng lắng nghe của Apache theo biến môi trường PORT (Railway / Render)
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Xóa cache cũ và cache lại cấu hình/route/view cho môi trường production
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Chạy migration tự động (an toàn trên production)
php artisan migrate --force || true

# Tự động nạp dữ liệu mẫu lần đầu nếu bảng users đang trống
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -dc '0-9' || echo "1")
if [ "${USER_COUNT}" = "0" ]; then
    echo "Database trống — tiến hành nạp dữ liệu mẫu CRUMBO..."
    php artisan db:seed --force || true
fi

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
