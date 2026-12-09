@extends('layouts.client')

@section('title', 'Đăng Ký Thành Viên — Tiệm Bánh CRUMBO')

@section('content')
<div class="row justify-content-center py-2">
    <div class="col-lg-10">
        <div class="crumbo-hero-card p-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-flex flex-column align-items-center justify-content-center p-4 position-relative" style="background: radial-gradient(circle, #fffdf9 0%, #f1dfc9 100%);">
                    <span class="badge bg-warning text-dark fw-bold mb-2">ƯU ĐÃI BÁNH MỚI</span>
                    <img src="{{ asset('images/cakes/IMG_REMOVE/c46f3bd4ebc9fa86f9dd16e3210cfbb6-removebg-preview.png') }}" class="img-fluid my-2" style="max-height: 260px; filter: drop-shadow(0 22px 26px rgba(38,20,12,0.26));" alt="CRUMBO Register 3D">
                    @php
                        $regCoupon = \App\Models\Coupon::where('status', 'active')
                            ->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', now()))
                            ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()))
                            ->whereColumn('used_count', '<', 'usage_limit')
                            ->orderBy('id')
                            ->first();
                    @endphp
                    @if($regCoupon)
                        <h4 class="crumbo-display fs-5 text-center mt-2 mb-1">NHẬN NGAY MÃ ƯU ĐÃI {{ $regCoupon->code }}</h4>
                        <p class="small text-muted text-center mb-0">
                            Ưu đãi {{ $regCoupon->discount_type === 'percent' ? ((float) $regCoupon->discount_value . '%') : (number_format($regCoupon->discount_value, 0, ',', '.') . 'đ') }}
                            cho đơn từ {{ number_format($regCoupon->min_order_amount, 0, ',', '.') }}đ khi đăng ký thành viên hôm nay.
                        </p>
                    @else
                        <h4 class="crumbo-display fs-5 text-center mt-2 mb-1">ĐẶC QUYỀN THÀNH VIÊN CRUMBO</h4>
                        <p class="small text-muted text-center mb-0">Lưu sổ địa chỉ nhận bánh, theo dõi tiến trình giao bánh 7 bước và nhận ưu đãi sinh nhật độc quyền.</p>
                    @endif
                </div>
                <div class="col-md-7 p-4 p-lg-5">
                    <h2 class="crumbo-display fs-3 mb-2">ĐĂNG KÝ THÀNH VIÊN</h2>
                    <p class="small text-muted mb-4">Tạo tài khoản nhanh chóng để nhận ngay ưu đãi đặt bánh.</p>

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Họ và tên người nhận</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nguyễn Khánh Linh" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Số điện thoại liên hệ</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0988123456" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">Địa chỉ Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="khanhlinh@gmail.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Mật khẩu</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Tối thiểu 6 ký tự" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Xác nhận mật khẩu</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small">Mã xác thực bảo mật (CAPTCHA)</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="px-4 py-2 rounded-3 fw-bold fs-5 user-select-none flex-shrink-0" style="background:#ffe347;color:#26140c;letter-spacing:6px;font-family:monospace;border:2px dashed #26140c;">
                                        {{ $captchaCode ?? session('captcha_code') }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="text" name="captcha" value="" autocomplete="off" class="form-control text-uppercase @error('captcha') is-invalid @enderror" placeholder="Nhập chính xác mã bên trái" required>
                                        @error('captcha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center py-3 mt-4">
                            <i class="bi bi-person-plus-fill"></i> HOÀN TẤT ĐĂNG KÝ
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
