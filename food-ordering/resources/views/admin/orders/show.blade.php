@extends('layouts.admin')

@section('title', 'Xử Lý Đơn Hàng ' . $order->order_code . ' — CRUMBO Admin')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ url('/admin/orders') }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-arrow-left"></i> Danh sách đơn hàng
    </a>
    <div class="d-flex gap-2">
        <a href="{{ url('/admin/orders/' . $order->id . '/invoice') }}" class="btn-crumbo-dark py-2">
            <i class="bi bi-printer-fill"></i> In Hóa Đơn Bếp &amp; Shipper
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Cột trái: Chi tiết món bánh + Ghi chú riêng từng món -->
    <div class="col-lg-7">
        <div class="crumbo-section-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="crumbo-display fs-4 mb-0">ĐƠN HÀNG {{ $order->order_code }}</h4>
                <span class="badge bg-warning text-dark fs-6">{{ $order->order_status }}</span>
            </div>
            <p class="small text-muted mb-3">
                <strong>Người nhận:</strong> {{ $order->receiver_name }} ({{ $order->receiver_phone }}) — {{ $order->shipping_address }}<br>
                <strong>Ghi chú đơn (<code>order_note</code>):</strong> {{ $order->order_note ?? 'Không có ghi chú chung' }}
            </p>

            @foreach($order->items as $item)
                <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-2" style="background:#fbf5ee;">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset($item->food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" class="rounded-3 object-fit-contain p-1" style="width:62px;height:62px;" alt="Cake">
                        <div>
                            <div class="fw-bold">{{ $item->quantity }}x {{ $item->food_name }}</div>
                            @if($item->item_note)
                                <div class="small text-danger fw-bold"><i class="bi bi-exclamation-diamond-fill"></i> Ghi chú bếp bánh: {{ $item->item_note }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="fw-bold">{{ number_format($item->line_total, 0, ',', '.') }} đ</div>
                </div>
            @endforeach

            @if($order->order_status === 'cancelled' && $order->cancel_reason)
                <div class="alert alert-danger rounded-3 mt-3 mb-0 small">
                    <strong><i class="bi bi-x-circle-fill me-1"></i>Đơn đã hủy ({{ $order->cancelled_by === 'admin' ? 'Quản trị viên' : 'Khách hàng' }}):</strong>
                    {{ $order->cancel_reason }}
                </div>
            @endif
        </div>

        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-5 mb-3"><i class="bi bi-clock-history me-1 text-warning"></i>NHẬT KÝ LỊCH SỬ TRẠNG THÁI ĐƠN</h4>
            @forelse($order->statusHistories->sortByDesc('id') as $hist)
                <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom small">
                    <div>
                        <span class="badge bg-dark me-1">{{ $hist->new_status }}</span>
                        <span>{{ $hist->note }}</span>
                    </div>
                    <span class="text-muted text-nowrap">{{ $hist->created_at ? \Carbon\Carbon::parse($hist->created_at)->format('d/m/Y H:i') : '' }}</span>
                </div>
            @empty
                <p class="small text-muted mb-0">Chưa có lịch sử chuyển trạng thái.</p>
            @endforelse
        </div>
    </div>

    <!-- Cột phải: Chuyển trạng thái 7 bước + Hủy đơn + Xác nhận Hoàn tiền -->
    <div class="col-lg-5">
        @if(!in_array($order->order_status, ['completed', 'cancelled'], true))
            <div class="crumbo-section-card mb-3">
                <h4 class="crumbo-display fs-5 mb-3">1. CHUYỂN TRẠNG THÁI ĐƠN (7 BƯỚC)</h4>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Trạng thái kế tiếp hợp lệ</label>
                        <select name="to_status" class="form-select">
                            <option value="confirmed" {{ $order->order_status === 'pending' ? 'selected' : '' }}>2. Đã xác nhận đơn (confirmed)</option>
                            <option value="preparing" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>3. Bếp đang làm bánh (preparing)</option>
                            <option value="ready_to_ship" {{ $order->order_status === 'preparing' ? 'selected' : '' }}>4. Sẵn sàng giao hàng (ready_to_ship)</option>
                            <option value="shipping" {{ $order->order_status === 'ready_to_ship' ? 'selected' : '' }}>5. Đang giao hàng (shipping)</option>
                            <option value="completed" {{ $order->order_status === 'shipping' ? 'selected' : '' }}>6. Hoàn tất giao bánh (completed)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Ghi chú xử lý (tùy chọn)</label>
                        <textarea name="note" rows="2" class="form-control" placeholder="Nhập ghi chú xử lý cho bếp / khách hàng..."></textarea>
                    </div>
                    <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center">
                        <i class="bi bi-check2-square"></i> CẬP NHẬT TRẠNG THÁI &amp; GHI LOG
                    </button>
                </form>
            </div>

            <div class="crumbo-section-card border border-danger-subtle mb-3" style="background: #fff8f8;">
                <h4 class="crumbo-display fs-5 text-danger mb-2">
                    <i class="bi bi-x-octagon-fill me-1"></i> HỦY / TỪ CHỐI ĐƠN HÀNG
                </h4>
                <p class="small text-muted mb-2">Dùng khi khách gọi điện báo hủy hoặc bếp hết nguyên liệu. Nếu đơn đã thanh toán VNPay sẽ tự động chuyển sang <strong>Chờ hoàn tiền</strong>.</p>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng {{ $order->order_code }} không?');">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="to_status" value="cancelled">
                    <div class="mb-2">
                        <label class="form-label fw-bold small text-danger">Lý do hủy đơn *</label>
                        <textarea name="note" rows="2" class="form-control form-control-sm" placeholder="VD: Khách hàng gọi điện xin hủy đơn / Hết cốt bánh..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-bold py-2">
                        <i class="bi bi-x-circle-fill me-1"></i> XÁC NHẬN HỦY ĐƠN HÀNG NÀY
                    </button>
                </form>
            </div>
        @else
            <div class="crumbo-section-card mb-3">
                <div class="small fw-bold {{ $order->order_status === 'completed' ? 'text-success' : 'text-danger' }}">
                    <i class="bi bi-{{ $order->order_status === 'completed' ? 'check-circle-fill' : 'x-circle-fill' }} me-1"></i>
                    Đơn hàng đã kết thúc ở trạng thái: <strong>{{ strtoupper($order->order_status) }}</strong>.
                </div>
            </div>
        @endif

        <div class="crumbo-section-card border border-2 border-danger mb-0">
            <span class="badge bg-danger mb-2">QUẢN LÝ HOÀN TIỀN (BẢNG PAYMENTS)</span>
            <h4 class="crumbo-display fs-5 mb-2">2. ĐỐI SOÁT &amp; XÁC NHẬN HOÀN TIỀN</h4>
            <p class="small text-muted mb-3">
                Trạng thái thanh toán hiện tại: <strong class="text-danger">{{ strtoupper($order->payment_status) }}</strong> ({{ strtoupper($order->payment_method) }}).<br>
                Khi đơn đã thanh toán Online bị hủy, hệ thống tự động chuyển về <code>refund_pending</code> để Admin đối soát hoàn tiền.
            </p>
            <form action="{{ route('admin.orders.refund', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="text" name="refund_note" class="form-control form-control-sm mb-2" value="Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng">
                <button type="submit" class="btn btn-danger w-100 rounded-4 fw-bold py-2">
                    <i class="bi bi-cash-coin me-1"></i> XÁC NHẬN ĐÃ HOÀN TIỀN / ĐÃ THU TIỀN
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
