@extends('layouts.client')

@section('title', 'Chi Tiết Đơn Hàng ' . $order->order_code . ' — Tiệm Bánh CRUMBO')

@section('content')
@php
    $orderStatusLabels = config('food_ordering.order_statuses', []);
    $paymentStatusLabels = config('food_ordering.payment_statuses', []);
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ url('/my-orders') }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-arrow-left"></i> Danh sách đơn hàng
    </a>
</div>

<!-- Thanh tiến trình 7 trạng thái đơn hàng trực quan -->
<div class="crumbo-hero-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="crumbo-display fs-3 mb-0">MÃ ĐƠN: {{ $order->order_code }}</h2>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-dark px-3 py-2">Trạng thái đơn: {{ $orderStatusLabels[$order->order_status] ?? $order->order_status }}</span>
            <span class="badge bg-warning text-dark px-3 py-2">Thanh toán: {{ $paymentStatusLabels[$order->payment_status] ?? $order->payment_status }}</span>
            @if($order->payment && $order->payment->transaction_code)
                <span class="badge bg-primary px-3 py-2">Mã GD: {{ $order->payment->transaction_code }}</span>
            @endif
        </div>
    </div>

    @php
        $steps = [
            'pending'       => '1. Chờ xác nhận',
            'confirmed'     => '2. Đã xác nhận',
            'preparing'     => '3. Đang làm bánh',
            'ready_to_ship' => '4. Chờ giao hàng',
            'shipping'      => '5. Đang giao bánh',
            'completed'     => '6. Hoàn thành',
        ];
        if ($order->order_status === 'cancelled') {
            $steps['cancelled'] = '7. Đã hủy đơn';
        }
        $stepRanks = [
            'pending'       => 1,
            'confirmed'     => 2,
            'preparing'     => 3,
            'ready_to_ship' => 4,
            'shipping'      => 5,
            'completed'     => 6,
            'cancelled'     => 7,
        ];
        $curRank = $stepRanks[$order->order_status] ?? 1;
    @endphp
    <div class="crumbo-stepper mb-3">
        @foreach($steps as $key => $label)
            @php
                $isActive = $order->order_status === $key;
                $isDone = $order->order_status !== 'cancelled' && ($stepRanks[$key] ?? 99) < $curRank;
                $iconClass = $key === 'cancelled'
                    ? 'bi-x-circle-fill'
                    : ($isActive ? 'bi-record-circle-fill' : ($isDone ? 'bi-check-circle-fill' : 'bi-circle'));
            @endphp
            <div class="crumbo-step {{ $isActive ? 'active' : ($isDone ? 'done' : '') }}">
                <div class="mb-1"><i class="bi {{ $iconClass }}"></i></div>
                <div>{{ $label }}</div>
            </div>
        @endforeach
    </div>

    @if($order->payment_method === 'vnpay' && $order->payment_status === 'unpaid' && $order->order_status !== 'cancelled')
        <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 rounded-4 mb-0 mt-3 small">
            <div>
                <i class="bi bi-exclamation-circle-fill me-1"></i>
                Đơn hàng này chọn thanh toán <strong>VNPay</strong> nhưng chưa hoàn tất giao dịch.
            </div>
            <a href="{{ route('payment.vnpay', $order->id) }}" class="btn btn-sm btn-dark rounded-pill fw-bold px-3 text-nowrap">
                <i class="bi bi-qr-code-scan me-1"></i> Thanh toán VNPay ngay
            </a>
        </div>
    @endif
</div>

