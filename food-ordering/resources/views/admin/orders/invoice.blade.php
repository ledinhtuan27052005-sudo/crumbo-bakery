@extends('layouts.admin')

@section('title', 'In Phiếu Giao Bánh ' . $order->order_code . ' — CRUMBO')

@section('content')
<div class="d-print-none mb-3 d-flex justify-content-between">
    <a href="{{ url('/admin/orders/' . $order->id) }}" class="btn-crumbo-outline bg-white"><i class="bi bi-arrow-left"></i> Quay lại chi tiết đơn</a>
    <button onclick="window.print()" class="btn-crumbo-caramel"><i class="bi bi-printer-fill"></i> Bấm In Hóa Đơn Ngay</button>
</div>

<div class="crumbo-section-card mx-auto" style="max-width: 720px; border: 2px solid #26140c;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
            <h2 class="crumbo-display fs-2 mb-1">CRUMBO PATISSERIE</h2>
            <div class="small text-muted">Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội • Hotline: 0901.234.567</div>
        </div>
        <div class="text-end">
            <span class="badge bg-dark fs-6">{{ $order->order_code }}</span>
            <div class="small text-muted mt-1">Ngày in: {{ date('d/m/Y H:i') }}</div>
        </div>
    </div>

    <div class="row mb-3 small">
        <div class="col-6">
            <strong>Người nhận bánh:</strong> {{ $order->receiver_name }}<br>
            <strong>Số điện thoại:</strong> {{ $order->receiver_phone }}<br>
            <strong>Địa chỉ giao:</strong> {{ $order->shipping_address }}
        </div>
        <div class="col-6 text-end">
            <strong>Phương thức TT:</strong> {{ strtoupper($order->payment_method) }}<br>
            <strong>Trạng thái TT:</strong> {{ strtoupper($order->payment_status) }}<br>
            <strong>Hình thức giao:</strong> {{ $order->delivery_time_type }}
        </div>
    </div>

    <table class="table table-bordered align-middle small">
        <thead class="table-light">
            <tr>
                <th>Món bánh &amp; Ghi chú bếp bánh (<code>item_note</code>)</th>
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

    <div class="text-end small">
        <div>Tạm tính: <strong>{{ number_format($order->subtotal, 0, ',', '.') }} đ</strong></div>
        <div>Phí giao hàng: <strong>{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</strong></div>
        <div>Giảm giá Coupon: <strong>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</strong></div>
        <div class="fs-5 fw-bold mt-2">TỔNG THU KHÁCH: {{ number_format($order->total_amount, 0, ',', '.') }} đ</div>
    </div>
</div>
@endsection
