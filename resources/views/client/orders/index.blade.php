@extends('layouts.client')

@section('title', 'Lịch Sử Đơn Đặt Bánh — Tiệm Bánh CRUMBO')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="crumbo-display fs-2 mb-0">ĐƠN ĐẶT BÁNH CỦA TÔI</h1>
    </div>
    <form action="{{ url('/my-orders') }}" method="GET" class="d-flex gap-2 w-100" style="max-width: 360px;">
        <input type="text" name="order_code" value="{{ request('order_code') }}" class="form-control form-control-sm" placeholder="Tìm mã đơn ORD-...">
        <button class="btn-crumbo-dark py-2 px-3 text-nowrap flex-shrink-0"><i class="bi bi-search"></i> Tra cứu</button>
    </form>
</div>

<!-- Bộ lọc 7 trạng thái đơn hàng -->
@php
    $curSt = request('status');
    $orderStatusLabels = config('food_ordering.order_statuses', []);
    $paymentStatusLabels = config('food_ordering.payment_statuses', []);
@endphp
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ url('/my-orders') }}" class="btn-crumbo-outline {{ !$curSt ? 'active' : 'bg-white' }}">Tất cả đơn ({{ $orders->count() }})</a>
    <a href="{{ url('/my-orders?status=pending') }}" class="btn-crumbo-outline {{ $curSt === 'pending' ? 'active' : 'bg-white' }}">1. Chờ xác nhận</a>
    <a href="{{ url('/my-orders?status=confirmed') }}" class="btn-crumbo-outline {{ $curSt === 'confirmed' ? 'active' : 'bg-white' }}">2. Đã xác nhận</a>
    <a href="{{ url('/my-orders?status=preparing') }}" class="btn-crumbo-outline {{ $curSt === 'preparing' ? 'active' : 'bg-white' }}">3. Đang làm bánh</a>
    <a href="{{ url('/my-orders?status=ready_to_ship') }}" class="btn-crumbo-outline {{ in_array($curSt, ['ready_to_ship', 'ready_for_delivery']) ? 'active' : 'bg-white' }}">4. Chờ Shipper</a>
    <a href="{{ url('/my-orders?status=shipping') }}" class="btn-crumbo-outline {{ in_array($curSt, ['shipping', 'delivering']) ? 'active' : 'bg-white' }}">5. Đang giao</a>
    <a href="{{ url('/my-orders?status=completed') }}" class="btn-crumbo-outline {{ $curSt === 'completed' ? 'active' : 'bg-white' }}">6. Hoàn thành</a>
    <a href="{{ url('/my-orders?status=cancelled') }}" class="btn-crumbo-outline {{ $curSt === 'cancelled' ? 'active' : 'bg-white' }}">7. Đã hủy</a>
</div>

<div class="crumbo-section-card">
    <!-- Bảng đầy đủ cho màn hình Desktop rộng (>= 992px), tối ưu không tràn ngang -->
    <div class="table-responsive d-none d-lg-block">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr class="small text-uppercase text-muted">
                    <th>STT</th>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Người nhận &amp; Địa chỉ</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th class="text-end">Tổng tiền</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $ord)
                    <tr>
                        <td class="fw-bold small text-nowrap">#{{ $loop->iteration }}</td>
                        <td class="fw-bold small text-nowrap">{{ $ord->order_code }}</td>
                        <td class="small text-muted text-nowrap">{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '14/11/2026 09:30' }}</td>
                        <td class="small" style="min-width:150px;max-width:210px;">
                            <div class="fw-semibold text-truncate">{{ $ord->receiver_name }} ({{ $ord->receiver_phone }})</div>
                            <div class="text-muted text-truncate">{{ \Illuminate\Support\Str::limit($ord->shipping_address, 38) }}</div>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill px-2 py-1 {{ $ord->order_status === 'completed' ? 'bg-success' : ($ord->order_status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $orderStatusLabels[$ord->order_status] ?? $ord->order_status }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill px-2 py-1 bg-light text-dark border">
                                {{ strtoupper($ord->payment_method) }} • {{ $paymentStatusLabels[$ord->payment_status] ?? $ord->payment_status }}
                            </span>
                        </td>
                        <td class="text-end fw-bold small text-nowrap" style="color:#c9733b;">{{ number_format($ord->total_amount, 0, ',', '.') }} đ</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/my-orders/' . $ord->id) }}" class="btn-crumbo-outline py-1 px-2 small text-nowrap">
                                Xem tiến trình <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Không tìm thấy đơn hàng nào phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Giao diện thẻ gọn gàng cho Tablet & Mobile (< 992px), không tràn ngang -->
    <div class="d-lg-none d-flex flex-column gap-3">
        @forelse($orders as $ord)
            <div class="p-3 rounded-4 border" style="background:#fbf5ee;border-color:#eadbcf !important;">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="fw-bold text-dark">{{ $ord->order_code }}</div>
                    <span class="badge rounded-pill px-2 py-1 {{ $ord->order_status === 'completed' ? 'bg-success' : ($ord->order_status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                        {{ $orderStatusLabels[$ord->order_status] ?? $ord->order_status }}
                    </span>
                </div>
                <div class="small text-muted mb-1">
                    <i class="bi bi-clock me-1"></i>{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '14/11/2026 09:30' }}
                </div>
                <div class="small mb-2">
                    <div class="fw-semibold">{{ $ord->receiver_name }} ({{ $ord->receiver_phone }})</div>
                    <div class="text-muted">{{ \Illuminate\Support\Str::limit($ord->shipping_address, 65) }}</div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                    <div>
                        <span class="badge rounded-pill bg-white text-dark border me-1">{{ strtoupper($ord->payment_method) }} • {{ $paymentStatusLabels[$ord->payment_status] ?? $ord->payment_status }}</span>
                    </div>
                    <div class="fw-bold text-nowrap" style="color:#c9733b;">{{ number_format($ord->total_amount, 0, ',', '.') }} đ</div>
                </div>
                <a href="{{ url('/my-orders/' . $ord->id) }}" class="btn-crumbo-outline bg-white w-100 justify-content-center py-2 mt-2">
                    Xem tiến trình <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @empty
            <div class="text-center text-muted py-4 small">Không tìm thấy đơn hàng nào phù hợp.</div>
        @endforelse
    </div>
</div>
@endsection
