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
                @php
                    $statusLabels = config('food_ordering.order_statuses', []);
                    $curOrderStatus = $order->order_status ?? 'pending';
                    $curOrderLabel = $statusLabels[$curOrderStatus] ?? strtoupper($curOrderStatus);
                    $payLabels = config('food_ordering.payment_statuses', []);
                    $curPayLabel = $payLabels[$order->payment_status ?? 'unpaid'] ?? strtoupper($order->payment_status ?? 'unpaid');
                @endphp
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                    <span class="badge {{ $curOrderStatus === 'completed' ? 'bg-success' : ($curOrderStatus === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                        Trạng thái: {{ $curOrderLabel }}
                    </span>
                    <span class="badge bg-info text-dark">
                        Thanh toán: {{ strtoupper($order->payment_method ?? 'COD') }} ({{ $curPayLabel }})
                    </span>
                    @if(($order->delivery_type ?? 'immediate') === 'scheduled' && $order->delivery_time)
                        <span class="badge bg-dark text-white">
                            <i class="bi bi-calendar-event me-1"></i>Hẹn giao: {{ $order->delivery_time->format('d/m/Y H:i') }}
                        </span>
                    @endif
                </div>
                @if(isset($order->items) && $order->items->count() > 0)
                    <div class="text-start mt-3 pt-3 border-top small">
                        @foreach($order->items as $it)
                            <div class="d-flex justify-content-between gap-2 mb-1">
                                <div>
                                    <strong>{{ $it->quantity }}x {{ $it->food_name }}</strong>
                                    @if($it->options && $it->options->count() > 0)
                                        <span class="text-muted">({{ $it->options->pluck('option_name')->join(', ') }})</span>
                                    @endif
                                    @if($it->item_note)
                                        <div class="text-danger" style="font-size:0.78rem;">Ghi chú: {{ $it->item_note }}</div>
                                    @endif
                                </div>
                                <span class="fw-bold text-nowrap">{{ number_format($it->line_total, 0, ',', '.') }}đ</span>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between pt-2 mt-2 border-top fw-bold">
                            <span>Tổng thanh toán:</span>
                            <span style="color:#c9733b;">{{ number_format($order->total_amount ?? 0, 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                @endif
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
