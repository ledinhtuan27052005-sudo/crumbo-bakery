@extends('layouts.client')

@section('title', 'Đặt Bánh Thành Công — CRUMBO Patisserie')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-8">
        <div class="crumbo-hero-card text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:84px;height:84px;background:#dcfce7;color:#16a34a;">
                <i class="bi bi-check-lg fs-1"></i>
            </div>
            <h1 class="crumbo-display fs-2 mb-2">ĐẶT BÁNH THÀNH CÔNG!</h1>
            <p class="text-muted mb-4">
                Tiệm bánh <strong>CRUMBO</strong> đã nhận được yêu cầu đặt bánh của bạn và đang chuẩn bị nguyên liệu tươi mới nhất.
            </p>

            <div class="p-4 rounded-4 mb-4 mx-auto" style="max-width: 520px; background:#fbf5ee; border: 2px dashed #e59866;">
                <div class="small text-uppercase text-muted fw-bold mb-1">Mã đơn hàng của bạn</div>
                <div class="crumbo-display fs-2" style="color:#c9733b;">{{ $order->order_code ?? 'ORD-20261114-0001' }}</div>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <span class="badge bg-warning text-dark">Trạng thái: Chờ xác nhận</span>
                    <span class="badge bg-info text-dark">Thanh toán: {{ strtoupper($order->payment_method ?? 'COD') }}</span>
                </div>
                @if(isset($order->user) && $order->user->email)
                    <div class="small text-success fw-semibold mt-3">
                        <i class="bi bi-envelope-check-fill me-1"></i> Thư xác nhận đơn hàng đã được gửi tới email: <strong>{{ $order->user->email }}</strong>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ url('/my-orders/' . ($order->id ?? 1)) }}" class="btn-crumbo-caramel">
                    <i class="bi bi-geo-alt-fill"></i> THEO DÕI TIẾN TRÌNH 7 BƯỚC
                </a>
                <a href="{{ url('/menu') }}" class="btn-crumbo-outline bg-white">
                    Tiếp tục khám phá thực đơn
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
