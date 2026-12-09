@php
    $openTime = \App\Models\StoreSetting::getValue('open_time', '07:30');
    $closeTime = \App\Models\StoreSetting::getValue('close_time', '22:00');
    $isClosed = \App\Models\StoreSetting::getValue('is_temporarily_closed', '0') === '1';
    $navCart = \App\Http\Controllers\Client\CartController::resolveCart(false);
    $navCartCount = (int) $navCart->items()->sum('quantity');
@endphp
<header class="crumbo-navbar sticky-top">
    <div class="crumbo-wide-container">
        <div class="crumbo-navbar-pill d-flex align-items-center justify-content-between flex-nowrap gap-2">
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="{{ url('/') }}" class="crumbo-logo">CRUMBO</a>
                @if($isClosed)
                    <span class="badge rounded-pill d-none d-md-inline-flex align-items-center gap-1 text-nowrap" style="background: #fee2e2; color: #991b1b; font-size: 0.68rem; font-weight: 800; padding: 0.35rem 0.7rem;">
                        <i class="bi bi-pause-circle-fill"></i> TẠM NGƯNG NHẬN ĐƠN
                    </span>
                @else
                    <span class="badge rounded-pill d-none d-md-inline-flex align-items-center gap-1 text-nowrap" style="background: #dcfce7; color: #166534; font-size: 0.68rem; font-weight: 800; padding: 0.35rem 0.7rem;">
                        <i class="bi bi-clock-fill"></i> ĐANG MỞ CỬA: {{ $openTime }} - {{ $closeTime }}
                    </span>
                @endif
            </div>

            <ul class="nav d-none d-lg-flex align-items-center flex-nowrap mb-0">
                <li class="nav-item"><a href="{{ url('/') }}" class="nav-link crumbo-nav-link {{ request()->is('/') ? 'active' : '' }}">Bread &amp; Home</a></li>
                <li class="nav-item"><a href="{{ url('/menu') }}" class="nav-link crumbo-nav-link {{ request()->is('menu*') ? 'active' : '' }}">Pastry Menu</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-nowrap flex-shrink-0">
                <a href="{{ url('/menu') }}" class="btn-crumbo-outline d-none d-md-inline-flex text-nowrap" style="background: var(--crumbo-espresso); color: #fff; border-color: var(--crumbo-espresso);">
                    Order Now
                </a>
                <a href="{{ url('/cart') }}" class="btn-crumbo-cart flex-shrink-0" title="Giỏ bánh ngọt">
                    <i class="bi bi-bag-check-fill fs-6"></i>
                    @if($navCartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">{{ $navCartCount }}</span>
                    @endif
                </a>

                @auth
                    @php
                        $authUser = auth()->user();
                        $isAdminUser = $authUser->isAdmin();
                    @endphp
                    <div class="crumbo-avt-dropdown position-relative" id="crumboNavAvtDropdown">
                        <button type="button"
                                class="crumbo-avt-trigger"
                                id="crumboNavAvtBtn"
                                aria-expanded="false"
                                title="{{ $authUser->full_name }} — Nhấn để mở menu tài khoản">
                            <span class="crumbo-avt-circle {{ $isAdminUser ? 'is-admin' : 'is-customer' }}">
                                @if($isAdminUser)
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
                                @else
                                    <svg viewBox="0 0 64 64" class="crumbo-avt-svg" aria-hidden="true">
                                        <circle cx="32" cy="32" r="32" fill="#fde6d2"/>
                                        <path d="M16 58c2.2-8.5 8.2-13 16-13s13.8 4.5 16 13" fill="#c9733b"/>
                                        <circle cx="32" cy="31" r="12" fill="#f7c59f"/>
                                        <path d="M20 28c0-8 5.5-14 12.5-14S45 20 45 28c-3-3-7-4.5-12.5-4.5S23 25 20 28z" fill="#3d2214"/>
                                        <circle cx="27.8" cy="31.5" r="1.6" fill="#26140c"/>
                                        <circle cx="36.2" cy="31.5" r="1.6" fill="#26140c"/>
                                        <path d="M28.5 36.2c2 1.8 5 1.8 7 0" stroke="#26140c" stroke-width="2" stroke-linecap="round" fill="none"/>
                                    </svg>
                                @endif
                                <span class="crumbo-avt-status-dot"></span>
                            </span>
                        </button>

                        <div class="crumbo-avt-menu" id="crumboNavAvtMenu" role="menu">
                            <!-- Header thông tin người dùng -->
                            <div class="crumbo-avt-menu-header">
                                <div class="crumbo-avt-circle crumbo-avt-circle-lg {{ $isAdminUser ? 'is-admin' : 'is-customer' }}">
                                    @if($isAdminUser)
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
                                    @else
                                        <svg viewBox="0 0 64 64" class="crumbo-avt-svg" aria-hidden="true">
                                            <circle cx="32" cy="32" r="32" fill="#fde6d2"/>
                                            <path d="M16 58c2.2-8.5 8.2-13 16-13s13.8 4.5 16 13" fill="#c9733b"/>
                                            <circle cx="32" cy="31" r="12" fill="#f7c59f"/>
                                            <path d="M20 28c0-8 5.5-14 12.5-14S45 20 45 28c-3-3-7-4.5-12.5-4.5S23 25 20 28z" fill="#3d2214"/>
                                            <circle cx="27.8" cy="31.5" r="1.6" fill="#26140c"/>
                                            <circle cx="36.2" cy="31.5" r="1.6" fill="#26140c"/>
                                            <path d="M28.5 36.2c2 1.8 5 1.8 7 0" stroke="#26140c" stroke-width="2" stroke-linecap="round" fill="none"/>
                                        </svg>
                                    @endif
                                    <span class="crumbo-avt-status-dot"></span>
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-truncate" style="color: var(--crumbo-espresso); font-size: 0.92rem;">
                                        {{ $authUser->full_name }}
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.75rem;">
                                        {{ $authUser->email }}
                                    </div>
                                    <div class="mt-1">
                                        @if($isAdminUser)
                                            <span class="badge rounded-pill" style="background: var(--crumbo-yellow); color: var(--crumbo-espresso); font-size: 0.66rem; font-weight: 800;">
                                                <i class="bi bi-shield-fill-check me-1"></i>QUẢN TRỊ VIÊN
                                            </span>
                                        @else
                                            <span class="badge rounded-pill" style="background: #fbf0e4; color: #9a4d1c; border: 1px solid #eccbb0; font-size: 0.66rem; font-weight: 800;">
                                                <i class="bi bi-patch-check-fill me-1"></i>KHÁCH HÀNG THÀNH VIÊN
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($isAdminUser)
                                <!-- Khối Trang Quản Trị (Chỉ hiển thị khi là Admin) -->
                                <div class="crumbo-avt-menu-section">
                                    <div class="crumbo-avt-menu-label">Quản trị hệ thống</div>
                                    <a href="{{ url('/admin/dashboard') }}" class="crumbo-avt-menu-item crumbo-avt-item-admin {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #26140c; color: #ffe347;">
                                            <i class="bi bi-speedometer2"></i>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-block fw-bold">Trang Quản trị Admin</span>
                                            <small class="text-muted" style="font-size: 0.71rem;">Dashboard doanh thu &amp; Điều hành</small>
                                        </span>
                                        <i class="bi bi-arrow-up-right-circle-fill text-danger"></i>
                                    </a>
                                    <a href="{{ url('/admin/orders/kanban') }}" class="crumbo-avt-menu-item {{ request()->is('admin/orders/kanban') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #fef3c7; color: #b45309;">
                                            <i class="bi bi-kanban-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Bảng điều phối bếp Kanban</span>
                                    </a>
                                    <a href="{{ url('/admin/orders') }}" class="crumbo-avt-menu-item {{ request()->is('admin/orders') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #ffedd5; color: #c2410c;">
                                            <i class="bi bi-receipt-cutoff"></i>
                                        </span>
                                        <span class="flex-grow-1">Quản lý Đơn hàng &amp; Hoàn tiền</span>
                                    </a>
                                    <a href="{{ url('/admin/categories') }}" class="crumbo-avt-menu-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #f3e8ff; color: #6d28d9;">
                                            <i class="bi bi-tags-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Danh mục sản phẩm</span>
                                    </a>
                                    <a href="{{ url('/admin/foods') }}" class="crumbo-avt-menu-item {{ request()->is('admin/foods') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #fce7f3; color: #be185d;">
                                            <i class="bi bi-box-seam-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Danh sách sản phẩm</span>
                                    </a>
                                    <a href="{{ url('/admin/foods/create') }}" class="crumbo-avt-menu-item {{ request()->is('admin/foods/create') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #dcfce7; color: #15803d;">
                                            <i class="bi bi-plus-circle-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">Thêm hàng hóa vào Menu</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Khối Menu Trang Cá Nhân -->
                            <div class="crumbo-avt-menu-section">
                                <div class="crumbo-avt-menu-label">Menu trang cá nhân</div>
                                <a href="{{ url('/profile') }}" class="crumbo-avt-menu-item {{ request()->is('profile*') ? 'active' : '' }}">
                                    <span class="crumbo-avt-item-icon" style="background: #fbf5ee; color: #c9733b;">
                                        <i class="bi bi-person-vcard-fill"></i>
                                    </span>
                                    <span class="flex-grow-1">
                                        <span class="d-block fw-bold">Hồ sơ cá nhân</span>
                                        <small class="text-muted" style="font-size: 0.71rem;">Thông tin tài khoản &amp; Bảo mật</small>
                                    </span>
                                </a>
                                <a href="{{ url('/profile#address-section') }}" class="crumbo-avt-menu-item">
                                    <span class="crumbo-avt-item-icon" style="background: #ecfdf5; color: #047857;">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </span>
                                    <span class="flex-grow-1">Sổ địa chỉ nhận bánh</span>
                                </a>
                                <a href="{{ url('/my-orders') }}" class="crumbo-avt-menu-item {{ request()->is('my-orders*') ? 'active' : '' }}">
                                    <span class="crumbo-avt-item-icon" style="background: #eff6ff; color: #1d4ed8;">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </span>
                                    <span class="flex-grow-1">Theo dõi Đơn hàng</span>
                                </a>
                                <a href="{{ url('/profile#password-section') }}" class="crumbo-avt-menu-item">
                                    <span class="crumbo-avt-item-icon" style="background: #f3e8ff; color: #6d28d9;">
                                        <i class="bi bi-key-fill"></i>
                                    </span>
                                    <span class="flex-grow-1">Đổi mật khẩu</span>
                                </a>
                            </div>

                            <!-- Đăng xuất -->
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
                @else
                    <a href="{{ url('/login') }}" class="btn-crumbo-outline text-nowrap">
                        <i class="bi bi-person"></i> Tài khoản
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('crumboNavAvtDropdown');
    const btn = document.getElementById('crumboNavAvtBtn');
    const menu = document.getElementById('crumboNavAvtMenu');
    if (!dropdown || !btn || !menu) return;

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

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            menu.classList.remove('show');
            btn.classList.remove('active');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>
