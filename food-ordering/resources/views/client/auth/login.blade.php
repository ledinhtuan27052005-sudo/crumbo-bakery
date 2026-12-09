@extends('layouts.client')

@section('title', 'Đăng Nhập Tài Khoản — Tiệm Bánh CRUMBO')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-10">
        <div class="crumbo-hero-card p-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 d-none d-md-flex flex-column align-items-center justify-content-center p-4 position-relative" style="background: radial-gradient(circle, #fffdf9 0%, #f1dfc9 100%);">
                    <span class="badge bg-warning text-dark fw-bold mb-2">TIỆM BÁNH THỦ CÔNG CRUMBO</span>
                    <img src="{{ asset('images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" class="img-fluid my-2" style="max-height: 250px; filter: drop-shadow(0 22px 26px rgba(38,20,12,0.25));" alt="CRUMBO 3D Cake">
                    <h4 class="crumbo-display fs-5 text-center mt-2 mb-1">THƯỞNG THỨC BÁNH TƯƠI MỖI NGÀY</h4>
                    <p class="small text-muted text-center mb-0">Tích lũy ưu đãi, lưu sổ địa chỉ nhận bánh và theo dõi đơn hàng 7 bước trực tuyến.</p>
                </div>
                <div class="col-md-7 p-4 p-lg-5">
                    <span class="badge rounded-pill px-3 py-1 mb-2" style="background:#fbf5ee;color:#c9733b;font-weight:800;">CHÀO MỪNG TRỞ LẠI</span>
                    <h2 class="crumbo-display fs-3 mb-2">ĐĂNG NHẬP TÀI KHOẢN</h2>
                    <p class="small text-muted mb-4">Nhập email và mật khẩu để đặt bánh nhanh hoặc truy cập trang Quản trị viên.</p>

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Địa chỉ Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Nhập địa chỉ email của bạn" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mật khẩu</label>
                            <input type="password" name="password" placeholder="Nhập mật khẩu" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <label class="form-check-label">
                                <input type="checkbox" name="remember" class="form-check-input me-1" checked> Ghi nhớ đăng nhập
                            </label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn-crumbo-caramel justify-content-center py-3">
                                <i class="bi bi-box-arrow-in-right"></i> ĐĂNG NHẬP NGAY
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">
                    <div class="text-center small">
                        Chưa có tài khoản thành viên? <a href="{{ url('/register') }}" class="fw-bold text-decoration-none" style="color:#c9733b;">Đăng ký tài khoản mới</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
