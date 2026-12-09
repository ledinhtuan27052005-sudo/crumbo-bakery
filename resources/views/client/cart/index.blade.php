@extends('layouts.client')

@section('title', 'Giỏ Bánh Ngọt Của Bạn — CRUMBO Patisserie')

@section('content')
@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm">{{ $errors->first() }}</div>
@endif
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="crumbo-display fs-2 mb-0">GIỎ BÁNH NGỌT CỦA BẠN</h1>
    </div>
    <a href="{{ url('/menu') }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-plus-circle"></i> Chọn thêm bánh khác
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="crumbo-section-card mb-0">
            @if(isset($cartItems) && $cartItems->count() > 0)
                <form id="updateCartForm" action="{{ route('cart.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="table-responsive">
                        <table class="table align-middle crumbo-cart-table">
                            <thead>
                                <tr class="small text-uppercase text-muted">
                                    <th>Món bánh &amp; Tùy chọn</th>
                                    <th style="width: 165px;">Ghi chú riêng</th>
                                    <th class="text-center" style="width: 78px;">SL</th>
                                    <th class="text-end text-nowrap">Thành tiền</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    @php
                                        $food = $item->food;
                                        $extra = 0;
                                        if (is_array($item->selected_options)) {
                                            foreach ($item->selected_options as $opt) {
                                                $extra += (float) ($opt['extra_price'] ?? 0);
                                            }
                                        }
                                        $unitPrice = ($food ? $food->effectivePrice() : 0) + $extra;
                                        $lineTotal = $unitPrice * $item->quantity;
                                    @endphp
                                    <tr>
                                        <td data-label="Món bánh">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="thumb-3d-badge flex-shrink-0">
                                                    <img src="{{ asset($food->image ?? 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png') }}" alt="{{ $food->name ?? 'Cake' }}">
                                                </div>
                                                <div class="min-w-0">
                                                    <a href="{{ url('/menu/' . ($food->slug ?? '')) }}" class="fw-bold text-dark text-decoration-none d-block">{{ $food->name ?? 'Món bánh CRUMBO' }}</a>
                                                    @if(!empty($item->selected_options))
                                                        @foreach($item->selected_options as $opt)
                                                            <span class="badge bg-warning-subtle text-dark border mt-1">{{ $opt['name'] ?? 'Phụ kiện' }} (+{{ number_format($opt['extra_price'] ?? 0, 0, ',', '.') }}đ)</span>
                                                        @endforeach
                                                    @endif
                                                    <div class="small text-muted mt-1 text-nowrap">Đơn giá: {{ number_format($unitPrice, 0, ',', '.') }} đ</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-label="Ghi chú riêng">
                                            <input type="text" name="item_notes[{{ $item->id }}]" maxlength="255" class="form-control form-control-sm w-100" value="{{ $item->item_note }}" placeholder="Ghi chú...">
                                        </td>
                                        <td class="text-center" data-label="Số lượng">
                                            <input type="number" name="quantities[{{ $item->id }}]" value="{{ $item->quantity }}" min="1" max="50" class="form-control form-control-sm text-center fw-bold mx-auto" style="width:72px;">
                                        </td>
                                        <td class="text-end fw-bold text-nowrap" data-label="Thành tiền">{{ number_format($lineTotal, 0, ',', '.') }} đ</td>
                                        <td class="text-end" data-label="Xóa">
                                            <button type="button" onclick="removeCartItem({{ $item->id }})" class="btn btn-sm btn-outline-danger rounded-circle" title="Xóa món này" aria-label="Xóa món này">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 pt-3 border-top">
                        <button type="button" onclick="clearEntireCart()" class="btn-crumbo-outline justify-content-center text-nowrap">
                            <i class="bi bi-trash"></i> Xóa toàn bộ giỏ bánh
                        </button>
                        <button type="submit" class="btn-crumbo-dark justify-content-center text-nowrap">
                            <i class="bi bi-arrow-repeat"></i> Cập nhật số lượng &amp; ghi chú
                        </button>
                    </div>
                </form>

                @foreach($cartItems as $item)
                    <form id="removeCartItemForm_{{ $item->id }}" action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
                <form id="clearCartForm" action="{{ route('cart.clear') }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
                <script>
                    function removeCartItem(id) {
                        const f = document.getElementById('removeCartItemForm_' + id);
                        if (f) f.submit();
                    }
                    function clearEntireCart() {
                        if (confirm('Bạn muốn xóa toàn bộ bánh trong giỏ?')) {
                            document.getElementById('clearCartForm').submit();
                        }
                    }
                </script>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-bag-x fs-1 text-muted"></i>
                    <h5 class="crumbo-display mt-3">GIỎ BÁNH CỦA BẠN ĐANG TRỐNG</h5>
                    <p class="small text-muted mb-3">Hãy khám phá thực đơn bánh ngọt thủ công tươi mới mỗi ngày của CRUMBO nhé!</p>
                    <a href="{{ url('/menu') }}" class="btn-crumbo-caramel">
                        <i class="bi bi-cake2"></i> Khám phá Thực đơn ngay
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-4 mb-3">TÓM TẮT GIỎ BÁNH</h4>
            <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Tạm tính ({{ $totalQty ?? 0 }} phần bánh):</span>
                <span class="fw-bold">{{ number_format($subtotal ?? 0, 0, ',', '.') }} đ</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Phí giao bánh dự kiến:</span>
                @if(($subtotal ?? 0) <= 0)
                    <span class="fw-bold text-muted">0 đ</span>
                @elseif(($shippingFee ?? 0) == 0)
                    <span class="text-success fw-bold">Miễn phí (Đơn &ge; {{ number_format($freeShippingMin ?? 180000, 0, ',', '.') }}đ)</span>
                @else
                    <span class="fw-bold">{{ number_format($shippingFee, 0, ',', '.') }} đ</span>
                @endif
            </div>
            <div class="p-3 rounded-4 my-3 small" style="background:#fbf5ee;">
                <i class="bi bi-truck text-success me-1"></i>
                @if(($subtotal ?? 0) <= 0)
                    Miễn phí vận chuyển cho đơn bánh từ <strong>{{ number_format($freeShippingMin ?? 180000, 0, ',', '.') }}đ</strong> trở lên!
                @elseif(($shippingFee ?? 0) == 0)
                    Đơn bánh của bạn đã đủ điều kiện <strong>Miễn phí vận chuyển bằng túi giữ nhiệt lạnh</strong>!
                @else
                    Mua thêm <strong>{{ number_format(max(0, ($freeShippingMin ?? 180000) - ($subtotal ?? 0)), 0, ',', '.') }}đ</strong> để được Miễn phí giao bánh!
                @endif
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-baseline mb-4">
                <span class="fw-bold">Tổng cộng tạm tính:</span>
                <span class="crumbo-display fs-3" style="color:#c9733b;">{{ number_format($total ?? 0, 0, ',', '.') }} đ</span>
            </div>
            @if(isset($cartItems) && $cartItems->count() > 0)
                <a href="{{ url('/checkout') }}" class="btn-crumbo-caramel w-100 justify-content-center py-3">
                    TIẾN HÀNH ĐẶT BÁNH <i class="bi bi-arrow-right"></i>
                </a>
            @else
                <a href="{{ url('/menu') }}" class="btn-crumbo-outline w-100 justify-content-center py-3">
                    <i class="bi bi-cake2"></i> CHỌN BÁNH NGAY
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
