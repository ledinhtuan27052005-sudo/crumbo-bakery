@extends('layouts.client')

@section('title', 'Không Tìm Thấy Trang (404) — CRUMBO Patisserie')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-lg-7">
        <div class="crumbo-hero-card text-center py-5">
            <div class="display-1 fw-bold mb-2" style="font-family:'Fraunces',serif;color:#561c18;">404</div>
            <h1 class="crumbo-display fs-3 mb-2">RẤT TIẾC, KHÔNG TÌM THẤY TRANG NÀY!</h1>
            <p class="text-muted small mb-4 mx-auto" style="max-width: 440px;">
                Món bánh hoặc đường dẫn bạn đang tìm có thể đã bị thay đổi hoặc không còn tồn tại trên hệ thống <strong>CRUMBO Patisserie</strong>.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn-crumbo-caramel">
                    <i class="bi bi-house-heart-fill"></i> Về Trang chủ
                </a>
                <a href="{{ url('/menu') }}" class="btn-crumbo-outline bg-white">
                    <i class="bi bi-cake2"></i> Xem Thực đơn bánh
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
