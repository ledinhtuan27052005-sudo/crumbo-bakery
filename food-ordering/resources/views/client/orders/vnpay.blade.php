@extends('layouts.client')

@section('title', 'Cổng Thanh Toán VNPay / QR Sandbox — CRUMBO Patisserie')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-7">
        <div class="crumbo-hero-card text-center">
            <span class="badge rounded-pill bg-primary text-white fw-bold px-3 py-2 mb-3">
                <i class="bi bi-qr-code-scan me-1"></i> CỔNG THANH TOÁN TRỰC TUYẾN VNPAY / VIETQR SANDBOX
            </span>
            <h2 class="crumbo-display fs-3 mb-2">QUÉT MÃ QR HOẶC XÁC NHẬN THANH TOÁN</h2>
            <p class="small text-muted mb-4">
                Đơn đặt bánh <strong>{{ $order->order_code }}</strong> đang chờ xác thực giao dịch trực tuyến.
            </p>

            <div class="row g-4 align-items-center text-start p-3 rounded-4 mb-4 mx-auto" style="max-width: 600px; background:#fbf5ee; border: 2px dashed #c9733b;">
                <div class="col-sm-5 text-center">
                    <div class="bg-white p-3 rounded-4 shadow-sm d-inline-block border">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode('CRUMBO|' . $order->order_code . '|' . (int)$order->total_amount) }}"
                             alt="VNPay QR Sandbox"
                             style="width:160px;height:160px;object-fit:contain;">
                        <div class="small fw-bold mt-2 text-primary">VNPAY • VIETQR</div>
                    </div>
                </div>
                <div class="col-sm-7 small">
                    <div class="mb-2">
                        <span class="text-muted d-block">Đơn vị thụ hưởng:</span>
                        <strong class="fs-6">CRUMBO ARTISAN PATISSERIE</strong>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted d-block">Mã đơn hàng:</span>
                        <strong class="text-dark">{{ $order->order_code }}</strong>
                    </div>
                    <div class="mb-2">
                        <span class="text-muted d-block">Người nhận bánh:</span>
                        <strong>{{ $order->receiver_name }} ({{ $order->receiver_phone }})</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block">Số tiền thanh toán:</span>
                        <span class="crumbo-display fs-3" style="color:#c9733b;">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <form action="{{ route('payment.vnpay.return', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="vnp_ResponseCode" value="00">
                    <button type="submit" class="btn-crumbo-caramel py-3 px-4">
                        <i class="bi bi-shield-check me-1"></i> XÁC NHẬN THANH TOÁN THÀNH CÔNG (SANDBOX)
                    </button>
                </form>

                <form action="{{ route('payment.vnpay.return', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="vnp_ResponseCode" value="24">
                    <button type="submit" class="btn-crumbo-outline bg-white py-3 px-4">
                        <i class="bi bi-x-circle me-1"></i> Giữ trạng thái Chưa thanh toán
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
