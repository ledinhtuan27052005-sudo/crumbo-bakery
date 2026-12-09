@php
    $openTime = \App\Models\StoreSetting::getValue('open_time', '07:30');
    $closeTime = \App\Models\StoreSetting::getValue('close_time', '22:00');
    $isClosed = \App\Models\StoreSetting::getValue('is_temporarily_closed', '0') === '1';
    $nowHi = now()->format('H:i');
    $isOutsideHours = ($nowHi < $openTime || $nowHi > $closeTime);
    $navCartCount = auth()->check()
        ? (int) \App\Http\Controllers\Client\CartController::resolveCart(false)->items()->sum('quantity')
        : 0;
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
                @elseif($isOutsideHours)
                    <span class="badge rounded-pill d-none d-md-inline-flex align-items-center gap-1 text-nowrap" style="background: #fef3c7; color: #92400e; font-size: 0.68rem; font-weight: 800; padding: 0.35rem 0.7rem;">
                        <i class="bi bi-moon-stars-fill"></i> NGOÀI GIỜ: {{ $openTime }} - {{ $closeTime }}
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
                <button type="button"
                        class="btn-crumbo-cart d-lg-none flex-shrink-0"
                        id="crumboMobileMenuBtn"
                        aria-expanded="false"
                        aria-controls="crumboMobileNavDrawer"
                        title="Mở menu điều hướng">
                    <i class="bi bi-list fs-5"></i>
                </button>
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
                        $isStaffUser = $authUser->isStaff();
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
                                        @elseif($isStaffUser)
                                            <span class="badge rounded-pill" style="background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; font-size: 0.66rem; font-weight: 800;">
                                                <i class="bi bi-person-badge-fill me-1"></i>NHÂN VIÊN CỬA HÀNG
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
                                </div>
                            @elseif($isStaffUser)
                                <!-- Khối Vận hành Bếp (Hiển thị cho Staff) -->
                                <div class="crumbo-avt-menu-section">
                                    <div class="crumbo-avt-menu-label">Vận hành cửa hàng</div>
                                    <a href="{{ url('/admin/orders/kanban') }}" class="crumbo-avt-menu-item crumbo-avt-item-admin {{ request()->is('admin/orders*') ? 'active' : '' }}">
                                        <span class="crumbo-avt-item-icon" style="background: #1e3a8a; color: #dbeafe;">
                                            <i class="bi bi-kanban-fill"></i>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span class="d-block fw-bold">Khu vực Vận hành Bếp</span>
                                            <small class="text-muted" style="font-size: 0.71rem;">Kanban đơn hàng &amp; Tồn kho món</small>
                                        </span>
                                        <i class="bi bi-arrow-up-right-circle-fill text-primary"></i>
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

        <!-- Menu điều hướng gọn cho màn hình nhỏ (< 992px) -->
        <div id="crumboMobileNavDrawer" class="d-lg-none mt-2 p-3 rounded-4 shadow-sm border bg-white d-none" style="border-color: #e8ddd0 !important;">
            <div class="d-flex flex-column gap-2">
                <a href="{{ url('/') }}" class="nav-link crumbo-nav-link px-3 py-2 rounded-3 {{ request()->is('/') ? 'active' : '' }}">
                    <i class="bi bi-house-heart me-2"></i>Bread &amp; Home
                </a>
                <a href="{{ url('/menu') }}" class="nav-link crumbo-nav-link px-3 py-2 rounded-3 {{ request()->is('menu*') ? 'active' : '' }}">
                    <i class="bi bi-cake2 me-2"></i>Pastry Menu
                </a>
                <div class="pt-2 border-top d-flex align-items-center justify-content-between small">
                    @if($isClosed)
                        <span class="badge rounded-pill" style="background: #fee2e2; color: #991b1b; font-weight: 800;">
                            <i class="bi bi-pause-circle-fill me-1"></i>TẠM NGƯNG NHẬN ĐƠN
                        </span>
                    @elseif($isOutsideHours)
                        <span class="badge rounded-pill" style="background: #fef3c7; color: #92400e; font-weight: 800;">
                            <i class="bi bi-moon-stars-fill me-1"></i>NGOÀI GIỜ: {{ $openTime }} - {{ $closeTime }}
                        </span>
                    @else
                        <span class="badge rounded-pill" style="background: #dcfce7; color: #166534; font-weight: 800;">
                            <i class="bi bi-clock-fill me-1"></i>MỞ CỬA: {{ $openTime }} - {{ $closeTime }}
                        </span>
                    @endif
                    <a href="{{ url('/menu') }}" class="btn btn-sm btn-dark rounded-pill fw-bold px-3">Order Now</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mobileBtn = document.getElementById('crumboMobileMenuBtn');
    const mobileDrawer = document.getElementById('crumboMobileNavDrawer');
    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', function () {
            const isHidden = mobileDrawer.classList.toggle('d-none');
            mobileBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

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
