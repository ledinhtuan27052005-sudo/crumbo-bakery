@extends('layouts.client')

@section('title', $food->name . ' — Tiệm Bánh CRUMBO')

@section('content')
@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm">{{ $errors->first() }}</div>
@endif
@php
    $isMain3d = str_ends_with($food->image, '.png');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ url('/menu?category=' . ($food->category->slug ?? '')) }}" class="btn-crumbo-outline bg-white">
        <i class="bi bi-arrow-left"></i> Xem tất cả {{ $food->category->name ?? 'bánh cùng loại' }}
    </a>
    <span class="badge rounded-pill px-3 py-2" style="background:#fbf5ee;color:#26140c;border:1px solid #e2d5c8;">
        Dòng sản phẩm: <strong>{{ $food->category->name ?? 'Bánh ngọt thủ công' }}</strong>
    </span>
</div>

<div class="crumbo-hero-card">
    <div class="row g-3 g-lg-5 align-items-start">
        <!-- Cột trái: Ảnh chính + Thư viện ảnh của chính sản phẩm này (tối đa 3 ảnh) -->
        @php
            $galleryItems = collect([
                ['path' => $food->image, 'is3d' => $isMain3d, 'alt' => $food->name],
            ]);
            foreach ($food->images->sortBy('sort_order')->take(2) as $galImg) {
                if ($galImg->image_path && $galImg->image_path !== $food->image && file_exists(public_path($galImg->image_path))) {
                    $galleryItems->push([
                        'path' => $galImg->image_path,
                        'is3d' => str_ends_with(strtolower($galImg->image_path), '.png'),
                        'alt'  => $food->name . ' — góc chụp ' . ($galleryItems->count() + 1),
                    ]);
                }
            }
            $galleryItems = $galleryItems->take(3)->values();
        @endphp
        <div class="col-lg-6">
            <div class="detail-3d-stage mb-3">
                <img id="mainCakeImage" src="{{ asset($food->image) }}?v=hd" class="{{ $isMain3d ? 'is-3d-cutout' : 'is-zoomed-photo' }}" alt="{{ $food->name }}">
            </div>

            <div class="small fw-bold text-uppercase text-muted mb-2">
                <i class="bi bi-images me-1"></i> Các góc chụp &amp; biến thể cùng loại bánh này ({{ $galleryItems->count() }} ảnh):
            </div>
            <div class="d-flex gap-2 overflow-auto pb-1">
                @foreach($galleryItems as $gIdx => $gItem)
                    <div class="crumbo-framed-photo flex-shrink-0 js-detail-thumb {{ $gIdx === 0 ? 'border-warning' : '' }}"
                         style="width:92px;height:92px;cursor:pointer;{{ $gIdx === 0 ? 'border-width:2.5px !important;' : '' }}"
                         onclick="switchDetailImg('{{ asset($gItem['path']) }}?v=hd', {{ $gItem['is3d'] ? 'true' : 'false' }}, this)">
                        <img src="{{ asset($gItem['path']) }}?v=hd"
                             style="object-fit:{{ $gItem['is3d'] ? 'contain' : 'cover' }};background:#fbf5ee;"
                             alt="{{ $gItem['alt'] }}">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cột phải: Thông tin bánh + Tùy chọn Size/Topping + Ghi chú riêng từng món -->
        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-1" style="background:#fbf5ee;color:#c9733b;font-weight:800;">
                    {{ $food->category->name ?? 'Bánh Kem & Entremet' }}
                </span>
                @if($food->food_status === 'available')
                    <span class="badge rounded-pill bg-success-subtle text-success fw-bold px-3 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i>Đang phục vụ
                    </span>
                @elseif($food->food_status === 'out_of_stock')
                    <span class="badge rounded-pill bg-danger text-white fw-bold px-3 py-1">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Tạm hết hàng
                    </span>
                @else
                    <span class="badge rounded-pill bg-secondary text-white fw-bold px-3 py-1">
                        Ngừng kinh doanh
                    </span>
                @endif
            </div>

            <h1 class="crumbo-display fs-2 mb-2">{{ $food->name }}</h1>

            @php
                $avgRating = $food->reviews->count() > 0 ? round($food->reviews->avg('rating'), 1) : 5.0;
                $reviewCount = $food->reviews->count();
            @endphp

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="text-warning">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($avgRating))
                                <i class="bi bi-star-fill"></i>
                            @elseif($i - 0.5 <= $avgRating)
                                <i class="bi bi-star-half"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="fw-bold">{{ number_format($avgRating, 1) }}/5</span>
                    <span class="small text-muted">({{ $reviewCount }} đánh giá từ khách đã mua)</span>
                </div>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn-crumbo-outline py-1 px-3">
                    <i class="bi bi-share-fill"></i> Chia sẻ Facebook
                </a>
            </div>

            <p class="text-muted mb-3">{{ $food->description }}</p>

            <div class="p-3 rounded-4 mb-4 d-flex align-items-baseline gap-3 flex-wrap" style="background:#fbf5ee;">
                <span id="detailEffectivePrice" data-base-price="{{ (float) $food->effectivePrice() }}" class="crumbo-display fs-2 text-nowrap" style="color:#c9733b;">
                    {{ number_format($food->effectivePrice(), 0, ',', '.') }} đ
                </span>
                @if($food->sale_price)
                    <span id="detailOriginalPrice" data-original-price="{{ (float) $food->price }}" class="text-muted text-decoration-line-through fs-5 text-nowrap">{{ number_format($food->price, 0, ',', '.') }} đ</span>
                    <span class="badge bg-danger rounded-pill">Tiết kiệm {{ number_format($food->price - $food->sale_price, 0, ',', '.') }}đ</span>
                @endif
            </div>

            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="food_id" value="{{ $food->id }}">

                @if($food->options->isNotEmpty())
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">1. Tùy chọn Kích cỡ / Phụ kiện bánh:</label>
                        <div class="row g-2">
                            @foreach($food->options->where('is_available', true) as $opt)
                                @php
                                    $grpLower = mb_strtolower(trim($opt->option_group ?? ''));
                                    $isSizeGroup = str_contains($grpLower, 'size') || str_contains($grpLower, 'kích cỡ');
                                    $radioGroupKey = 'size_' . \Illuminate\Support\Str::slug($grpLower ?: 'size', '_');
                                @endphp
                                <div class="col-md-6">
                                    <label class="d-flex align-items-center justify-content-between p-2 rounded-3 border bg-white w-100" style="cursor:pointer;">
                                        <span>
                                            @if($isSizeGroup)
                                                <input type="radio"
                                                       name="options[{{ $radioGroupKey }}]"
                                                       value="{{ $opt->id }}"
                                                       data-extra-price="{{ (float) $opt->extra_price }}"
                                                       data-option-group="{{ $grpLower }}"
                                                       class="form-check-input me-2 js-detail-option-input js-toggleable-radio">
                                            @else
                                                <input type="checkbox"
                                                       name="options[]"
                                                       value="{{ $opt->id }}"
                                                       data-extra-price="{{ (float) $opt->extra_price }}"
                                                       data-option-group="{{ $grpLower }}"
                                                       class="form-check-input me-2 js-detail-option-input">
                                            @endif
                                            <span class="small fw-semibold">{{ $opt->name }}</span>
                                        </span>
                                        <span class="badge bg-warning text-dark text-nowrap">+{{ number_format($opt->extra_price, 0, ',', '.') }}đ</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">2. Ghi chú chế biến riêng:</label>
                    <input type="text" name="item_note" class="form-control" placeholder="VD: Viết chữ Happy Birthday Lan Anh lên mặt bánh, giảm ngọt, thêm đá khô giữ lạnh...">
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                    <div class="d-flex align-items-center border rounded-pill bg-white px-2 py-1">
                        <span class="small fw-bold px-2">Số lượng:</span>
                        <input type="number" name="quantity" value="1" min="1" max="50" class="form-control form-control-sm border-0 text-center fw-bold" style="width:60px;">
                    </div>

                    @if($food->food_status === 'available')
                        <button type="submit" class="btn-crumbo-caramel flex-grow-1 justify-content-center py-3">
                            <i class="bi bi-bag-plus-fill"></i> THÊM VÀO GIỎ BÁNH
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary rounded-4 flex-grow-1 py-3 fw-bold" disabled>
                            MÓN BÁNH HIỆN KHÔNG KHẢ DỤNG ĐỂ ĐẶT
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchDetailImg(src, is3d, thumbEl) {
    const el = document.getElementById('mainCakeImage');
    if (el) {
        el.src = src;
        el.className = is3d ? 'is-3d-cutout' : 'is-zoomed-photo';
    }
    if (thumbEl) {
        document.querySelectorAll('.js-detail-thumb').forEach((t) => {
            t.classList.remove('border-warning');
            t.style.borderWidth = '';
        });
        thumbEl.classList.add('border-warning');
        thumbEl.style.borderWidth = '2.5px';
    }
}
</script>

