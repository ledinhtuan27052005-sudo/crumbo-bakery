@extends('layouts.client')

@section('title', 'Lịch Sử Đơn Đặt Bánh — CRUMBO Patisserie')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="crumbo-display fs-2 mb-0">ĐƠN ĐẶT BÁNH CỦA TÔI</h1>
    </div>
    <form action="{{ url('/my-orders') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="order_code" class="form-control form-control-sm" placeholder="Nhập mã ORD-20261113-0001...">
        <button class="btn-crumbo-dark py-2 px-3"><i class="bi bi-search"></i> Tra cứu</button>
    </form>
</div>

<!-- Bộ lọc 7 trạng thái đơn hàng -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ url('/my-orders') }}" class="btn-crumbo-outline active">Tất cả đơn ({{ $orders->count() }})</a>
    <a href="{{ url('/my-orders?status=pending') }}" class="btn-crumbo-outline bg-white">1. Chờ xác nhận</a>
    <a href="{{ url('/my-orders?status=confirmed') }}" class="btn-crumbo-outline bg-white">2. Đã xác nhận</a>
    <a href="{{ url('/my-orders?status=preparing') }}" class="btn-crumbo-outline bg-white">3. Đang làm bánh</a>
    <a href="{{ url('/my-orders?status=ready_for_delivery') }}" class="btn-crumbo-outline bg-white">4. Chờ Shipper</a>
    <a href="{{ url('/my-orders?status=delivering') }}" class="btn-crumbo-outline bg-white">5. Đang giao</a>
    <a href="{{ url('/my-orders?status=completed') }}" class="btn-crumbo-outline bg-white">6. Hoàn thành</a>
    <a href="{{ url('/my-orders?status=cancelled') }}" class="btn-crumbo-outline bg-white">7. Đã hủy</a>
</div>

<div class="crumbo-section-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="small text-uppercase text-muted">
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Người nhận &amp; Địa chỉ</th>
                    <th>Trạng thái đơn</th>
                    <th>Thanh toán</th>
                    <th class="text-end">Tổng tiền</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $ord)
                    <tr>
                        <td class="fw-bold">{{ $ord->order_code }}</td>
                        <td class="small text-muted">{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '14/11/2026 09:30' }}</td>
                        <td class="small">
                            <div class="fw-semibold">{{ $ord->receiver_name }} ({{ $ord->receiver_phone }})</div>
                            <div class="text-muted">{{ \Illuminate\Support\Str::limit($ord->shipping_address, 48) }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 {{ $ord->order_status === 'completed' ? 'bg-success' : ($ord->order_status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $ord->order_status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 bg-light text-dark border">
                                {{ strtoupper($ord->payment_method) }} • {{ $ord->payment_status }}
                            </span>
                        </td>
                        <td class="text-end fw-bold" style="color:#c9733b;">{{ number_format($ord->total_amount, 0, ',', '.') }} đ</td>
                        <td class="text-end">
                            <a href="{{ url('/my-orders/' . $ord->id) }}" class="btn-crumbo-outline py-1 px-3">
                                Xem tiến trình <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
