<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản Trị Tiệm Bánh — Hệ Thống Quản Trị CRUMBO')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/crumbo.css') }}?v={{ filemtime(public_path('css/crumbo.css')) }}" rel="stylesheet">
    <style>
        /* =====================================================================
           ADMIN PORTAL PROFESSIONAL UI — SIDEBAR ĐÓNG/MỞ & BẢNG GỌN GÀNG
           ===================================================================== */
        .crumbo-admin-layout {
            display: flex !important;
            min-height: 100vh !important;
            background: #f5f2ee !important;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        }

        /* 1. Thanh Sidebar Trắng Kem Sáng có thể Đóng / Mở (256px <-> 72px) */
        .crumbo-admin-sidebar {
            width: 256px !important;
            flex-shrink: 0 !important;
            background: #ffffff !important;
            color: #2d1810 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            position: sticky !important;
            top: 0 !important;
            height: 100vh !important;
            padding: 0.95rem 0.85rem !important;
            border-right: 1px solid #e5dcd2 !important;
            box-shadow: 4px 0 20px rgba(38, 20, 12, 0.03) !important;
            overflow: hidden !important;
            z-index: 1040 !important;
            transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1), padding 0.24s ease !important;
        }
        .crumbo-admin-sidebar-brand {
            padding: 0.15rem 0.35rem 0.75rem !important;
            border-bottom: 1px solid #ede5dc !important;
            margin-bottom: 0.5rem !important;
        }
        .crumbo-sidebar-toggle-btn {
            width: 32px !important;
            height: 32px !important;
            border-radius: 8px !important;
            border: 1px solid #e2d6ca !important;
            background: #faf6f2 !important;
            color: #4a2c1d !important;
            display: inline-flex;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.18s ease !important;
            flex-shrink: 0 !important;
        }
        .crumbo-sidebar-toggle-btn:hover {
            background: #561c18 !important;
            color: #ffffff !important;
            border-color: #561c18 !important;
        }
        .crumbo-admin-sidebar-nav {
            flex-grow: 1 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
        }
        .crumbo-admin-sidebar-nav::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .crumbo-admin-nav-group {
            font-size: 0.64rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.06em !important;
            color: #8c7667 !important;
            padding: 0.45rem 0.6rem 0.18rem !important;
            white-space: nowrap !important;
            transition: opacity 0.18s ease !important;
        }
        .crumbo-admin-nav-link {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 0.44rem 0.65rem !important;
            border-radius: 10px !important;
            color: #3d281e !important;
            text-decoration: none !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
            transition: all 0.16s ease !important;
        }
        .crumbo-admin-nav-link:hover {
            background: #f6efe8 !important;
            color: #561c18 !important;
        }
        .crumbo-admin-nav-link.active {
            background: #561c18 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(86, 28, 24, 0.18) !important;
        }
        .crumbo-admin-nav-icon {
            width: 30px !important;
            height: 30px !important;
            border-radius: 8px !important;
            background: #f6efe8 !important;
            color: #6e422b !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 0.88rem !important;
            flex-shrink: 0 !important;
            transition: all 0.16s ease !important;
        }
        .crumbo-admin-nav-link:hover .crumbo-admin-nav-icon {
            background: #eadbcf !important;
            color: #561c18 !important;
        }
        .crumbo-admin-nav-link.active .crumbo-admin-nav-icon {
            background: rgba(255, 255, 255, 0.16) !important;
            color: #ffe347 !important;
        }
        .crumbo-admin-sidebar-footer {
            padding-top: 0.65rem !important;
            border-top: 1px solid #ede5dc !important;
            margin-top: 0.4rem !important;
        }

        /* Trạng thái Thu gọn Sidebar (Collapsed Mode trên Desktop) */
        @media (min-width: 992px) {
            .crumbo-admin-layout.sidebar-collapsed .crumbo-admin-sidebar {
                width: 72px !important;
                padding: 0.95rem 0.55rem !important;
            }
            .crumbo-admin-layout.sidebar-collapsed .sidebar-hide-on-collapse {
                display: none !important;
            }
            .crumbo-admin-layout.sidebar-collapsed .crumbo-admin-nav-group {
                display: none !important;
            }
            .crumbo-admin-layout.sidebar-collapsed .crumbo-admin-nav-link {
                justify-content: center !important;
                padding: 0.45rem !important;
            }
            .crumbo-admin-layout.sidebar-collapsed .crumbo-admin-sidebar-brand > div:first-child {
                justify-content: center !important;
            }
            .crumbo-admin-layout.sidebar-collapsed #sidebarToggleIcon {
                transform: rotate(180deg);
            }
        }

        /* Trạng thái Mobile (< 992px): Sidebar dạng Off-Canvas Drawer để không ép vỡ nội dung */
        .crumbo-admin-mobile-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(38, 20, 12, 0.45);
            z-index: 1190;
        }
        .crumbo-admin-mobile-backdrop.show {
            display: block;
        }
        @media (max-width: 991.98px) {
            .crumbo-admin-sidebar {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                bottom: 0 !important;
                width: 260px !important;
                transform: translateX(-105%) !important;
                transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1) !important;
                z-index: 1200 !important;
            }
            .crumbo-admin-sidebar.show-mobile {
                transform: translateX(0) !important;
                box-shadow: 8px 0 32px rgba(38, 20, 12, 0.25) !important;
            }
            .crumbo-admin-main {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0.75rem 0.7rem 2rem !important;
            }
            .crumbo-admin-topbar {
                padding: 0.55rem 0.75rem !important;
                margin-bottom: 0.9rem !important;
                gap: 0.5rem !important;
            }
            .crumbo-admin-main h1.crumbo-display {
                font-size: 0.9rem !important;
            }
            .crumbo-admin-main .crumbo-section-card,
            .crumbo-admin-main .bento-dash-card {
                padding: 0.9rem 0.85rem !important;
            }
        }
        @media (max-width: 575.98px) {
            .crumbo-admin-main .table-responsive {
                margin-left: -0.25rem;
                margin-right: -0.25rem;
                padding-bottom: 0.25rem;
            }
            .crumbo-admin-main .table thead th,
            .crumbo-admin-main .table tbody td {
                padding: 0.42rem 0.4rem !important;
                font-size: 0.76rem !important;
            }
        }

        /* 2. Vùng nội dung chính & Tinh chỉnh Bảng / Font chữ Chuyên nghiệp Gọn gàng */
        .crumbo-admin-main {
            flex-grow: 1 !important;
            min-width: 0 !important;
            padding: 1.1rem 1.35rem 2.5rem !important;
        }
        .crumbo-admin-topbar {
            position: relative !important;
            z-index: 1090 !important;
            background: #ffffff !important;
            border: 1px solid #e5dcd2 !important;
            border-radius: 14px !important;
            padding: 0.6rem 1.1rem !important;
            margin-bottom: 1.15rem !important;
            box-shadow: 0 2px 10px rgba(38, 20, 12, 0.03) !important;
        }

        /* Đưa font chữ tiêu đề & thẻ trong Admin về kiểu chữ bình thường, hiện đại, gọn gàng */
        .crumbo-admin-main .crumbo-display {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            font-weight: 700 !important;
            letter-spacing: -0.01em !important;
            text-transform: none !important;
            color: #1f140e !important;
        }
        .crumbo-admin-main .bento-theme-espresso .crumbo-display,
        .crumbo-admin-main .bento-revenue-value {
            color: #ffffff !important;
        }
        .crumbo-admin-main h1.crumbo-display {
            font-size: 1.02rem !important;
        }
        .crumbo-admin-main h2.crumbo-display,
        .crumbo-admin-main .crumbo-display.fs-3 {
            font-size: 1.18rem !important;
        }
        .crumbo-admin-main h3.crumbo-display,
        .crumbo-admin-main .crumbo-display.fs-4 {
            font-size: 1.05rem !important;
        }
        .crumbo-admin-main h4.crumbo-display,
        .crumbo-admin-main .crumbo-display.fs-5 {
            font-size: 0.95rem !important;
        }
        .crumbo-admin-main h5.crumbo-display,
        .crumbo-admin-main .crumbo-display.fs-6 {
            font-size: 0.86rem !important;
        }

        /* Khung Card trong Admin gọn phẳng, bo góc vừa phải (14px thay vì 44px) */
        .crumbo-admin-main .crumbo-section-card,
        .crumbo-admin-main .bento-dash-card {
            border-radius: 14px !important;
            padding: 1.1rem 1.25rem !important;
            border: 1px solid #e6ddd3 !important;
            box-shadow: 0 2px 12px rgba(38, 20, 12, 0.03) !important;
        }

        /* Bảng dữ liệu (Table) chuẩn SaaS chuyên nghiệp: Chữ vừa vặn, dòng gọn gàng */
        .crumbo-admin-main .table {
            margin-bottom: 0 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 0.82rem !important;
            color: #2b1d16 !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }
        .crumbo-admin-main .table thead th {
            background: #f9f5f0 !important;
            color: #6b5a4e !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.03em !important;
            padding: 0.5rem 0.55rem !important;
            border-top: 1px solid #eae0d5 !important;
            border-bottom: 1.5px solid #e2d5c7 !important;
            white-space: nowrap !important;
        }
        .crumbo-admin-main .table thead th:first-child {
            border-top-left-radius: 10px !important;
        }
        .crumbo-admin-main .table thead th:last-child {
            border-top-right-radius: 10px !important;
        }
        .crumbo-admin-main .table tbody td {
            padding: 0.48rem 0.55rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #f0e8df !important;
            font-size: 0.81rem !important;
            font-weight: 500 !important;
            line-height: 1.36 !important;
            color: #2b1d16 !important;
        }
        .crumbo-admin-main .table tbody tr:last-child td {
            border-bottom: none !important;
        }
        .crumbo-admin-main .table tbody tr:hover td {
            background-color: #fcf9f5 !important;
        }
        .crumbo-admin-main .table.table-compact thead th,
        .crumbo-admin-main .table.table-compact tbody td {
            padding: 0.42rem 0.32rem !important;
            font-size: 0.74rem !important;
        }
        /* Thu gọn các phần tử bên trong bảng Admin */
        .crumbo-admin-main .table .fw-bold {
            font-weight: 600 !important;
            color: #1f140e !important;
        }
        .crumbo-admin-main .table .badge {
            font-size: 0.71rem !important;
            font-weight: 600 !important;
            padding: 0.28em 0.65em !important;
            border-radius: 6px !important;
        }
        .crumbo-admin-main .table .btn-sm {
            font-size: 0.74rem !important;
            font-weight: 600 !important;
            padding: 0.22rem 0.6rem !important;
            border-radius: 8px !important;
        }
        .crumbo-admin-main .table .form-select-sm {
            font-size: 0.76rem !important;
            font-weight: 600 !important;
            padding: 0.24rem 1.75rem 0.24rem 0.6rem !important;
            border-radius: 8px !important;
            height: auto !important;
        }
        /* Input & Button trong Admin gọn gàng hơn */
        .crumbo-admin-main .form-control {
            font-size: 0.83rem !important;
            padding: 0.45rem 0.75rem !important;
            border-radius: 10px !important;
        }
        .crumbo-admin-main .form-select {
            font-size: 0.83rem !important;
            padding: 0.45rem 2.15rem 0.45rem 0.75rem !important;
            border-radius: 10px !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-position: right 0.65rem center !important;
            background-repeat: no-repeat !important;
            background-size: 14px 10px !important;
        }
        .crumbo-admin-main select.form-select::picker-icon,
        .crumbo-admin-main select::picker-icon {
            display: none !important;
            content: none !important;
        }
        .crumbo-admin-main .btn-crumbo-caramel,
        .crumbo-admin-main .btn-crumbo-dark,
        .crumbo-admin-main .btn-crumbo-outline {
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            text-transform: none !important;
            letter-spacing: 0 !important;
            padding: 0.42rem 0.9rem !important;
            border-radius: 10px !important;
        }
    </style>
</head>
<body>
    <div class="crumbo-admin-mobile-backdrop d-lg-none" id="crumboAdminMobileBackdrop" onclick="toggleAdminSidebar()"></div>
    <div class="crumbo-admin-layout" id="crumboAdminLayout">
        <!-- =============================================================
             THANH SIDEBAR QUẢN TRỊ BÊN TRÁI (CÓ THỂ ĐÓNG / MỞ)
             ============================================================= -->
        @php
            $adminOpenTime = \App\Models\StoreSetting::getValue('open_time', '07:30');
            $adminCloseTime = \App\Models\StoreSetting::getValue('close_time', '22:00');
            $adminIsClosed = \App\Models\StoreSetting::getValue('is_temporarily_closed', '0') === '1';
            $isAdminOnly = auth()->check() && auth()->user()->isAdmin();
        @endphp
        <aside id="crumboAdminSidebar" class="crumbo-admin-sidebar d-print-none">
            <div class="crumbo-admin-sidebar-brand">
                <div class="d-flex align-items-center justify-content-between gap-1">
                    <a href="{{ $isAdminOnly ? url('/admin/dashboard') : url('/admin/orders/kanban') }}" class="crumbo-logo fs-4 sidebar-hide-on-collapse" style="color:#561c18;">CRUMBO</a>
                    @if($isAdminOnly)
                        <span class="badge rounded-pill sidebar-hide-on-collapse" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-weight:700;font-size:0.64rem;">
                            QUẢN TRỊ
                        </span>
                    @else
                        <span class="badge rounded-pill sidebar-hide-on-collapse" style="background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe;font-weight:700;font-size:0.64rem;">
                            NHÂN VIÊN
                        </span>
                    @endif
                    <button type="button" onclick="toggleAdminSidebar()" class="crumbo-sidebar-toggle-btn d-none d-lg-inline-flex" title="Thu gọn / Mở rộng thanh điều hướng">
                        <i class="bi bi-chevron-bar-left" id="sidebarToggleIcon"></i>
                    </button>
                    <button type="button" onclick="toggleAdminSidebar()" class="crumbo-sidebar-toggle-btn d-inline-flex d-lg-none" title="Đóng menu">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="mt-2 sidebar-hide-on-collapse">
                    @php
                        $adminNowHi = now()->format('H:i');
                        $adminOutsideHours = ($adminNowHi < $adminOpenTime || $adminNowHi > $adminCloseTime);
                    @endphp
                    @if($adminIsClosed)
                        <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;font-size:0.66rem;font-weight:600;">
                            <i class="bi bi-pause-circle-fill"></i> Đang tạm ngưng nhận đơn
                        </span>
                    @elseif($adminOutsideHours)
                        <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:0.66rem;font-weight:600;">
                            <i class="bi bi-moon-stars-fill"></i> Ngoài giờ: {{ $adminOpenTime }} - {{ $adminCloseTime }}
                        </span>
                    @else
                        <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;font-size:0.66rem;font-weight:600;">
                            <i class="bi bi-broadcast"></i> Bếp mở cửa: {{ $adminOpenTime }} - {{ $adminCloseTime }}
                        </span>
                    @endif
                </div>
            </div>

            <nav class="crumbo-admin-sidebar-nav">
                <div class="crumbo-admin-nav-group">{{ $isAdminOnly ? 'Tổng quan & Điều phối bếp' : 'Vận hành Bếp & Đơn hàng' }}</div>
                @if($isAdminOnly)
                    <a href="{{ url('/admin/dashboard') }}" class="crumbo-admin-nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" title="Tổng Quan & Doanh Thu">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-speedometer2"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Tổng Quan &amp; Doanh Thu</span>
                    </a>
                @endif
                <a href="{{ url('/admin/orders/kanban') }}" class="crumbo-admin-nav-link {{ request()->is('admin/orders/kanban') ? 'active' : '' }}" title="Điều Phối Bếp 4 Cột">
                    <span class="crumbo-admin-nav-icon"><i class="bi bi-kanban-fill"></i></span>
                    <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Điều Phối Bếp 4 Cột</span>
                    <span class="badge rounded-pill bg-warning text-dark sidebar-hide-on-collapse" style="font-size:0.58rem;">TRỰC TIẾP</span>
                </a>
                <a href="{{ url('/admin/orders') }}" class="crumbo-admin-nav-link {{ (request()->is('admin/orders*') && !request()->is('admin/orders/kanban')) ? 'active' : '' }}" title="{{ $isAdminOnly ? 'Đơn Hàng & Hoàn Tiền' : 'Danh Sách Đơn Hàng' }}">
                    <span class="crumbo-admin-nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
                    <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">{{ $isAdminOnly ? 'Đơn Hàng & Hoàn Tiền' : 'Danh Sách Đơn Hàng' }}</span>
                </a>

                <div class="crumbo-admin-nav-group">{{ $isAdminOnly ? 'Quản lý Hàng hóa & Thực đơn' : 'Tình trạng Tồn kho Bếp' }}</div>
                @if($isAdminOnly)
                    <a href="{{ url('/admin/categories') }}" class="crumbo-admin-nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}" title="Danh Mục Sản Phẩm">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-tags-fill"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Danh Mục Sản Phẩm</span>
                    </a>
                @endif
                <a href="{{ url('/admin/foods') }}" class="crumbo-admin-nav-link {{ (request()->is('admin/foods') || request()->is('admin/foods/*/edit')) ? 'active' : '' }}" title="{{ $isAdminOnly ? 'Danh Sách Sản Phẩm' : 'Tồn Kho Món Bánh' }}">
                    <span class="crumbo-admin-nav-icon"><i class="bi bi-box-seam-fill"></i></span>
                    <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">{{ $isAdminOnly ? 'Danh Sách Sản Phẩm' : 'Tồn Kho Món Bánh' }}</span>
                </a>
                @if($isAdminOnly)
                    <a href="{{ url('/admin/foods/create') }}" class="crumbo-admin-nav-link {{ request()->is('admin/foods/create') ? 'active' : '' }}" title="Thêm Món Vào Thực Đơn">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-plus-circle-fill"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Thêm Món Vào Thực Đơn</span>
                    </a>
                    <a href="{{ url('/admin/coupons') }}" class="crumbo-admin-nav-link {{ request()->is('admin/coupons*') ? 'active' : '' }}" title="Mã Giảm Giá">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Mã Giảm Giá</span>
                    </a>

                    <div class="crumbo-admin-nav-group">Khách hàng &amp; Hệ thống</div>
                    <a href="{{ url('/admin/reviews') }}" class="crumbo-admin-nav-link {{ request()->is('admin/reviews*') ? 'active' : '' }}" title="Kiểm Duyệt Đánh Giá">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-star-fill"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Kiểm Duyệt Đánh Giá</span>
                    </a>
                    <a href="{{ url('/admin/users') }}" class="crumbo-admin-nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" title="Quản Lý Tài Khoản & Nhân Sự">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-people-fill"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Quản Lý Tài Khoản</span>
                    </a>
                    <a href="{{ url('/admin/settings') }}" class="crumbo-admin-nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" title="Cấu Hình Giờ Mở Cửa">
                        <span class="crumbo-admin-nav-icon"><i class="bi bi-sliders"></i></span>
                        <span class="flex-grow-1 text-truncate sidebar-hide-on-collapse">Cấu Hình Giờ Mở Cửa</span>
                    </a>
                @endif
            </nav>

            <div class="crumbo-admin-sidebar-footer">
                <a href="{{ url('/') }}" class="btn btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1" style="background:#561c18;color:#fff;font-size:0.78rem;" title="Về Cửa Hàng Khách">
                    <i class="bi bi-shop"></i>
                    <span class="sidebar-hide-on-collapse">Về Cửa Hàng Khách</span>
                </a>
            </div>
        </aside>

        <!-- =============================================================
             VÙNG NỘI DUNG CHÍNH BÊN PHẢI (TOPBAR + MAIN CONTENT)
             ============================================================= -->
        <div class="crumbo-admin-main">
            <header class="crumbo-admin-topbar d-flex align-items-center justify-content-between gap-2 d-print-none">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                    <button type="button" onclick="toggleAdminSidebar()" class="crumbo-sidebar-toggle-btn d-inline-flex d-lg-none flex-shrink-0" title="Đóng / Mở thanh điều hướng" aria-label="Mở menu quản trị">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <h1 class="crumbo-display mb-0 text-truncate">@yield('title', 'Hệ Thống Quản Trị Tiệm Bánh CRUMBO')</h1>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ url('/') }}" class="btn-crumbo-outline py-1 px-2 px-sm-3 text-nowrap" title="Về Cửa hàng">
                        <i class="bi bi-shop"></i> <span class="d-none d-sm-inline">Cửa hàng</span>
                    </a>

                    @auth
                        @php
                            $adminNavUser = auth()->user();
                            $isAdminRole = $adminNavUser->isAdmin();
                        @endphp
                        <div class="crumbo-avt-dropdown position-relative" id="crumboAdminAvtDropdown">
                            <button type="button"
                                    class="crumbo-avt-trigger"
                                    id="crumboAdminAvtBtn"
                                    aria-expanded="false"
                                    title="{{ $adminNavUser->full_name }} — Nhấn để mở menu tài khoản">
                                <span class="crumbo-avt-circle {{ $isAdminRole ? 'is-admin' : 'is-customer' }}">
                                    <svg viewBox="0 0 64 64" class="crumbo-avt-svg" aria-hidden="true">
                                        <circle cx="32" cy="32" r="32" fill="#26140c"/>
                                        <path d="M18 23c-3 0-5-2.5-5-5.5S15.5 12 19 12c1.5-3.5 5-6 9-6s7.5 2.5 9 6c3.5 0 6 2.5 6 5.5S41 23 38 23H18z" fill="#fffdf9"/>
                                        <rect x="19" y="21" width="26" height="5" rx="2" fill="#ffe347"/>
                                        <circle cx="32" cy="36" r="11" fill="#f6c7a1"/>
                                        <circle cx="28" cy="35" r="1.6" fill="#26140c"/>
                                        <circle cx="36" cy="35" r="1.6" fill="#26140c"/>
                                        <path d="M28 40c2.2 2 5.8 2 8 0" stroke="#26140c" stroke-width="2" stroke-linecap="round" fill="none"/>
                                        <path d="M16 58c2-8 8-12 16-12s14 4 16 12" fill="#e59866"/>
                                    </svg>
                                    <span class="crumbo-avt-status-dot"></span>
                                </span>
                            </button>

                            <div class="crumbo-avt-menu" id="crumboAdminAvtMenu" role="menu">
                                <div class="crumbo-avt-menu-header">
                                    <div class="crumbo-avt-circle crumbo-avt-circle-lg is-admin">
                                        <svg viewBox="0 0 64 64" class="crumbo-avt-svg" aria-hidden="true">
                                            <circle cx="32" cy="32" r="32" fill="#26140c"/>
                                            <path d="M18 23c-3 0-5-2.5-5-5.5S15.5 12 19 12c1.5-3.5 5-6 9-6s7.5 2.5 9 6c3.5 0 6 2.5 6 5.5S41 23 38 23H18z" fill="#fffdf9"/>
                                            <rect x="19" y="21" width="26" height="5" rx="2" fill="#ffe347"/>
                                            <circle cx="32" cy="36" r="11" fill="#f6c7a1"/>
                                            <circle cx="28" cy="35" r="1.6" fill="#26140c"/>
                                            <circle cx="36" cy="35" r="1.6" fill="#26140c"/>
                                            <path d="M28 40c2.2 2 5.8 2 8 0" stroke="#26140c" stroke-width="2" stroke-linecap="round" fill="none"/>
                                            <path d="M16 58c2-8 8-12 16-12s14 4 16 12" fill="#e59866"/>
                                        </svg>
                                        <span class="crumbo-avt-status-dot"></span>
                                    </div>
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="fw-bold text-truncate" style="color: var(--crumbo-espresso); font-size: 0.92rem;">
                                            {{ $adminNavUser->full_name }}
                                        </div>
                                        <div class="text-muted text-truncate" style="font-size: 0.75rem;">
                                            {{ $adminNavUser->email }}
                                        </div>
                                        <div class="mt-1">
                                            @if($isAdminRole)
                                                <span class="badge rounded-pill" style="background: var(--crumbo-yellow); color: var(--crumbo-espresso); font-size: 0.66rem; font-weight: 800;">
                                                    <i class="bi bi-shield-fill-check me-1"></i>QUẢN TRỊ VIÊN
                                                </span>
                                            @else
                                                <span class="badge rounded-pill" style="background: #dbeafe; color: #1e40af; font-size: 0.66rem; font-weight: 800;">
                                                    <i class="bi bi-person-badge-fill me-1"></i>NHÂN VIÊN BẾP
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="crumbo-avt-menu-section">
                                    <div class="crumbo-avt-menu-label">Tài khoản cá nhân &amp; Cửa hàng</div>
                                    <a href="{{ url('/profile') }}" class="crumbo-avt-menu-item">
                                        <span class="crumbo-avt-item-icon" style="background: #fbf5ee; color: #c9733b;">
                                            <i class="bi bi-person-vcard-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Hồ sơ cá nhân &amp; Sổ địa chỉ</span>
                                    </a>
                                    <a href="{{ url('/my-orders') }}" class="crumbo-avt-menu-item">
                                        <span class="crumbo-avt-item-icon" style="background: #eff6ff; color: #1d4ed8;">
                                            <i class="bi bi-box-seam-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Theo dõi Đơn hàng</span>
                                    </a>
                                    <a href="{{ url('/') }}" class="crumbo-avt-menu-item">
                                        <span class="crumbo-avt-item-icon" style="background: #fef2f2; color: #dc2626;">
                                            <i class="bi bi-shop"></i>
                                        </span>
                                        <span class="flex-grow-1">Trang chủ Cửa hàng</span>
                                    </a>
                                </div>

                                <div class="crumbo-avt-menu-footer">
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="crumbo-avt-logout-btn w-100">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Đăng xuất tài khoản</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function toggleAdminSidebar() {
        const layout = document.getElementById('crumboAdminLayout');
        const sb = document.getElementById('crumboAdminSidebar');
        const backdrop = document.getElementById('crumboAdminMobileBackdrop');
        if (window.innerWidth < 992) {
            if (sb) {
                const isOpen = sb.classList.toggle('show-mobile');
                if (backdrop) backdrop.classList.toggle('show', isOpen);
                document.body.style.overflow = isOpen ? 'hidden' : '';
            }
        } else if (layout) {
            const isCollapsed = layout.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('crumbo_admin_sidebar_collapsed', isCollapsed ? '1' : '0');
            } catch (e) {}
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        const layout = document.getElementById('crumboAdminLayout');
        try {
            if (window.innerWidth >= 992 && localStorage.getItem('crumbo_admin_sidebar_collapsed') === '1' && layout) {
                layout.classList.add('sidebar-collapsed');
            }
        } catch (e) {}

        const dropdown = document.getElementById('crumboAdminAvtDropdown');
        const btn = document.getElementById('crumboAdminAvtBtn');
        const menu = document.getElementById('crumboAdminAvtMenu');
        if (dropdown && btn && menu) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = menu.classList.toggle('show');
                btn.classList.toggle('active', isOpen);
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target)) {
                    menu.classList.remove('show');
                    btn.classList.remove('active');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Chặn nhập số âm tại tất cả ô số lượng, số tiền và thứ tự (>= 0)
        const sanitizeAdminNonNegative = (input) => {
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
                sanitizeAdminNonNegative(e.target);
            }
        });
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches('input[type="number"]')) {
                sanitizeAdminNonNegative(e.target);
            }
        });
    });
    </script>
</body>
</html>