<div class="row g-4">
    <!-- Cột trái: Danh sách món bánh đã đặt + Lịch sử chuyển trạng thái -->
    <div class="col-lg-7">
        <div class="crumbo-section-card mb-4">
            <h4 class="crumbo-display fs-4 mb-3">DANH SÁCH MÓN BÁNH TRONG ĐƠN</h4>
            <div class="small text-muted mb-3 p-2 px-3 rounded-3 bg-light border">
                <strong>Hình thức giao:</strong>
                @if($order->delivery_type === 'scheduled' && $order->delivery_time)
                    <span class="badge bg-dark ms-1"><i class="bi bi-calendar-event me-1"></i>Hẹn giờ giao: {{ $order->delivery_time->format('d/m/Y H:i') }}</span>
                @else
                    <span>Giao ngay (30 – 45 phút)</span>
                @endif
                @if($order->order_note)
                    <br><strong>Ghi chú giao bánh:</strong> {{ $order->order_note }}
                @endif
            </div>
            @foreach($order->items as $item)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 rounded-4 mb-2" style="background:#fbf5ee;">
                    <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                        <img src="{{ asset($item->food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" class="rounded-3 object-fit-contain p-1 flex-shrink-0" style="width:62px;height:62px;" alt="{{ $item->food_name }}">
                        <div class="min-w-0">
                            <div class="fw-bold">{{ $item->quantity }}x {{ $item->food_name }}</div>
                            @if($item->options && $item->options->count() > 0)
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    @foreach($item->options as $opt)
                                        <span class="badge bg-warning-subtle text-dark border">{{ $opt->option_name }} (+{{ number_format($opt->extra_price, 0, ',', '.') }}đ)</span>
                                    @endforeach
                                </div>
                            @endif
                            @if($item->item_note)
                                <div class="small text-danger fw-semibold mt-1"><i class="bi bi-pencil-square"></i> Ghi chú riêng: {{ $item->item_note }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="fw-bold text-nowrap">{{ number_format($item->line_total, 0, ',', '.') }} đ</div>
                </div>
            @endforeach

            <hr>
            <div class="d-flex justify-content-between small mb-1"><span>Tạm tính:</span><strong>{{ number_format($order->subtotal, 0, ',', '.') }} đ</strong></div>
            <div class="d-flex justify-content-between small mb-1"><span>Phí giao bánh:</span><strong>{{ number_format($order->shipping_fee, 0, ',', '.') }} đ</strong></div>
            <div class="d-flex justify-content-between small mb-2 text-danger"><span>Giảm giá:</span><strong>-{{ number_format($order->discount_amount, 0, ',', '.') }} đ</strong></div>
            <div class="d-flex justify-content-between align-items-baseline pt-2 border-top">
                <span class="fw-bold">Tổng thanh toán:</span>
                <span class="crumbo-display fs-3" style="color:#c9733b;">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
            </div>
        </div>

        <!-- Nhật ký trạng thái -->
        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-5 mb-3">NHẬT KÝ THAY ĐỔI TRẠNG THÁI</h4>
            @foreach($order->statusHistories as $his)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 py-2 border-bottom small">
                    <div class="min-w-0">
                        <span class="badge bg-secondary">{{ $his->from_status ? ($orderStatusLabels[$his->from_status] ?? $his->from_status) : 'Khởi tạo' }}</span>
                        <i class="bi bi-arrow-right mx-1"></i>
                        <span class="badge bg-success">{{ $orderStatusLabels[$his->to_status] ?? $his->to_status }}</span>
                        <span class="ms-1 ms-sm-2 d-inline-block">{{ $his->note }}</span>
                    </div>
                    <span class="text-muted text-nowrap">{{ $his->created_at }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Cột phải: Khối Hủy đơn HOẶC Khối Đánh giá 1-5 sao -->
    <div class="col-lg-5">
        @if($order->canCustomerCancel())
            <div class="crumbo-section-card border border-2 border-danger mb-4">
                <h4 class="crumbo-display fs-4 mb-2">HỦY ĐƠN ĐẶT BÁNH</h4>
                <p class="small text-muted mb-3">
                    Đơn hàng đang ở trạng thái <strong>{{ $orderStatusLabels[$order->order_status] ?? $order->order_status }}</strong> nên bạn có thể hủy trực tiếp bên dưới.
                </p>
                <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Lý do hủy đơn (Bắt buộc):</label>
                        <textarea name="cancel_reason" rows="2" class="form-control" placeholder="VD: Muốn đổi sang mẫu bánh sinh nhật khác hoặc thay đổi giờ nhận..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 rounded-4 py-2 fw-bold">
                        <i class="bi bi-x-octagon-fill me-1"></i> XÁC NHẬN HỦY ĐƠN HÀNG
                    </button>
                </form>
            </div>
        @endif

        @if($order->order_status === 'completed')
            @php
                $reviewedFoodIds = \App\Models\Review::where('order_id', $order->id)
                    ->where('user_id', auth()->id() ?? $order->user_id)
                    ->pluck('food_id')
                    ->toArray();
            @endphp
            <div class="crumbo-section-card border border-2 border-warning mb-0">
                <h4 class="crumbo-display fs-4 mb-2">ĐÁNH GIÁ CHẤT LƯỢNG BÁNH</h4>
                <p class="small text-muted mb-3">
                    Cảm ơn bạn đã thưởng thức bánh tại <strong>CRUMBO</strong>. Hãy để lại đánh giá 1–5 sao cho món bánh bạn đã đặt nhé!
                </p>
                <form action="{{ route('orders.reviews.store', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Chọn món bánh trong đơn để đánh giá</label>
                        <select name="food_id" class="form-select">
                            @foreach($order->items as $item)
                                @php $isReviewed = in_array($item->food_id, $reviewedFoodIds, true); @endphp
                                <option value="{{ $item->food_id }}">
                                    {{ $item->food_name }}{{ $isReviewed ? ' (Đã đánh giá)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Mức điểm hài lòng (1 - 5 sao)</label>
                        <select name="rating" class="form-select">
                            <option value="5" selected>5 Sao — Tuyệt vời, bánh tươi ngon xuất sắc</option>
                            <option value="4">4 Sao — Bánh ngon, giao đúng giờ</option>
                            <option value="3">3 Sao — Khá ổn</option>
                            <option value="2">2 Sao — Chưa hài lòng lắm</option>
                            <option value="1">1 Sao — Cần cải thiện nhiều</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nhận xét thực tế của bạn</label>
                        <textarea name="comment" rows="3" class="form-control" placeholder="Chia sẻ cảm nhận về độ mềm của cốt bánh, vị kem và quy cách đóng gói...">Bánh kem tươi mềm mịn, trang trí dâu tây rất đẹp mắt!</textarea>
                    </div>
                    <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center py-3">
                        <i class="bi bi-send-check-fill"></i> GỬI ĐÁNH GIÁ CỦA BẠN
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
