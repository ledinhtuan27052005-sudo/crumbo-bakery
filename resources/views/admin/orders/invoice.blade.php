@extends('layouts.admin')

@section('title', 'In Phiếu Giao Bánh ' . $order->order_code . ' — CRUMBO')

@section('content')
<div class="d-print-none mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ url('/admin/orders/' . $order->id) }}" class="btn-crumbo-outline bg-white"><i class="bi bi-arrow-left"></i> Quay lại chi tiết đơn</a>
    <button onclick="window.print()" class="btn-crumbo-caramel"><i class="bi bi-printer-fill"></i> Bấm In Hóa Đơn Ngay</button>
</div>

@php
    $invStoreName = \App\Models\StoreSetting::getValue('store_name', 'Tiệm Bánh Thủ Công CRUMBO');
    $invStoreAddr = \App\Models\StoreSetting::getValue('store_address', 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội');
    $invStorePhone = \App\Models\StoreSetting::getValue('store_phone', '0901234567');
    $paymentStatusLabels = config('food_ordering.payment_statuses', []);
@endphp
<div class="crumbo-section-card mx-auto" style="max-width: 720px; border: 2px solid #26140c;">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
        <div>
            <h2 class="crumbo-display fs-2 mb-1">{{ $invStoreName }}</h2>
            <div class="small text-muted">{{ $invStoreAddr }} • Hotline: {{ $invStorePhone }}</div>
        </div>
        <div class="text-sm-end">
            <span class="badge bg-dark fs-6">{{ $order->order_code }}</span>
            <div class="small text-muted mt-1">Ngày in: {{ date('d/m/Y H:i') }}</div>
        </div>
    </div>

    <div class="row g-2 mb-3 small">
        <div class="col-12 col-sm-6">
            <strong>Người nhận bánh:</strong> {{ $order->receiver_name }}<br>
            <strong>Số điện thoại:</strong> {{ $order->receiver_phone }}<br>
            <strong>Địa chỉ giao:</strong> {{ $order->shipping_address }}
        </div>
        <div class="col-12 col-sm-6 text-sm-end">
            <strong>Phương thức TT:</strong> {{ strtoupper($order->payment_method) }}<br>
            <strong>Trạng thái TT:</strong> {{ $paymentStatusLabels[$order->payment_status] ?? $order->payment_status }}<br>
            <strong>Hình thức giao:</strong>
            @if($order->delivery_type === 'scheduled' && $order->delivery_time)
                <span class="fw-bold text-danger">Hẹn giờ ({{ $order->delivery_time->format('d/m/Y H:i') }})</span>
            @else
                Giao ngay
            @endif
        </div>
    </div>

    <div class="table-responsive">
    <table class="table table-bordered align-middle small">
        <thead class="table-light">
            <tr>
                <th>Món bánh &amp; Ghi chú bếp bánh</th>
                <th class="text-center">SL</th>
                <th class="text-end">Đơn giá</th>
                <th class="text-end">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $item->food_name }}</div>
                        @if($item->options && $item->options->count() > 0)
                            <div class="text-dark" style="font-size:0.78rem;">
                                <strong>Tùy chọn:</strong> {{ $item->options->map(fn($o) => $o->option_name . ' (+' . number_format($o->extra_price, 0, ',', '.') . 'đ)')->join(', ') }}
                            </div>
                        @endif
                        @if($item->item_note)
                            <div class="text-danger">Ghi chú: {{ $item->item_note }}</div>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                    <td class="text-end fw-bold">{{ number_format($item->line_total, 0, ',', '.') }}đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    <div class="text-end small">
        <div>Tạm tính: <strong>{{ number_format($order->subtotal, 0, ',', '.') }} đ</strong></div>
        <div>Phí giao hàng: <strong>{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</strong></div>
        <div>Giảm giá khuyến mãi: <strong>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</strong></div>
        <div class="fs-5 fw-bold mt-2">TỔNG THU KHÁCH: {{ number_format($order->total_amount, 0, ',', '.') }} đ</div>
    </div>
</div>
@endsection
