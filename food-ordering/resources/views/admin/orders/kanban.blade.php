@extends('layouts.admin')

@section('title', 'Bảng Điều Phối Bếp Bánh Kanban 4 Cột — CRUMBO Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 4 — ACTIVE KITCHEN KANBAN BOARD</span>
        <h2 class="crumbo-display fs-3 mb-0">BẢNG ĐIỀU PHỐI ĐƠN BÁNH TRỰC QUAN (4 CỘT ĐANG XỬ LÝ)</h2>
    </div>
    <a href="{{ url('/admin/orders') }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-table"></i> Chuyển sang Dạng Bảng
    </a>
</div>

<div class="row g-3">
    <!-- Cột 1: Chờ xác nhận (pending) -->
    <div class="col-md-6 col-xl-3">
        <div class="p-3 rounded-4 h-100" style="background:#fff;border-top:5px solid #f59e0b;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="crumbo-display mb-0">1. CHỜ XÁC NHẬN</h6>
                <span class="badge bg-warning text-dark">{{ $orders->where('order_status', 'pending')->count() }} đơn</span>
            </div>
            @forelse($orders->where('order_status', 'pending') as $o)
                <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <a href="{{ url('/admin/orders/' . $o->id) }}" class="text-dark text-decoration-none">{{ $o->order_code }}</a>
                        <span class="text-danger">{{ number_format($o->total_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="small fw-semibold mb-1">{{ $o->receiver_name }} • {{ $o->receiver_phone }}</div>
                    <div class="small text-muted mb-2"><i class="bi bi-pencil-square text-danger"></i> {{ $o->order_note ?? 'Kiểm tra nguyên liệu & xác nhận đơn' }}</div>
                    <form action="{{ route('admin.orders.status', $o->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="to_status" value="preparing">
                        <input type="hidden" name="note" value="Tiệm bánh xác nhận đơn & chuyển bếp chuẩn bị bánh">
                        <button type="submit" class="btn btn-sm btn-dark rounded-pill w-100">Nhận đơn &rarr; Làm bánh</button>
                    </form>
                </div>
            @empty
                <div class="small text-muted text-center py-4">Không có đơn chờ xác nhận</div>
            @endforelse
        </div>
    </div>

    <!-- Cột 2: Đang làm bánh & trang trí (confirmed / preparing) -->
    <div class="col-md-6 col-xl-3">
        <div class="p-3 rounded-4 h-100" style="background:#fff;border-top:5px solid #3b82f6;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="crumbo-display mb-0">2. BẾP ĐANG LÀM BÁNH</h6>
                <span class="badge bg-primary">{{ $orders->whereIn('order_status', ['confirmed', 'preparing'])->count() }} đơn</span>
            </div>
            @forelse($orders->whereIn('order_status', ['confirmed', 'preparing']) as $o)
                <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <a href="{{ url('/admin/orders/' . $o->id) }}" class="text-dark text-decoration-none">{{ $o->order_code }}</a>
                        <span style="color:#c9733b;">{{ number_format($o->total_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="small fw-semibold mb-1">{{ $o->receiver_name }}</div>
                    <div class="small text-danger mb-2"><i class="bi bi-cake2-fill"></i> Đang bắt kem &amp; đóng hộp giữ lạnh</div>
                    <form action="{{ route('admin.orders.status', $o->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="to_status" value="ready_to_ship">
                        <input type="hidden" name="note" value="Đã đóng hộp giữ lạnh xong, chờ Shipper nhận bánh">
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill w-100">Xong bánh &rarr; Chờ giao</button>
                    </form>
                </div>
            @empty
                <div class="small text-muted text-center py-4">Bếp đang trống đơn</div>
            @endforelse
        </div>
    </div>

    <!-- Cột 3: Chờ Shipper lấy bánh (ready_to_ship) -->
    <div class="col-md-6 col-xl-3">
        <div class="p-3 rounded-4 h-100" style="background:#fff;border-top:5px solid #8b5cf6;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="crumbo-display mb-0">3. CHỜ SHIPPER LẤY</h6>
                <span class="badge" style="background:#8b5cf6;">{{ $orders->where('order_status', 'ready_to_ship')->count() }} đơn</span>
            </div>
            @forelse($orders->where('order_status', 'ready_to_ship') as $o)
                <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <a href="{{ url('/admin/orders/' . $o->id) }}" class="text-dark text-decoration-none">{{ $o->order_code }}</a>
                        <span>{{ number_format($o->total_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="small fw-semibold mb-1">{{ $o->receiver_name }} • {{ $o->receiver_phone }}</div>
                    <div class="small text-muted mb-2">Đã đóng gói kèm đá khô giữ lạnh</div>
                    <form action="{{ route('admin.orders.status', $o->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="to_status" value="shipping">
                        <input type="hidden" name="note" value="Shipper đã nhận hộp bánh và đang giao tới khách">
                        <button type="submit" class="btn btn-sm btn-dark rounded-pill w-100">Giao cho Shipper &rarr;</button>
                    </form>
                </div>
            @empty
                <div class="small text-muted text-center py-4">Chưa có đơn chờ giao</div>
            @endforelse
        </div>
    </div>

    <!-- Cột 4: Đang giao bánh (shipping) -->
    <div class="col-md-6 col-xl-3">
        <div class="p-3 rounded-4 h-100" style="background:#fff;border-top:5px solid #16a34a;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="crumbo-display mb-0">4. ĐANG GIAO BÁNH</h6>
                <span class="badge bg-success">{{ $orders->where('order_status', 'shipping')->count() }} đơn</span>
            </div>
            @forelse($orders->where('order_status', 'shipping') as $o)
                <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between small fw-bold mb-1">
                        <a href="{{ url('/admin/orders/' . $o->id) }}" class="text-dark text-decoration-none">{{ $o->order_code }}</a>
                        <span>{{ number_format($o->total_amount, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="small fw-semibold mb-1">{{ $o->receiver_name }}</div>
                    <div class="small text-success mb-2"><i class="bi bi-bicycle"></i> Shipper đang di chuyển...</div>
                    <form action="{{ route('admin.orders.status', $o->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="to_status" value="completed">
                        <input type="hidden" name="note" value="Giao bánh thành công và đã đối soát thanh toán">
                        <button type="submit" class="btn btn-sm btn-success rounded-pill w-100">Hoàn tất đơn (Completed)</button>
                    </form>
                </div>
            @empty
                <div class="small text-muted text-center py-4">Không có đơn đang giao</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
