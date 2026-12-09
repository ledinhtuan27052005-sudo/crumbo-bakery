@extends('layouts.client')

@section('title', 'Chi Tiết Đơn Hàng ' . $order->order_code . ' — CRUMBO Patisserie')

@section('content')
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
        <div class="d-flex gap-2">
            <span class="badge bg-dark px-3 py-2">Trạng thái đơn: {{ strtoupper($order->order_status) }}</span>
            <span class="badge bg-warning text-dark px-3 py-2">Thanh toán: {{ strtoupper($order->payment_status) }}</span>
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
            'cancelled'     => '7. Đã hủy đơn',
        ];
    @endphp
    <div class="crumbo-stepper mb-3">
        @foreach($steps as $key => $label)
            <div class="crumbo-step {{ $order->order_status === $key ? 'active' : ($order->order_status === 'completed' && $key !== 'cancelled' ? 'done' : '') }}">
                <div class="mb-1"><i class="bi {{ $order->order_status === $key ? 'bi-record-circle-fill' : 'bi-check2-circle' }}"></i></div>
                <div>{{ $label }}</div>
            </div>
        @endforeach
    </div>
</div>

<div class="row g-4">
    <!-- Cột trái: Danh sách món bánh đã đặt + Lịch sử chuyển trạng thái -->
    <div class="col-lg-7">
        <div class="crumbo-section-card mb-4">
            <h4 class="crumbo-display fs-4 mb-3">DANH SÁCH MÓN BÁNH TRONG ĐƠN</h4>
            @foreach($order->items as $item)
                <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-2" style="background:#fbf5ee;">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset($item->food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" class="rounded-3 object-fit-contain p-1" style="width:68px;height:68px;" alt="{{ $item->food_name }}">
                        <div>
                            <div class="fw-bold">{{ $item->quantity }}x {{ $item->food_name }}</div>
                            @if($item->item_note)
                                <div class="small text-danger fw-semibold"><i class="bi bi-pencil-square"></i> Ghi chú riêng: {{ $item->item_note }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="fw-bold">{{ number_format($item->line_total, 0, ',', '.') }} đ</div>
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
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                    <div>
                        <span class="badge bg-secondary">{{ $his->from_status ?? 'khởi tạo' }}</span>
                        <i class="bi bi-arrow-right mx-1"></i>
                        <span class="badge bg-success">{{ $his->to_status }}</span>
                        <span class="ms-2">{{ $his->note }}</span>
                    </div>
                    <span class="text-muted">{{ $his->created_at }}</span>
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
                    Đơn hàng đang ở trạng thái <strong>{{ $order->order_status }}</strong> nên bạn có thể hủy trực tiếp bên dưới.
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
            <div class="crumbo-section-card border border-2 border-warning mb-0">
                <h4 class="crumbo-display fs-4 mb-2">ĐÁNH GIÁ CHẤT LƯỢNG BÁNH</h4>
                <p class="small text-muted mb-3">
                    Cảm ơn bạn đã thưởng thức bánh tại <strong>CRUMBO</strong>. Hãy để lại đánh giá cho món bánh bạn đã đặt nhé!
                </p>
                <form action="{{ route('orders.reviews.store', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Chọn món bánh trong đơn để đánh giá</label>
                        <select name="food_id" class="form-select">
                            @foreach($order->items as $item)
                                <option value="{{ $item->food_id }}">{{ $item->food_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Mức điểm hài lòng (1 - 5 sao)</label>
                        <select name="rating" class="form-select">
                            <option value="5" selected>5 Sao — Tuyệt vời, bánh tươi ngon xuất sắc</option>
                            <option value="4">4 Sao — Bánh ngon, giao đúng giờ</option>
                            <option value="3">3 Sao — Khá ổn</option>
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
