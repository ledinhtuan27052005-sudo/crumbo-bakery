@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Đặt Bánh (7 Trạng Thái) — CRUMBO Quản Trị')

@section('content')
@php
    $orderStatusLabels = config('food_ordering.order_statuses', []);
    $paymentStatusLabels = config('food_ordering.payment_statuses', []);
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">QUẢN LÝ ĐƠN HÀNG &amp; THANH TOÁN</span>
        <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ ĐƠN HÀNG &amp; ĐỐI SOÁT THANH TOÁN</h2>
    </div>
    <a href="{{ url('/admin/orders/kanban') }}" class="btn-crumbo-caramel">
        <i class="bi bi-kanban"></i> Mở Bảng Điều Phối 4 Cột
    </a>
</div>

<div class="crumbo-section-card mb-3">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Tìm mã đơn, tên hoặc SĐT...">
        </div>
        <div class="col-md-3">
            <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Trạng thái đơn --</option>
                @foreach(config('food_ordering.order_statuses') as $stKey => $stLabel)
                    <option value="{{ $stKey }}" {{ request('order_status') === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Trạng thái TT --</option>
                @foreach(config('food_ordering.payment_statuses') as $payKey => $payLabel)
                    <option value="{{ $payKey }}" {{ request('payment_status') === $payKey ? 'selected' : '' }}>{{ $payLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3 flex-grow-1 text-nowrap"><i class="bi bi-search"></i> Lọc</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2 flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="min-width:32px;" title="Đặt lại"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="crumbo-section-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="small text-muted text-uppercase">
                    <th>STT</th>
                    <th>Mã đơn</th>
                    <th>Người nhận &amp; SĐT</th>
                    <th>Giao</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th class="text-end">Tổng tiền</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $ord)
                    <tr>
                        <td class="fw-bold text-nowrap">#{{ $loop->iteration }}</td>
                        <td class="fw-bold text-nowrap">{{ $ord->order_code }}</td>
                        <td class="small">
                            <div class="fw-bold">{{ $ord->receiver_name }}</div>
                            <div class="text-muted">{{ $ord->receiver_phone }}</div>
                        </td>
                        <td class="small text-nowrap">{{ $ord->delivery_time_type === 'scheduled' ? 'Hẹn giờ' : 'Giao ngay' }}</td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill px-2 py-1 {{ $ord->order_status === 'completed' ? 'bg-success' : ($ord->order_status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $orderStatusLabels[$ord->order_status] ?? $ord->order_status }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill px-2 py-1 {{ $ord->payment_status === 'refund_pending' ? 'bg-danger' : 'bg-light text-dark border' }}">
                                {{ strtoupper($ord->payment_method) }} • {{ $paymentStatusLabels[$ord->payment_status] ?? $ord->payment_status }}
                            </span>
                        </td>
                        <td class="text-end fw-bold text-nowrap" style="color:#c9733b;">{{ number_format($ord->total_amount, 0, ',', '.') }} đ</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/admin/orders/' . $ord->id) }}" class="btn btn-sm btn-dark rounded-pill me-1">Chi tiết</a>
                            <a href="{{ url('/admin/orders/' . $ord->id . '/invoice') }}" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-printer"></i> In</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
