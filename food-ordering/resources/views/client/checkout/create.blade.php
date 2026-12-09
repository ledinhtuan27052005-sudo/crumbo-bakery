@extends('layouts.client')

@section('title', 'Thanh Toán & Đặt Giao Bánh — Tiệm Bánh CRUMBO')

@section('content')
<div class="mb-3">
    <a href="{{ url('/cart') }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-arrow-left"></i> Quay lại Giỏ bánh
    </a>
</div>

@php
    $defaultAddr = isset($addresses) ? $addresses->first() : null;
@endphp

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="crumbo-section-card mb-4">
                <h4 class="crumbo-display fs-4 mb-3">1. ĐỊA CHỈ NHẬN BÁNH &amp; THỜI GIAN GIAO</h4>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Chọn nhanh từ Sổ địa chỉ đã lưu:</label>
                    <select class="form-select" name="address_id" onchange="fillSelectedAddress(this)">
                        <option value="" {{ !$defaultAddr ? 'selected' : '' }}>-- Nhập địa chỉ giao bánh mới bên dưới --</option>
                        @if(isset($addresses) && $addresses->count() > 0)
                            @foreach($addresses as $addr)
                                <option value="{{ $addr->id }}"
                                    data-name="{{ $addr->receiver_name }}"
                                    data-phone="{{ $addr->receiver_phone }}"
                                    data-line="{{ $addr->address_line }}"
                                    {{ $addr->is_default ? 'selected' : '' }}>
                                    {{ $addr->is_default ? '[Mặc định] ' : '' }}{{ $addr->receiver_name }} — {{ $addr->receiver_phone }} — {{ $addr->address_line }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Họ tên người nhận bánh</label>
                        <input type="text" id="chkReceiverName" name="receiver_name" value="{{ old('receiver_name', $defaultAddr->receiver_name ?? ($user->full_name ?? '')) }}" placeholder="Nhập họ tên người nhận" class="form-control @error('receiver_name') is-invalid @enderror" required>
                        @error('receiver_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Số điện thoại nhận hàng</label>
                        <input type="text" id="chkReceiverPhone" name="receiver_phone" value="{{ old('receiver_phone', $defaultAddr->receiver_phone ?? ($user->phone ?? '')) }}" placeholder="VD: 0988123456" class="form-control @error('receiver_phone') is-invalid @enderror" required>
                        @error('receiver_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Địa chỉ giao bánh chi tiết</label>
                        <input type="text" id="chkShippingAddr" name="shipping_address" value="{{ old('shipping_address', $defaultAddr->address_line ?? '') }}" placeholder="Nhập số nhà, tên đường, phường/xã, quận/huyện..." class="form-control @error('shipping_address') is-invalid @enderror" required>
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Thời gian nhận bánh</label>
                        <select name="delivery_time_type" id="chkDeliveryType" class="form-select" onchange="toggleScheduledInput()">
                            <option value="immediate" {{ old('delivery_time_type', 'immediate') === 'immediate' ? 'selected' : '' }}>Giao ngay (30 - 45 phút có túi giữ lạnh)</option>
                            <option value="scheduled" {{ old('delivery_time_type') === 'scheduled' ? 'selected' : '' }}>Hẹn khung giờ giao bánh sinh nhật</option>
                        </select>
                    </div>
                    <div class="col-md-6 {{ old('delivery_time_type', 'immediate') === 'scheduled' ? '' : 'd-none' }}" id="chkScheduledWrap">
                        <label class="form-label fw-bold small">Khung giờ hẹn giao *</label>
                        <input type="datetime-local" id="chkScheduledAt" name="scheduled_at" value="{{ old('scheduled_at') }}" min="{{ now()->format('Y-m-d\TH:i') }}" class="form-control @error('scheduled_at') is-invalid @enderror">
                        @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Ghi chú giao bánh (không bắt buộc)</label>
                        <textarea name="order_note" rows="2" class="form-control" placeholder="VD: Gọi điện khi tới sảnh tòa nhà, giao nhẹ tay...">{{ old('order_note') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="crumbo-section-card mb-0">
                <h4 class="crumbo-display fs-4 mb-3">2. PHƯƠNG THỨC THANH TOÁN</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="p-3 rounded-4 border bg-white d-block h-100" style="cursor:pointer;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <input type="radio" name="payment_method" value="cod" class="form-check-input" checked>
                                <strong>Thanh toán tiền mặt (COD)</strong>
                            </div>
                            <p class="small text-muted mb-0">Kiểm tra bánh nguyên vẹn và thanh toán trực tiếp cho Shipper khi nhận bánh.</p>
                        </label>
                    </div>
                    <div class="col-md-6">
                        <label class="p-3 rounded-4 border bg-white d-block h-100" style="cursor:pointer;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <input type="radio" name="payment_method" value="vnpay" class="form-check-input">
                                <strong>Chuyển khoản QR / Ví VNPay</strong>
                            </div>
                            <p class="small text-muted mb-0">Thanh toán trực tuyến nhanh chóng qua mã QR hoặc ví điện tử VNPay.</p>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="crumbo-section-card mb-0">
                <h4 class="crumbo-display fs-4 mb-3">3. CHI TIẾT ĐƠN ĐẶT BÁNH</h4>

                @if(isset($cartItems))
                    @foreach($cartItems as $item)
                        @php
                            $food = $item->food;
                            $extra = 0;
                            if (is_array($item->selected_options)) {
                                foreach ($item->selected_options as $opt) {
                                    $extra += (float) ($opt['extra_price'] ?? 0);
                                }
                            }
                            $lineTotal = (($food ? $food->effectivePrice() : 0) + $extra) * $item->quantity;
                        @endphp
                        <div class="d-flex align-items-center gap-2 gap-sm-3 pb-3 mb-3 border-bottom">
                            <div class="thumb-3d-badge flex-shrink-0" style="width:60px;height:60px;">
                                <img src="{{ asset($food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" alt="{{ $food->name ?? 'Cake' }}">
                            </div>
                            <div class="flex-grow-1 min-w-0 small">
                                <div class="fw-bold text-break">{{ $item->quantity }}x {{ $food->name ?? 'Bánh CRUMBO' }}</div>
                                @if(!empty($item->selected_options) && is_array($item->selected_options))
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        @foreach($item->selected_options as $opt)
                                            <span class="badge bg-warning-subtle text-dark border">{{ $opt['name'] ?? 'Tùy chọn' }} (+{{ number_format($opt['extra_price'] ?? 0, 0, ',', '.') }}đ)</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if($item->item_note)
                                    <div class="text-muted mt-1 text-break">Ghi chú: {{ $item->item_note }}</div>
                                @endif
                            </div>
                            <div class="fw-bold small text-nowrap flex-shrink-0">{{ number_format($lineTotal, 0, ',', '.') }}đ</div>
                        </div>
                    @endforeach
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold small">Mã giảm giá Khuyến mãi</label>
                    <div class="input-group">
                        <input type="text" id="couponInputBox" name="coupon_code" value="{{ $appliedCoupon->code ?? '' }}" placeholder="VD: CRUMBO20, SWEET10" class="form-control fw-bold text-uppercase">
                        <button type="button" onclick="submitApplyCoupon()" class="btn btn-dark fw-bold px-3">Áp dụng</button>
                    </div>
                    @if(isset($appliedCoupon) && ($discountAmount ?? 0) > 0)
                        <small class="text-success fw-semibold d-block mt-1">
                            <i class="bi bi-check-circle-fill"></i> Đã áp dụng mã <strong>{{ $appliedCoupon->code }}</strong> (Giảm {{ number_format($discountAmount, 0, ',', '.') }}đ)
                        </small>
                    @endif
                </div>

                <div class="p-3 rounded-4 mb-3 small" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <strong>{{ number_format($subtotal ?? 0, 0, ',', '.') }} đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Phí giao bánh:</span>
                        @if(($shippingFee ?? 0) == 0)
                            <strong class="text-success">0 đ (Miễn phí)</strong>
                        @else
                            <strong>{{ number_format($shippingFee, 0, ',', '.') }} đ</strong>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>Giảm giá khuyến mãi:</span>
                        <strong>-{{ number_format($discountAmount ?? 0, 0, ',', '.') }} đ</strong>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fw-bold fs-6">Tổng thanh toán:</span>
                        <span class="crumbo-display fs-3" style="color:#c9733b;">{{ number_format($totalAmount ?? 0, 0, ',', '.') }} đ</span>
                    </div>
                </div>

                <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center py-3 fs-6">
                    <i class="bi bi-check2-circle"></i> XÁC NHẬN ĐẶT BÁNH NGAY
                </button>
            </div>
        </div>
    </div>
</form>

<form id="applyCouponHiddenForm" action="{{ route('checkout.coupon') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="coupon_code" id="hiddenCouponField">
    <input type="hidden" name="receiver_name" id="hiddenReceiverName">
    <input type="hidden" name="receiver_phone" id="hiddenReceiverPhone">
    <input type="hidden" name="shipping_address" id="hiddenShippingAddr">
    <input type="hidden" name="delivery_time_type" id="hiddenDeliveryType">
    <input type="hidden" name="scheduled_at" id="hiddenScheduledAt">
    <input type="hidden" name="order_note" id="hiddenOrderNote">
    <input type="hidden" name="payment_method" id="hiddenPaymentMethod">
</form>

<script>
function toggleScheduledInput() {
    const typeEl = document.getElementById('chkDeliveryType');
    const wrapEl = document.getElementById('chkScheduledWrap');
    const inputEl = document.getElementById('chkScheduledAt');
    if (!typeEl || !wrapEl || !inputEl) return;
    const isScheduled = typeEl.value === 'scheduled';
    wrapEl.classList.toggle('d-none', !isScheduled);
    inputEl.required = isScheduled;
    if (!isScheduled) {
        inputEl.value = '';
    }
}
document.addEventListener('DOMContentLoaded', toggleScheduledInput);

function fillSelectedAddress(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    if (!opt || !opt.value) {
        document.getElementById('chkReceiverName').value = '';
        document.getElementById('chkReceiverPhone').value = '';
        document.getElementById('chkShippingAddr').value = '';
        return;
    }
    document.getElementById('chkReceiverName').value = opt.getAttribute('data-name') || '';
    document.getElementById('chkReceiverPhone').value = opt.getAttribute('data-phone') || '';
    document.getElementById('chkShippingAddr').value = opt.getAttribute('data-line') || '';
}
function submitApplyCoupon() {
    document.getElementById('hiddenCouponField').value = document.getElementById('couponInputBox').value;
    document.getElementById('hiddenReceiverName').value = document.getElementById('chkReceiverName')?.value || '';
    document.getElementById('hiddenReceiverPhone').value = document.getElementById('chkReceiverPhone')?.value || '';
    document.getElementById('hiddenShippingAddr').value = document.getElementById('chkShippingAddr')?.value || '';
    document.getElementById('hiddenDeliveryType').value = document.getElementById('chkDeliveryType')?.value || 'immediate';
    document.getElementById('hiddenScheduledAt').value = document.getElementById('chkScheduledAt')?.value || '';
    const noteEl = document.querySelector('textarea[name="order_note"]');
    document.getElementById('hiddenOrderNote').value = noteEl ? noteEl.value : '';
    const payEl = document.querySelector('input[name="payment_method"]:checked');
    document.getElementById('hiddenPaymentMethod').value = payEl ? payEl.value : 'cod';
    document.getElementById('applyCouponHiddenForm').submit();
}
</script>
@endsection
