<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CRUMBO — Artisan Bread & Pastries Made With Pure Love')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/crumbo.css') }}?v={{ filemtime(public_path('css/crumbo.css')) }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.navigation')

    <main class="crumbo-wide-container py-3 py-lg-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <!-- =================================================================
         PHẦN 7: FOOTER 4 CỘT CHUYÊN NGHIỆP (CHÂN TRANG TIỆM BÁNH CRUMBO)
         ================================================================= -->
    <footer class="crumbo-footer">
        <div class="crumbo-wide-container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <!-- Cột 1: Thương hiệu & Mạng xã hội -->
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <a href="{{ url('/') }}" class="crumbo-logo text-white fs-3">CRUMBO</a>
                        <span class="badge rounded-pill" style="background:var(--crumbo-yellow);color:#26140c;font-weight:800;">ARTISAN PATISSERIE</span>
                    </div>
                    <p class="small text-white-50 mb-3" style="max-width: 380px;">
                        Tiệm bánh kem Entremet Pháp, bánh cắt miếng, giỏ bánh quế trái cây tươi và sô-cô-la Bỉ thủ công nướng mới mỗi sáng từ 07:30.
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <a href="https://facebook.com" target="_blank" class="footer-social-btn" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="https://instagram.com" target="_blank" class="footer-social-btn" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank" class="footer-social-btn" title="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="https://youtube.com" target="_blank" class="footer-social-btn" title="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- Cột 2: Danh mục bánh ngọt -->
                <div class="col-sm-6 col-lg-3">
                    <h6 class="crumbo-display text-warning fs-6 mb-3">DANH MỤC BÁNH NGỌT</h6>
                    <div class="d-flex flex-column">
                        <a href="{{ url('/menu?category=banh-sinh-nhat') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Bánh Sinh Nhật Nguyên Chiếc</a>
                        <a href="{{ url('/menu?category=banh-cat-mieng') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Bánh Cắt Miếng (Slice Cake)</a>
                        <a href="{{ url('/menu?category=banh-tart') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Bánh Tart &amp; Giỏ Quế Kem</a>
                        <a href="{{ url('/menu?category=banh-tren-dia') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Bánh Thưởng Thức Trên Nĩa</a>
                        <a href="{{ url('/menu?category=banh-dac-biet') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Bánh Ngàn Lớp &amp; Parfait</a>
                    </div>
                </div>

                <!-- Cột 3: Hỗ trợ đặt bánh & Chính sách -->
                <div class="col-sm-6 col-lg-2">
                    <h6 class="crumbo-display text-warning fs-6 mb-3">HỖ TRỢ KHÁCH HÀNG</h6>
                    <div class="d-flex flex-column">
                        <a href="{{ url('/menu') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Đặt bánh trực tuyến</a>
                        <a href="{{ url('/my-orders') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Tra cứu tiến độ đơn</a>
                        <a href="{{ url('/cart') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Giỏ bánh &amp; Mã giảm giá</a>
                        <a href="{{ url('/profile') }}" class="crumbo-footer-link"><i class="bi bi-chevron-right small"></i> Sổ địa chỉ nhận bánh</a>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ url('/admin/dashboard') }}" class="crumbo-footer-link text-warning"><i class="bi bi-chevron-right small"></i> Cổng Quản trị Admin</a>
                        @endif
                    </div>
                </div>

                <!-- Cột 4: Thông tin liên hệ & Thanh toán -->
                @php
                    $footerOpenTime = \App\Models\StoreSetting::getValue('open_time', '07:30');
                    $footerCloseTime = \App\Models\StoreSetting::getValue('close_time', '22:00');
                    $footerPhone = \App\Models\StoreSetting::getValue('store_phone', '0901.234.567');
                    $footerAddress = \App\Models\StoreSetting::getValue('store_address', 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội');
                @endphp
                <div class="col-lg-3">
                    <h6 class="crumbo-display text-warning fs-6 mb-3">CỬA HÀNG &amp; LIÊN HỆ</h6>
                    <ul class="list-unstyled small text-white-50 mb-3">
                        <li class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> {{ $footerAddress }}</li>
                        <li class="mb-2"><i class="bi bi-telephone-fill text-warning me-2"></i> Hotline đặt bánh: <strong class="text-white">{{ $footerPhone }}</strong></li>
                        <li class="mb-2"><i class="bi bi-clock-fill text-warning me-2"></i> Giờ mở cửa: <strong class="text-white">{{ $footerOpenTime }} – {{ $footerCloseTime }}</strong> (Hàng ngày)</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge bg-light text-dark"><i class="bi bi-cash-coin me-1"></i>COD Tiền mặt</span>
                        <span class="badge bg-primary text-white"><i class="bi bi-qr-code-scan me-1"></i>VNPay QR</span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 pt-3 small text-white-50">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-white">CRUMBO Artisan Patisserie &amp; Bakery</strong> — Hệ thống Hỗ trợ Đặt món và Quản lý Đơn hàng.
                </div>
                <div>
                    Thiết kế chuẩn 3D Artisan UI • Giao bánh lạnh 45 phút nội thành Hà Nội
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const targets = document.querySelectorAll('.crumbo-product-card');
        if ('IntersectionObserver' in window && targets.length > 0) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.01 });
            targets.forEach((el, idx) => {
                el.classList.add('reveal-on-scroll');
                el.style.transitionDelay = ((idx % 4) * 0.05) + 's';
                observer.observe(el);
            });
        }

        // Chặn nhập số âm tại tất cả ô số lượng và số tiền (>= 0)
        const sanitizeNonNegative = (input) => {
            if (!input || input.type !== 'number') return;
            const rawMin = input.getAttribute('min');
            const minVal = rawMin !== null && rawMin !== '' && !isNaN(Number(rawMin)) ? Math.max(0, Number(rawMin)) : 0;
            if (input.value === '') return;
            const num = Number(input.value);
            if (isNaN(num) || num < 0) {
                input.value = minVal;
            }
        };
        document.addEventListener('keydown', function (e) {
            if (e.target && e.target.matches('input[type="number"]')) {
                if (['-', '+', 'e', 'E'].includes(e.key)) {
                    e.preventDefault();
                }
            }
        });
        document.addEventListener('input', function (e) {
            if (e.target && e.target.matches('input[type="number"]')) {
                sanitizeNonNegative(e.target);
            }
        });
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches('input[type="number"]')) {
                sanitizeNonNegative(e.target);
            }
        });
    });
    </script>
</body>
</html>