<!-- Mục Đánh giá thực tế từ khách hàng đã mua (Module 6 -> Module 2) -->
<section class="crumbo-section-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div>
            <h4 class="crumbo-display fs-4 mb-0">ĐÁNH GIÁ TỪ KHÁCH HÀNG ĐÃ THƯỞNG THỨC ({{ $food->reviews->count() }})</h4>
        </div>
        <span class="badge bg-warning text-dark fw-bold px-3 py-2">
            <i class="bi bi-star-fill me-1"></i> Điểm trung bình: {{ $food->reviews->count() ? number_format($food->reviews->avg('rating'), 1) : '5.0' }} / 5.0
        </span>
    </div>

    <div class="row g-3">
        @forelse($food->reviews as $rev)
            <div class="col-md-6">
                <div class="p-3 rounded-4 h-100 border" style="background:#fbf5ee;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-bold">
                            <i class="bi bi-person-circle me-1 text-secondary"></i>
                            {{ $rev->user->name ?? 'Khách hàng thân thiết' }}
                            <span class="badge bg-success-subtle text-success ms-1" style="font-size:0.68rem;">Đã mua bánh</span>
                        </div>
                        <div class="text-warning small">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="small mb-1 text-dark">{{ $rev->comment }}</p>
                    <div class="text-muted" style="font-size:0.72rem;">
                        {{ $rev->created_at ? $rev->created_at->format('d/m/Y H:i') : 'Vừa đánh giá' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="p-4 rounded-4 border text-center text-muted" style="background:#fbf5ee;">
                    <i class="bi bi-chat-heart fs-3 d-block mb-2 text-warning"></i>
                    <p class="small mb-0">Chưa có đánh giá nào cho món bánh này. Hãy đặt bánh và chia sẻ cảm nhận sau khi hoàn tất đơn nhé!</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<!-- Mục Các mẫu bánh CÙNG LOẠI (Cùng category_id) để khách đổi vị nhanh -->
<section class="crumbo-section-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="crumbo-display fs-4 mb-0">CÁC VỊ BÁNH CÙNG LOẠI ({{ $food->category->name ?? '' }})</h4>
        </div>
        <a href="{{ url('/menu?category=' . ($food->category->slug ?? '')) }}" class="btn-crumbo-outline">Xem toàn bộ nhóm</a>
    </div>

    <div class="row g-4 {{ $food->category_id <= 2 ? 'pt-3' : '' }}">
        @foreach($relatedFoods as $rel)
            @php $isRel3d = str_ends_with($rel->image, '.png'); @endphp
            <div class="col-md-4">
                <div class="crumbo-product-card {{ $isRel3d ? '' : 'card-normal-photo' }}">
                    @if($rel->sale_price)
                        <span class="sticker-promo">ƯU ĐÃI</span>
                    @endif
                    <div>
                        <a href="{{ url('/menu/' . $rel->slug) }}" class="{{ $isRel3d ? 'crumbo-product-img-wrap d-flex' : 'crumbo-product-img-normal' }}">
                            <img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}">
                        </a>
                        <a href="{{ url('/menu/' . $rel->slug) }}" class="crumbo-product-title d-block fs-6">
                            {{ $rel->name }}
                        </a>
                        <p class="crumbo-product-desc small">
                            {{ \Illuminate\Support\Str::limit($rel->description, 70) }}
                        </p>
                    </div>
                    <div>
                        <div class="crumbo-product-price fs-5">
                            {{ number_format($rel->effectivePrice(), 0, ',', '.') }} đ
                        </div>
                        <a href="{{ url('/menu/' . $rel->slug) }}" class="btn-add-cart-pill">
                            <i class="bi bi-arrow-right-circle"></i> Đổi sang vị này
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const priceEl = document.getElementById('detailEffectivePrice');
    const origEl = document.getElementById('detailOriginalPrice');
    const inputs = document.querySelectorAll('.js-detail-option-input');
    if (!priceEl || !inputs.length) return;

    const basePrice = parseFloat(priceEl.dataset.basePrice || '0');
    const baseOriginal = origEl ? parseFloat(origEl.dataset.originalPrice || '0') : 0;
    const formatVnd = (n) => Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' đ';

    const updatePrice = () => {
        let extra = 0;
        inputs.forEach((inp) => {
            if (inp.checked) extra += parseFloat(inp.dataset.extraPrice || '0');
        });
        priceEl.textContent = formatVnd(basePrice + extra);
        if (origEl && baseOriginal > 0) {
            origEl.textContent = formatVnd(baseOriginal + extra);
        }
    };

    inputs.forEach((inp) => {
        if (inp.classList.contains('js-toggleable-radio')) {
            inp.addEventListener('click', function () {
                if (this.dataset.wasChecked === 'true') {
                    this.checked = false;
                    this.dataset.wasChecked = 'false';
                    updatePrice();
                } else {
                    inputs.forEach((o) => {
                        if (o.name === this.name) o.dataset.wasChecked = 'false';
                    });
                    this.dataset.wasChecked = 'true';
                    updatePrice();
                }
            });
        }
        inp.addEventListener('change', function () {
            if (this.type === 'radio') {
                inputs.forEach((o) => {
                    if (o.name === this.name) o.dataset.wasChecked = o === this ? 'true' : 'false';
                });
            }
            updatePrice();
        });
    });
    updatePrice();
});
</script>
@endsection
