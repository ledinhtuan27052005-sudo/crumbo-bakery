@extends('layouts.client')

@section('title', 'Thực Đơn Mua Bánh Theo Từng Loại — CRUMBO Artisan Patisserie')

@section('content')
<div class="row g-4 align-items-start">
    <!-- =================================================================
         CỘT TRÁI (SIDEBAR): THANH LỌC SẢN PHẨM BÁNH NGỌT
         ================================================================= -->
    <aside class="col-lg-3">
        <div class="crumbo-section-card crumbo-filter-sidebar mb-0">
            <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                <h2 class="crumbo-display fs-5 mb-0">
                    <i class="bi bi-funnel-fill text-warning me-1"></i> BỘ LỌC BÁNH
                </h2>
                <a href="{{ url('/menu') }}" class="small fw-bold text-decoration-none" style="color: var(--crumbo-caramel-dark);" title="Xóa toàn bộ bộ lọc">
                    <i class="bi bi-arrow-counterclockwise"></i> Xóa lọc
                </a>
            </div>

            <form action="{{ url('/menu') }}" method="GET" id="menuFilterForm">
                <!-- 1. Tìm kiếm theo tên bánh -->
                <div class="mb-3">
                    <label class="crumbo-filter-label" for="menuKeywordInput">1. Tìm kiếm món bánh</label>
                    <input type="text" id="menuKeywordInput" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Nhập tên bánh (VD: Croissant, Matcha)...">
                </div>

                <!-- 2. Lọc theo Danh mục bánh -->
                <div class="mb-3">
                    <label class="crumbo-filter-label" for="menuCategorySelect">2. Danh mục bánh ngọt</label>
                    <select id="menuCategorySelect" name="category" class="form-select form-select-sm mb-2">
                        <option value="">-- Tất cả danh mục ({{ $categories->sum('foods_count') }} món) --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->foods_count }})
                            </option>
                        @endforeach
                    </select>
                    <div class="crumbo-filter-cat-list" style="max-height: 195px; overflow-y: auto; padding-right: 2px;">
                        <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}"
                           class="crumbo-filter-cat-item py-1 px-2 {{ !request('category') ? 'active' : '' }}">
                            <span>Tất cả món bánh</span>
                            <span class="crumbo-filter-cat-count">{{ $categories->sum('foods_count') }}</span>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ request()->fullUrlWithQuery(['category' => $cat->slug]) }}"
                               class="crumbo-filter-cat-item py-1 px-2 {{ request('category') == $cat->slug ? 'active' : '' }}">
                                <span class="text-truncate">{{ $cat->name }}</span>
                                <span class="crumbo-filter-cat-count">{{ $cat->foods_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Lọc theo Khoảng giá -->
                <div class="mb-3">
                    <label class="crumbo-filter-label">3. Lọc theo khoảng giá (VNĐ)</label>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <input type="number" name="min_price" min="0" step="1000" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="Giá từ (đ)">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" min="0" step="1000" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="Giá đến (đ)">
                        </div>
                    </div>
                    <select name="price_range" class="form-select form-select-sm">
                        <option value="">-- Hoặc chọn nhanh mức giá --</option>
                        <option value="under_60" {{ request('price_range') == 'under_60' ? 'selected' : '' }}>Dưới 60.000đ</option>
                        <option value="60_100" {{ request('price_range') == '60_100' ? 'selected' : '' }}>Từ 60.000đ - 100.000đ</option>
                        <option value="over_100" {{ request('price_range') == 'over_100' ? 'selected' : '' }}>Trên 100.000đ</option>
                    </select>
                </div>

                <!-- 4. Sắp xếp hiển thị -->
                <div class="mb-3">
                    <label class="crumbo-filter-label" for="menuSortSelect">4. Sắp xếp hiển thị</label>
                    <select id="menuSortSelect" name="sort" class="form-select form-select-sm">
                        <option value="grouped" {{ request('sort') == 'grouped' || !request('sort') ? 'selected' : '' }}>Gom theo từng loại bánh</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao xuống Thấp</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center py-2">
                        <i class="bi bi-funnel-fill"></i> Áp dụng bộ lọc
                    </button>
                    <a href="{{ url('/menu') }}" class="btn-crumbo-outline w-100 justify-content-center py-2">
                        <i class="bi bi-arrow-counterclockwise"></i> Xóa lọc
                    </a>
                </div>
            </form>
        </div>
    </aside>

    <!-- =================================================================
         CỘT PHẢI: DANH SÁCH SẢN PHẨM BÁNH NGỌT
         ================================================================= -->
    <div class="col-lg-9">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h1 class="crumbo-display fs-2 mb-0">THỰC ĐƠN BÁNH NGỌT CRUMBO</h1>
            <span class="badge rounded-pill px-3 py-2" style="background: #fbf5ee; color: var(--crumbo-espresso); border: 1.5px solid #e6d5c3; font-size: 0.8rem;">
                Hiển thị <strong>{{ $foods->count() }}</strong> món bánh
            </span>
        </div>

        @if($foods->isEmpty())
            <div class="crumbo-section-card text-center py-5 my-2">
                <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
                <h4 class="crumbo-display fs-4">Không tìm thấy món bánh nào phù hợp</h4>
                <p class="text-muted small mb-3">Hãy thử tìm với từ khóa khác hoặc xóa bộ lọc để xem toàn bộ danh sách bánh.</p>
                <a href="{{ url('/menu') }}" class="btn-crumbo-caramel">
                    <i class="bi bi-arrow-counterclockwise"></i> Xem tất cả món bánh
                </a>
            </div>
        @endif

        @if(in_array(request('sort'), ['price_asc', 'price_desc', 'newest'], true))
            {{-- Hiển thị dạng phẳng toàn sàn khi người dùng chọn Sắp xếp theo giá hoặc Mới nhất --}}
            @if($foods->isNotEmpty())
                <section class="crumbo-section-card mb-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                        <div>
                            <h3 class="crumbo-display fs-3 mb-0">
                                @if(request('sort') === 'price_asc')
                                    KẾT QUẢ SẮP XẾP: GIÁ THẤP ĐẾN CAO ({{ $foods->count() }} món bánh)
                                @elseif(request('sort') === 'price_desc')
                                    KẾT QUẢ SẮP XẾP: GIÁ CAO XUỐNG THẤP ({{ $foods->count() }} món bánh)
                                @else
                                    MÓN BÁNH MỚI NHẤT ({{ $foods->count() }} món bánh)
                                @endif
                            </h3>
                        </div>
                    </div>

                    <div class="row g-4 pt-2">
                        @foreach($foods as $food)
                            @php $is3d = str_ends_with($food->image, '.png'); @endphp
                            <div class="col-md-6 col-xl-4">
                                <div class="crumbo-menu-card">
                                    <a href="{{ url('/menu/' . $food->slug) }}" class="crumbo-menu-card-media">
                                        @if($food->food_status === 'out_of_stock')
                                            <span class="sticker-soldout"><i class="bi bi-exclamation-circle me-1"></i>TẠM HẾT HÀNG</span>
                                        @elseif($food->food_status === 'discontinued')
                                            <span class="sticker-discontinued"><i class="bi bi-slash-circle me-1"></i>NGỪNG BÁN</span>
                                        @elseif($food->sale_price)
                                            <span class="sticker-promo">ƯU ĐÃI</span>
                                        @endif
                                        <img src="{{ asset($food->image) }}?v=hd" alt="{{ $food->name }}">
                                    </a>

                                    <div class="crumbo-menu-card-body">
                                        <a href="{{ url('/menu/' . $food->slug) }}" class="crumbo-menu-card-title">
                                            {{ $food->name }}
                                        </a>
                                        <p class="crumbo-menu-card-desc">
                                            {{ $food->description }}
                                        </p>

                                        <div class="crumbo-menu-card-footer">
                                            <div class="crumbo-menu-card-price">
                                                {{ number_format($food->effectivePrice(), 0, ',', '.') }}đ
                                                @if($food->sale_price)
                                                    <small class="text-muted text-decoration-line-through ms-1" style="font-size:0.82rem;font-weight:500;">{{ number_format($food->price, 0, ',', '.') }}đ</small>
                                                @endif
                                            </div>

                                            @if($food->food_status === 'available')
                                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="food_id" value="{{ $food->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="crumbo-menu-card-add-btn" title="Thêm {{ $food->name }} vào giỏ bánh" aria-label="Thêm vào giỏ">
                                                        <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 2a.75.75 0 0 1 .75.75v4.5h4.5a.75.75 0 0 1 0 1.5h-4.5v4.5a.75.75 0 0 1-1.5 0v-4.5h-4.5a.75.75 0 0 1 0-1.5h4.5v-4.5A.75.75 0 0 1 8 2z"/></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" class="crumbo-menu-card-add-btn is-disabled" disabled title="{{ $food->food_status === 'out_of_stock' ? 'Tạm hết bánh hôm nay' : 'Ngừng kinh doanh' }}" aria-label="Không khả dụng">
                                                    <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 2a.75.75 0 0 1 .75.75v4.5h4.5a.75.75 0 0 1 0 1.5h-4.5v4.5a.75.75 0 0 1-1.5 0v-4.5h-4.5a.75.75 0 0 1 0-1.5h4.5v-4.5A.75.75 0 0 1 8 2z"/></svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            {{-- Hiển thị gom nhóm theo Danh mục khi không chọn sort giá --}}
            @php
                $groupedCategories = request('category')
                    ? $categories->where('slug', request('category'))
                    : $categories;
            @endphp

            @foreach($groupedCategories as $cat)
                @php
                    $catFoods = $foods->where('category_id', $cat->id);
                @endphp
                @if($catFoods->count() > 0)
                    <section class="crumbo-section-card mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                            <div>
                                <h3 class="crumbo-display fs-3 mb-0">{{ $cat->name }} ({{ $catFoods->count() }})</h3>
                            </div>
                            @if(!request('category'))
                                <a href="{{ request()->fullUrlWithQuery(['category' => $cat->slug]) }}" class="btn-crumbo-outline">
                                    Chỉ xem nhóm này <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif
                        </div>

                        <div class="row g-4 pt-2">
                            @foreach($catFoods as $food)
                                @php $is3d = str_ends_with($food->image, '.png'); @endphp
                                <div class="col-md-6 col-xl-4">
                                    <div class="crumbo-menu-card">
                                        <a href="{{ url('/menu/' . $food->slug) }}" class="crumbo-menu-card-media {{ $is3d ? 'is-cutout-img' : '' }}">
                                            @if($food->food_status === 'out_of_stock')
                                                <span class="sticker-soldout"><i class="bi bi-exclamation-circle me-1"></i>TẠM HẾT HÀNG</span>
                                            @elseif($food->food_status === 'discontinued')
                                                <span class="sticker-discontinued"><i class="bi bi-slash-circle me-1"></i>NGỪNG BÁN</span>
                                            @elseif($food->sale_price)
                                                <span class="sticker-promo">ƯU ĐÃI</span>
                                            @endif
                                            <img src="{{ asset($food->image) }}?v=hd" alt="{{ $food->name }}">
                                        </a>

                                        <div class="crumbo-menu-card-body">
                                            <a href="{{ url('/menu/' . $food->slug) }}" class="crumbo-menu-card-title">
                                                {{ $food->name }}
                                            </a>
                                            <p class="crumbo-menu-card-desc">
                                                {{ $food->description }}
                                            </p>

                                            <div class="crumbo-menu-card-footer">
                                                <div class="crumbo-menu-card-price">
                                                    {{ number_format($food->effectivePrice(), 0, ',', '.') }}đ
                                                    @if($food->sale_price)
                                                        <small class="text-muted text-decoration-line-through ms-1" style="font-size:0.82rem;font-weight:500;">{{ number_format($food->price, 0, ',', '.') }}đ</small>
                                                    @endif
                                                </div>

                                                @if($food->food_status === 'available')
                                                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        <input type="hidden" name="food_id" value="{{ $food->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="crumbo-menu-card-add-btn" title="Thêm {{ $food->name }} vào giỏ bánh" aria-label="Thêm vào giỏ">
                                                            <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 2a.75.75 0 0 1 .75.75v4.5h4.5a.75.75 0 0 1 0 1.5h-4.5v4.5a.75.75 0 0 1-1.5 0v-4.5h-4.5a.75.75 0 0 1 0-1.5h4.5v-4.5A.75.75 0 0 1 8 2z"/></svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" class="crumbo-menu-card-add-btn is-disabled" disabled title="{{ $food->food_status === 'out_of_stock' ? 'Tạm hết bánh hôm nay' : 'Ngừng kinh doanh' }}" aria-label="Không khả dụng">
                                                        <svg width="18" height="18" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 2a.75.75 0 0 1 .75.75v4.5h4.5a.75.75 0 0 1 0 1.5h-4.5v4.5a.75.75 0 0 1-1.5 0v-4.5h-4.5a.75.75 0 0 1 0-1.5h4.5v-4.5A.75.75 0 0 1 8 2z"/></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
    </div>
</div>
@endsection
