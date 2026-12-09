@extends('layouts.admin')

@section('title', 'Xử Lý Đơn Hàng ' . $order->order_code . ' — CRUMBO Quản Trị')

@section('content')
@php
    $orderStatusLabels = config('food_ordering.order_statuses', []);
    $paymentStatusLabels = config('food_ordering.payment_statuses', []);
@endphp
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
                <span class="badge {{ $order->order_status === 'completed' ? 'bg-success text-white' : ($order->order_status === 'cancelled' ? 'bg-danger text-white' : 'bg-warning text-dark') }} fs-6">
                    {{ $orderStatusLabels[$order->order_status] ?? $order->order_status }}
                </span>
            </div>
            <p class="small text-muted mb-3">
                <strong>Người nhận:</strong> {{ $order->receiver_name }} ({{ $order->receiver_phone }}) — {{ $order->shipping_address }}<br>
                <strong>Hình thức giao:</strong>
                @if($order->delivery_type === 'scheduled' && $order->delivery_time)
                    <span class="badge bg-primary text-white"><i class="bi bi-calendar-event me-1"></i>Hẹn giờ giao: {{ $order->delivery_time->format('d/m/Y H:i') }}</span>
                @else
                    <span class="badge bg-light text-dark border">Giao ngay</span>
                @endif
                <br>
                <strong>Ghi chú đơn hàng:</strong> {{ $order->order_note ?? 'Không có ghi chú chung' }}
            </p>

            @foreach($order->items as $item)
                <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-2" style="background:#fbf5ee;">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset($item->food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" class="rounded-3 object-fit-contain p-1" style="width:62px;height:62px;" alt="Cake">
                        <div>
                            <div class="fw-bold">{{ $item->quantity }}x {{ $item->food_name }}</div>
                            @if($item->options && $item->options->count() > 0)
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @foreach($item->options as $opt)
                                        <span class="badge bg-warning-subtle text-dark border">{{ $opt->option_name }} (+{{ number_format($opt->extra_price, 0, ',', '.') }}đ)</span>
                                    @endforeach
                                </div>
                            @endif
                            @if($item->item_note)
                                <div class="small text-danger fw-bold mt-1"><i class="bi bi-exclamation-diamond-fill"></i> Ghi chú bếp bánh: {{ $item->item_note }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="fw-bold text-nowrap">{{ number_format($item->line_total, 0, ',', '.') }} đ</div>
                </div>
            @endforeach

            <div class="p-3 rounded-3 bg-light border mt-3 small">
                <div class="d-flex justify-content-between mb-1"><span>Tạm tính:</span><strong>{{ number_format($order->subtotal, 0, ',', '.') }} đ</strong></div>
                <div class="d-flex justify-content-between mb-1"><span>Phí giao bánh:</span><strong>{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</strong></div>
                <div class="d-flex justify-content-between mb-2 text-danger"><span>Giảm giá khuyến mãi:</span><strong>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</strong></div>
                <div class="d-flex justify-content-between align-items-baseline pt-2 border-top">
                    <span class="fw-bold">Tổng thanh toán thực thu:</span>
                    <strong class="fs-5" style="color:#c9733b;">{{ number_format($order->total_amount, 0, ',', '.') }} đ</strong>
                </div>
            </div>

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
                        <span class="badge bg-dark me-1">{{ $orderStatusLabels[$hist->new_status] ?? $hist->new_status }}</span>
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
                    @php
                        $forwardSteps = [
                            'confirmed'     => [2, '2. Đã xác nhận đơn'],
                            'preparing'     => [3, '3. Bếp đang làm bánh'],
                            'ready_to_ship' => [4, '4. Sẵn sàng giao hàng'],
                            'shipping'      => [5, '5. Đang giao hàng'],
                            'completed'     => [6, '6. Hoàn tất giao bánh'],
                        ];
                        $rankMap = ['pending' => 1, 'confirmed' => 2, 'preparing' => 3, 'ready_to_ship' => 4, 'shipping' => 5, 'completed' => 6];
                        $curRank = $rankMap[$order->order_status] ?? 1;
                        $nextRank = $curRank + 1;
                    @endphp
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Trạng thái kế tiếp hợp lệ</label>
                        <select name="to_status" class="form-select">
                            @foreach($forwardSteps as $stKey => [$stRank, $stLabel])
                                @if($stRank > $curRank)
                                    <option value="{{ $stKey }}" {{ $stRank === $nextRank ? 'selected' : '' }}>{{ $stLabel }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Ghi chú xử lý (tùy chọn)</label>
                        <textarea name="note" rows="2" class="form-control" placeholder="Nhập ghi chú xử lý cho bếp / khách hàng..."></textarea>
                    </div>
                    <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center">
                        <i class="bi bi-check2-square"></i> CẬP NHẬT TRẠNG THÁI &amp; LƯU NHẬT KÝ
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
                    Đơn hàng đã kết thúc ở trạng thái: <strong>{{ $orderStatusLabels[$order->order_status] ?? $order->order_status }}</strong>.
                </div>
            </div>
        @endif

        <div class="crumbo-section-card border border-2 {{ $order->payment_status === 'refund_pending' ? 'border-danger' : 'border-secondary-subtle' }} mb-0">
            <span class="badge {{ $order->payment_status === 'refund_pending' ? 'bg-danger' : ($order->payment_status === 'paid' ? 'bg-success' : ($order->payment_status === 'refunded' ? 'bg-info text-dark' : 'bg-secondary')) }} mb-2">
                QUẢN LÝ THANH TOÁN &amp; HOÀN TIỀN
            </span>
            <h4 class="crumbo-display fs-5 mb-2">2. ĐỐI SOÁT &amp; XÁC NHẬN HOÀN TIỀN</h4>
            <p class="small text-muted mb-3">
                Trạng thái thanh toán hiện tại:
                <strong class="{{ $order->payment_status === 'refund_pending' ? 'text-danger' : ($order->payment_status === 'paid' ? 'text-success' : 'text-dark') }}">
                    {{ $paymentStatusLabels[$order->payment_status] ?? $order->payment_status }}
                </strong> ({{ strtoupper($order->payment_method) }}).
                @if($order->payment && $order->payment->transaction_code)
                    <br>Mã giao dịch ngân hàng: <code class="fw-bold">{{ $order->payment->transaction_code }}</code>
                @endif
                <br>Khi đơn đã thanh toán trực tuyến bị hủy, hệ thống tự động chuyển về <strong>Chờ hoàn tiền</strong> để Quản trị viên đối soát hoàn tiền.
            </p>

            @if($order->payment_status === 'refund_pending')
                @if(auth()->check() && auth()->user()->isAdmin())
                    <form action="{{ route('admin.orders.refund', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="refund_note" class="form-control form-control-sm mb-2" value="Đã chuyển khoản hoàn tiền qua VNPay cho khách hàng">
                        <button type="submit" class="btn btn-success w-100 rounded-4 fw-bold py-2">
                            <i class="bi bi-cash-coin me-1"></i> XÁC NHẬN ĐÃ HOÀN TIỀN CHO KHÁCH
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning rounded-3 mb-0 small py-2">
                        <i class="bi bi-shield-lock-fill me-1"></i> Đơn đang chờ hoàn tiền. Chỉ <strong>Quản trị viên</strong> mới có quyền đối soát và xác nhận hoàn tiền.
                    </div>
                @endif
            @elseif($order->order_status !== 'cancelled' && $order->payment_status === 'unpaid')
                @if(auth()->check() && auth()->user()->isAdmin())
                    <form action="{{ route('admin.orders.refund', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="refund_note" class="form-control form-control-sm mb-2" value="Đã xác nhận thu tiền đơn hàng {{ $order->order_code }}">
                        <button type="submit" class="btn btn-dark w-100 rounded-4 fw-bold py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> XÁC NHẬN ĐÃ THU TIỀN ({{ strtoupper($order->payment_method) }})
                        </button>
                    </form>
                @else
                    <div class="alert alert-light border rounded-3 mb-0 small py-2 text-muted">
                        <i class="bi bi-info-circle me-1"></i> Thanh toán sẽ tự động ghi nhận khi hoàn tất đơn hàng (hoặc do Chủ tiệm đối soát).
                    </div>
                @endif
            @elseif($order->payment_status === 'refunded')
                <div class="alert alert-info rounded-3 mb-0 small py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Đơn hàng này đã hoàn tất hoàn tiền cho khách hàng.
                </div>
            @elseif($order->payment_status === 'paid')
                <div class="alert alert-success rounded-3 mb-0 small py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> Đơn hàng này đã được thanh toán đầy đủ.
                </div>
            @else
                <div class="alert alert-secondary rounded-3 mb-0 small py-2">
                    <i class="bi bi-info-circle-fill me-1"></i> Đơn hàng chưa thu tiền và đã hủy — không phát sinh yêu cầu hoàn tiền.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
