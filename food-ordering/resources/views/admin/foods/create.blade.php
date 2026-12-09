@extends('layouts.admin')

@section('title', $editingFood ? 'Cập Nhật Sản Phẩm: ' . $editingFood->name : 'Thêm Hàng Hóa / Sản Phẩm Vào Menu — CRUMBO Admin')

@section('content')
<style>
/* =========================================================================
   POPUP MODAL CHỈNH VỊ TRÍ & CẮT ẢNH CHUẨN GIAO DIỆN FACEBOOK
   ========================================================================= */
.fb-crop-modal-backdrop {
    position: fixed !important;
    inset: 0 !important;
    z-index: 2050 !important;
    background: rgba(10, 10, 12, 0.76) !important;
    backdrop-filter: blur(5px) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 1rem !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: opacity 0.22s ease, visibility 0.22s ease !important;
}
.fb-crop-modal-backdrop.show {
    opacity: 1 !important;
    visibility: visible !important;
}
.fb-dark-cropper-dialog {
    width: 100% !important;
    max-width: 580px !important;
    background: #242526 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    box-shadow: 0 28px 70px rgba(0, 0, 0, 0.65) !important;
    border: 1px solid #3a3b3c !important;
    transform: scale(0.95) translateY(10px) !important;
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1) !important;
}
.fb-crop-modal-backdrop.show .fb-dark-cropper-dialog {
    transform: scale(1) translateY(0) !important;
}
.fb-dark-cropper-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0.9rem 1.15rem !important;
    background: #242526 !important;
    border-bottom: 1px solid #3a3b3c !important;
    color: #e4e6eb !important;
}
.fb-dark-cropper-title {
    font-size: 1.05rem !important;
    font-weight: 700 !important;
    color: #e4e6eb !important;
    margin: 0 !important;
}
.fb-modal-close-btn {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    border: none !important;
    background: #3a3b3c !important;
    color: #b0b3b8 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1rem !important;
    cursor: pointer !important;
    transition: background 0.15s ease, color 0.15s ease !important;
}
.fb-modal-close-btn:hover {
    background: #4e4f50 !important;
    color: #ffffff !important;
}
.fb-shape-toggle-group {
    display: inline-flex !important;
    background: #3a3b3c !important;
    border-radius: 8px !important;
    padding: 2px !important;
    gap: 2px !important;
}
.fb-shape-btn {
    border: none !important;
    background: transparent !important;
    color: #b0b3b8 !important;
    font-size: 0.74rem !important;
    font-weight: 700 !important;
    padding: 0.26rem 0.7rem !important;
    border-radius: 6px !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
}
.fb-shape-btn.active {
    background: #1b74e4 !important;
    color: #ffffff !important;
}
.fb-dark-stage {
    position: relative !important;
    width: 100% !important;
    height: 380px !important;
    background: #18191a !important;
    overflow: hidden !important;
    cursor: grab !important;
    user-select: none !important;
    touch-action: none !important;
    outline: none !important;
}
.fb-dark-stage.is-dragging {
    cursor: grabbing !important;
}
.fb-dark-stage img#fbSourceImg {
    position: absolute !important;
    max-width: none !important;
    max-height: none !important;
    object-fit: fill !important;
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
    transition: none !important;
    transform: none !important;
    pointer-events: none !important;
    display: block !important;
    z-index: 1 !important;
}
/* Vùng sáng ở giữa + lớp phủ tối mờ xung quanh giống hệt Facebook */
.fb-crop-aperture {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    width: 320px !important;
    height: 245px !important;
    border-radius: 18px !important;
    box-shadow: 0 0 0 9999px rgba(12, 12, 14, 0.62) !important;
    border: 1.5px solid rgba(255, 255, 255, 0.25) !important;
    pointer-events: none !important;
    z-index: 5 !important;
    transition: border-radius 0.25s ease, width 0.25s ease, height 0.25s ease !important;
}
.fb-crop-aperture.is-circle-aperture {
    width: 280px !important;
    height: 280px !important;
    border-radius: 50% !important;
}
.fb-crop-aperture::after {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    border-radius: inherit !important;
    background-image:
        linear-gradient(to right, rgba(255,255,255,0.35) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(255,255,255,0.35) 1px, transparent 1px) !important;
    background-size: 33.333% 33.333% !important;
    opacity: 0 !important;
    transition: opacity 0.2s ease !important;
}
.fb-dark-stage.is-dragging .fb-crop-aperture::after {
    opacity: 1 !important;
}
.fb-center-toast {
    position: absolute !important;
    top: 42% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    z-index: 10 !important;
    background: rgba(24, 25, 26, 0.8) !important;
    backdrop-filter: blur(6px) !important;
    -webkit-backdrop-filter: blur(6px) !important;
    color: #f0f2f5 !important;
    font-size: 0.82rem !important;
    font-weight: 600 !important;
    line-height: 1.38 !important;
    padding: 0.6rem 1.05rem !important;
    border-radius: 10px !important;
    width: 88% !important;
    max-width: 325px !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    pointer-events: none !important;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.38) !important;
    transition: opacity 0.22s ease, transform 0.22s ease !important;
}
.fb-center-toast i {
    font-size: 1.2rem !important;
    color: #ffffff !important;
    flex-shrink: 0 !important;
}
.fb-dark-stage.is-dragging .fb-center-toast,
.fb-dark-stage.hide-toast .fb-center-toast {
    opacity: 0 !important;
    transform: translate(-50%, -56%) !important;
}
.fb-dark-zoom-bar {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 14px !important;
    padding: 0.95rem 2.2rem !important;
    background: #242526 !important;
    border-top: 1px solid #303133 !important;
}
.fb-dark-zoom-btn {
    border: none !important;
    background: transparent !important;
    color: #e4e6eb !important;
    font-size: 1.25rem !important;
    line-height: 1 !important;
    padding: 4px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    border-radius: 50% !important;
    width: 32px !important;
    height: 32px !important;
    transition: background 0.15s ease !important;
}
.fb-dark-zoom-btn:hover {
    background: #3a3b3c !important;
    color: #ffffff !important;
}
.fb-blue-slider {
    -webkit-appearance: none !important;
    appearance: none !important;
    flex: 1 1 auto !important;
    max-width: 360px !important;
    height: 4px !important;
    border-radius: 999px !important;
    background: linear-gradient(to right, #1b74e4 0%, #1b74e4 var(--zoom-pct, 0%), #55575a var(--zoom-pct, 0%), #55575a 100%) !important;
    outline: none !important;
    cursor: pointer !important;
    margin: 0 !important;
}
.fb-blue-slider::-webkit-slider-thumb {
    -webkit-appearance: none !important;
    appearance: none !important;
    width: 20px !important;
    height: 20px !important;
    border-radius: 50% !important;
    background: #1b74e4 !important;
    border: none !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.45) !important;
    cursor: pointer !important;
    transition: transform 0.15s ease !important;
}
.fb-blue-slider::-webkit-slider-thumb:hover {
    transform: scale(1.12) !important;
}
.fb-blue-slider::-moz-range-thumb {
    width: 20px !important;
    height: 20px !important;
    border-radius: 50% !important;
    background: #1b74e4 !important;
    border: none !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.45) !important;
    cursor: pointer !important;
}
.fb-dark-cropper-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0.85rem 1.25rem !important;
    background: #242526 !important;
    border-top: 1px solid #3a3b3c !important;
}
.fb-btn-dark-secondary {
    border: none !important;
    background: #3a3b3c !important;
    color: #e4e6eb !important;
    font-size: 0.84rem !important;
    font-weight: 700 !important;
    padding: 0.48rem 1rem !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    transition: background 0.15s ease !important;
}
.fb-btn-dark-secondary:hover {
    background: #4e4f50 !important;
}
.fb-btn-blue-primary {
    border: none !important;
    background: #1b74e4 !important;
    color: #ffffff !important;
    font-size: 0.84rem !important;
    font-weight: 700 !important;
    padding: 0.48rem 1.35rem !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    transition: background 0.15s ease !important;
}
.fb-btn-blue-primary:hover {
    background: #1666c9 !important;
}
.preview-open-crop-overlay-btn {
    position: absolute;
    bottom: 12px;
    right: 12px;
    z-index: 15;
    background: rgba(24, 25, 26, 0.82);
    backdrop-filter: blur(6px);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 999px;
    padding: 0.35rem 0.85rem;
    font-size: 0.74rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
    transition: all 0.18s ease;
}
.preview-open-crop-overlay-btn:hover {
    background: #1b74e4;
    border-color: #1b74e4;
    transform: translateY(-1px);
}
</style>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">QUẢN LÝ HÀNG HÓA &amp; THỰC ĐƠN</span>
        <h2 class="crumbo-display fs-3 mb-0">
            {{ $editingFood ? 'CẬP NHẬT SẢN PHẨM TRONG MENU' : 'THÊM HÀNG HÓA / SẢN PHẨM VÀO MENU' }}
        </h2>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.categories.index') }}" class="btn-crumbo-outline bg-white">
            <i class="bi bi-tags-fill"></i> Quản lý Danh mục sản phẩm
        </a>
        <a href="{{ route('admin.foods.index') }}" class="btn-crumbo-outline bg-white">
            <i class="bi bi-box-seam-fill"></i> Danh sách Sản phẩm
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm">
        <div class="fw-bold mb-2"><i class="bi bi-exclamation-circle-fill me-2"></i>Vui lòng kiểm tra lại thông tin sản phẩm:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4 align-items-start">
    <!-- Cột trái: Form thêm / cập nhật sản phẩm vào Menu -->
    <div class="col-lg-8">
        <div class="crumbo-section-card mb-0">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                <h4 class="crumbo-display fs-5 mb-0">
                    <i class="bi bi-{{ $editingFood ? 'pencil-square' : 'plus-circle-fill' }} text-warning me-1"></i>
                    {{ $editingFood ? 'Chỉnh sửa thông tin sản phẩm #' . $editingFood->id : 'Nhập thông tin hàng hóa mới' }}
                </h4>
                @if($editingFood)
                    <a href="{{ route('admin.foods.create') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-plus-lg"></i> Chuyển sang Thêm mới
                    </a>
                @endif
            </div>

            <form action="{{ $editingFood ? route('admin.foods.update', $editingFood->id) : route('admin.foods.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="row g-3">
                @csrf
                @if($editingFood)
                    @method('PUT')
                @endif
                <input type="hidden" name="cropped_image_data" id="croppedImageData" value="">

                <div class="col-md-7">
                    <label class="form-label fw-bold small">Tên sản phẩm / món bánh *</label>
                    <input type="text"
                           name="name"
                           id="inputFoodName"
                           class="form-control"
                           placeholder="VD: Pistachio Raspberry Entremet Cake"
                           value="{{ old('name', $editingFood->name ?? '') }}"
                           required>
                </div>

                <div class="col-md-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label fw-bold small mb-1">Danh mục sản phẩm *</label>
                        <a href="{{ route('admin.categories.index') }}" class="small fw-bold text-decoration-none" style="color:var(--crumbo-caramel-dark);font-size:0.75rem;">
                            + Thêm danh mục
                        </a>
                    </div>
                    <select name="category_id" id="inputFoodCategory" class="form-select" required>
                        <option value="">-- Chọn danh mục sản phẩm --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                    data-cat-name="{{ $cat->name }}"
                                    {{ (string) old('category_id', $editingFood->category_id ?? request('category_id')) === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->foods_count }} món)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">Giá bán niêm yết (VNĐ) *</label>
                    <input type="number"
                           name="price"
                           id="inputFoodPrice"
                           min="1000"
                           step="1000"
                           class="form-control"
                           placeholder="VD: 75000"
                           value="{{ old('price', isset($editingFood) ? (int) $editingFood->price : '') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">Giá khuyến mãi (VNĐ)</label>
                    <input type="number"
                           name="sale_price"
                           id="inputFoodSalePrice"
                           min="0"
                           step="1000"
                           class="form-control"
                           placeholder="Để trống nếu không giảm"
                           value="{{ old('sale_price', isset($editingFood) && $editingFood->sale_price ? (int) $editingFood->sale_price : '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">Trạng thái trên Menu *</label>
                    <select name="food_status" class="form-select" required>
                        <option value="available" {{ old('food_status', $editingFood->food_status ?? 'available') === 'available' ? 'selected' : '' }}>🟢 Đang bán (Hiển thị đặt hàng)</option>
                        <option value="out_of_stock" {{ old('food_status', $editingFood->food_status ?? '') === 'out_of_stock' ? 'selected' : '' }}>🟡 Tạm hết hàng hôm nay</option>
                        <option value="discontinued" {{ old('food_status', $editingFood->food_status ?? '') === 'discontinued' ? 'selected' : '' }}>🔴 Ngừng kinh doanh</option>
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-bold small">Hình ảnh sản phẩm (.png tách nền 3D hoặc .jpg)</label>
                    <div class="d-flex gap-2">
                        <input type="file"
                               name="image"
                               id="inputFoodImage"
                               class="form-control"
                               accept="image/*">
                        <button type="button"
                                class="btn-crumbo-outline flex-shrink-0"
                                id="btnOpenCropModal1"
                                title="Mở popup chỉnh vị trí hình ảnh">
                            <i class="bi bi-crop"></i> Chỉnh vị trí ảnh
                        </button>
                    </div>
                    <small class="text-muted">Chọn ảnh từ máy tính để tự động bật Popup căn chỉnh vị trí hiển thị như Facebook.</small>
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               name="is_featured"
                               value="1"
                               id="inputFoodFeatured"
                               {{ old('is_featured', $editingFood->is_featured ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold small" for="inputFoodFeatured">
                            Ghim nổi bật trên Menu
                        </label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold small">Mô tả chi tiết sản phẩm</label>
                    <textarea name="description"
                              id="inputFoodDesc"
                              rows="4"
                              class="form-control"
                              placeholder="Mô tả hương vị, thành phần nguyên liệu, kích thước bánh...">{{ old('description', $editingFood->description ?? '') }}</textarea>
                </div>

                <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-crumbo-caramel px-4">
                        <i class="bi bi-{{ $editingFood ? 'check2-circle' : 'plus-circle-fill' }}"></i>
                        {{ $editingFood ? 'LƯU CẬP NHẬT SẢN PHẨM' : 'THÊM SẢN PHẨM VÀO MENU' }}
                    </button>
                    <a href="{{ route('admin.foods.index') }}" class="btn-crumbo-outline">
                        Quay lại Danh sách sản phẩm
                    </a>
                </div>
            </form>
        </div>

        @if($editingFood)
            <!-- Quản lý Tùy chọn Size / Phụ kiện riêng cho món bánh này (Bảng food_options) -->
            <div class="crumbo-section-card mt-4 mb-0">
                <h5 class="crumbo-display fs-6 mb-3">
                    <i class="bi bi-sliders2-vertical text-warning me-1"></i>
                    TÙY CHỌN KÍCH CỠ / PHỤ KIỆN BÁNH (<code>food_options</code>)
                </h5>

                @if($editingFood->options && $editingFood->options->count() > 0)
                    <div class="table-responsive mb-3">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Nhóm tùy chọn</th>
                                    <th>Tên kích cỡ / Phụ kiện</th>
                                    <th>Phụ thu</th>
                                    <th class="text-end">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($editingFood->options as $opt)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">{{ $opt->option_group }}</span></td>
                                        <td class="fw-bold">{{ $opt->option_name }}</td>
                                        <td class="fw-bold" style="color:#c9733b;">+{{ number_format($opt->extra_price, 0, ',', '.') }} đ</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.foods.options.destroy', $opt->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="small text-muted mb-3">Món bánh này chưa có tùy chọn riêng (đang dùng tùy chọn phụ kiện mặc định của tiệm).</p>
                @endif

                <form action="{{ route('admin.foods.options.store', $editingFood->id) }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label fw-bold small mb-1">Nhóm tùy chọn</label>
                        <input type="text" name="option_group" value="Kích cỡ & Phụ kiện" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-bold small mb-1">Tên tùy chọn / Phụ kiện *</label>
                        <input type="text" name="option_name" class="form-control" placeholder="VD: Size 18cm (6-8 người) hoặc Nến pháo hoa" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold small mb-1">Phụ thu (VNĐ)</label>
                        <input type="number" name="extra_price" value="15000" min="0" step="1000" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn-crumbo-dark w-100 justify-content-center">
                            <i class="bi bi-plus-lg"></i> Thêm
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- Cột phải: Thẻ Xem trước Menu & Danh sách sản phẩm mới thêm -->
    <div class="col-lg-4">
        <div class="crumbo-section-card mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="crumbo-display fs-6 mb-0">XEM TRƯỚC HIỂN THỊ TRÊN MENU</h5>
                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill py-1 px-3" id="btnOpenCropModal2" style="font-size:0.74rem;font-weight:700;">
                    <i class="bi bi-arrows-move me-1"></i> Chỉnh vị trí ảnh
                </button>
            </div>

            <div class="crumbo-menu-card">
                <div class="crumbo-menu-card-media position-relative">
                    <span class="sticker-promo" id="previewPromoSticker" style="{{ (isset($editingFood) && $editingFood->sale_price) ? '' : 'display:none;' }}">ƯU ĐÃI</span>
                    <img id="previewFoodImg"
                         src="{{ asset($editingFood->image ?? 'images/cakes/BANH_SINH_NHAT/5270083d9ade37cd63a923a302160775.jpg') }}"
                         alt="Preview">
                    <button type="button" class="preview-open-crop-overlay-btn" id="btnOpenCropModal3">
                        <i class="bi bi-crop"></i> Chỉnh vị trí hình ảnh
                    </button>
                </div>

                <div class="crumbo-menu-card-body">
                    <div class="crumbo-menu-card-title" id="previewFoodName">
                        {{ $editingFood->name ?? 'Tên sản phẩm mới' }}
                    </div>
                    <p class="crumbo-menu-card-desc" id="previewFoodDesc">
                        {{ $editingFood->description ?? 'Mô tả hương vị sản phẩm sẽ hiển thị tại đây...' }}
                    </p>
                    <div class="crumbo-menu-card-footer">
                        <div class="crumbo-menu-card-price" id="previewFoodPrice">
                            {{ number_format(isset($editingFood) ? $editingFood->effectivePrice() : 75000, 0, ',', '.') }}đ
                        </div>
                        <span class="crumbo-menu-card-add-btn">
                            <i class="bi bi-plus-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="crumbo-section-card mb-0 overflow-hidden">
            <h5 class="crumbo-display fs-6 mb-3">SẢN PHẨM MỚI THÊM GẦN ĐÂY</h5>
            <div class="d-flex flex-column gap-2">
                @foreach($recentFoods as $rf)
                    <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 overflow-hidden" style="background:#fbf5ee;">
                        <div class="d-flex align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                            <img src="{{ asset($rf->image) }}" class="rounded-2 bg-white border p-1 flex-shrink-0" style="width:42px;height:42px;object-fit:cover;" alt="{{ $rf->name }}">
                            <div class="flex-grow-1" style="min-width: 0;">
                                <div class="fw-bold small text-truncate" title="{{ $rf->name }}">{{ $rf->name }}</div>
                                <div class="text-muted" style="font-size:0.72rem;">{{ number_format($rf->effectivePrice(), 0, ',', '.') }} đ</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.foods.edit', $rf->id) }}" class="btn btn-sm btn-outline-dark rounded-circle flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;" title="Sửa">
                            <i class="bi bi-pencil" style="font-size:0.78rem;"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- =====================================================================
     POPUP MODAL RIÊNG: CHỈNH VỊ TRÍ HÌNH ẢNH KIỂU FACEBOOK
     ===================================================================== -->
<div class="fb-crop-modal-backdrop" id="fbCropModalBackdrop" aria-hidden="true">
    <div class="fb-dark-cropper-dialog" role="dialog" aria-modal="true">
        <div class="fb-dark-cropper-header">
            <h5 class="fb-dark-cropper-title">
                <i class="bi bi-crop me-1"></i> Chỉnh vị trí hình ảnh
            </h5>
            <div class="d-flex align-items-center gap-2">
                <div class="fb-shape-toggle-group">
                    <button type="button" class="fb-shape-btn active" id="btnShapeCircle" title="Khung tròn kiểu Facebook">
                        Hình tròn
                    </button>
                    <button type="button" class="fb-shape-btn" id="btnShapeCard" title="Khung chữ nhật thẻ Menu">
                        Khung Menu
                    </button>
                </div>
                <button type="button" class="fb-modal-close-btn" id="fbModalCloseBtn" title="Đóng">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="fb-dark-stage" id="fbCropStage" tabindex="0">
            <img id="fbSourceImg"
                 src="{{ asset($editingFood->image ?? 'images/cakes/BANH_SINH_NHAT/5270083d9ade37cd63a923a302160775.jpg') }}"
                 alt="Crop Source"
                 draggable="false">

            <!-- Khung sáng ở giữa + Làm tối vùng ảnh bên ngoài -->
            <div class="fb-crop-aperture is-circle-aperture" id="fbCropAperture"></div>

            <!-- Thông báo hướng dẫn nổi giữa ảnh giống Facebook -->
            <div class="fb-center-toast" id="fbCenterToast">
                <i class="bi bi-arrows-move"></i>
                <span>Kéo hoặc dùng các phím mũi tên để đặt lại vị trí hình ảnh</span>
            </div>
        </div>

        <!-- Thanh trượt Zoom xanh dương có nút - và + giống Facebook -->
        <div class="fb-dark-zoom-bar">
            <button type="button" class="fb-dark-zoom-btn" id="fbZoomOutBtn" title="Thu nhỏ">
                <i class="bi bi-dash-lg"></i>
            </button>
            <input type="range"
                   id="fbZoomSlider"
                   class="fb-blue-slider"
                   min="1"
                   max="3"
                   step="0.01"
                   value="1"
                   style="--zoom-pct: 0%;">
            <button type="button" class="fb-dark-zoom-btn" id="fbZoomInBtn" title="Phóng to">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>

        <div class="fb-dark-cropper-footer">
            <button type="button" class="fb-btn-dark-secondary" id="fbResetCropBtn">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại vị trí
            </button>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="fb-btn-dark-secondary" id="fbModalCancelBtn">
                    Hủy
                </button>
                <button type="button" class="fb-btn-blue-primary" id="fbModalApplyBtn">
                    <i class="bi bi-check2 me-1"></i> Lưu vùng hiển thị
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('foodCreateForm');
    const nameInput = document.getElementById('inputFoodName');
    const priceInput = document.getElementById('inputFoodPrice');
    const saleInput = document.getElementById('inputFoodSalePrice');
    const descInput = document.getElementById('inputFoodDesc');
    const imgInput = document.getElementById('inputFoodImage');
    const croppedInput = document.getElementById('croppedImageData');

    const prevName = document.getElementById('previewFoodName');
    const prevPrice = document.getElementById('previewFoodPrice');
    const prevDesc = document.getElementById('previewFoodDesc');
    const prevImg = document.getElementById('previewFoodImg');
    const prevSticker = document.getElementById('previewPromoSticker');

    const modalBackdrop = document.getElementById('fbCropModalBackdrop');
    const closeBtn = document.getElementById('fbModalCloseBtn');
    const cancelBtn = document.getElementById('fbModalCancelBtn');
    const applyBtn = document.getElementById('fbModalApplyBtn');
    const openBtns = [
        document.getElementById('btnOpenCropModal1'),
        document.getElementById('btnOpenCropModal2'),
        document.getElementById('btnOpenCropModal3')
    ];

    const stage = document.getElementById('fbCropStage');
    const sourceImg = document.getElementById('fbSourceImg');
    const aperture = document.getElementById('fbCropAperture');
    const zoomSlider = document.getElementById('fbZoomSlider');
    const zoomOutBtn = document.getElementById('fbZoomOutBtn');
    const zoomInBtn = document.getElementById('fbZoomInBtn');
    const resetBtn = document.getElementById('fbResetCropBtn');
    const btnShapeCircle = document.getElementById('btnShapeCircle');
    const btnShapeCard = document.getElementById('btnShapeCard');

    let naturalW = 800;
    let naturalH = 600;
    let zoom = 1;
    let panX = 0;
    let panY = 0;
    let isDragging = false;
    let startX = 0;
    let startY = 0;
    let startPanX = 0;
    let startPanY = 0;
    let hasUserAdjusted = false;
    let currentMimeType = 'image/jpeg';

    function openCropModal() {
        modalBackdrop.classList.add('show');
        modalBackdrop.setAttribute('aria-hidden', 'false');
        stage.classList.remove('hide-toast');
        requestAnimationFrame(() => {
            applyTransform();
            stage.focus();
        });
    }

    function closeCropModal() {
        modalBackdrop.classList.remove('show');
        modalBackdrop.setAttribute('aria-hidden', 'true');
    }

    openBtns.forEach((btn) => {
        if (btn) btn.addEventListener('click', openCropModal);
    });
    if (closeBtn) closeBtn.addEventListener('click', closeCropModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeCropModal);
    if (applyBtn) {
        applyBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            exportCroppedCanvas();
            closeCropModal();
        });
    }
    modalBackdrop.addEventListener('click', function (e) {
        if (e.target === modalBackdrop) {
            closeCropModal();
        }
    });

    function updatePricePreview() {
        const p = parseInt(priceInput.value || '75000', 10);
        const s = parseInt(saleInput.value || '0', 10);
        const effective = (s > 0 && s < p) ? s : p;
        prevPrice.textContent = effective.toLocaleString('vi-VN') + 'đ';
        if (prevSticker) {
            prevSticker.style.display = (s > 0 && s < p) ? '' : 'none';
        }
    }

    if (nameInput) nameInput.addEventListener('input', () => { prevName.textContent = nameInput.value || 'Tên sản phẩm mới'; });
    if (priceInput) priceInput.addEventListener('input', updatePricePreview);
    if (saleInput) saleInput.addEventListener('input', updatePricePreview);
    if (descInput) descInput.addEventListener('input', () => {
        prevDesc.textContent = descInput.value || 'Mô tả hương vị sản phẩm sẽ hiển thị tại đây...';
    });

    if (btnShapeCircle && btnShapeCard) {
        btnShapeCircle.addEventListener('click', () => {
            btnShapeCircle.classList.add('active');
            btnShapeCard.classList.remove('active');
            aperture.classList.add('is-circle-aperture');
            setTimeout(applyTransform, 50);
        });
        btnShapeCard.addEventListener('click', () => {
            btnShapeCard.classList.add('active');
            btnShapeCircle.classList.remove('active');
            aperture.classList.remove('is-circle-aperture');
            setTimeout(applyTransform, 50);
        });
    }

    function updateSliderFill() {
        if (!zoomSlider) return;
        const min = parseFloat(zoomSlider.min || '1');
        const max = parseFloat(zoomSlider.max || '3');
        const pct = ((zoom - min) / (max - min)) * 100;
        zoomSlider.style.setProperty('--zoom-pct', Math.max(0, Math.min(100, pct)).toFixed(1) + '%');
    }

    function computeGeometry() {
        const stageW = stage.clientWidth || 560;
        const stageH = stage.clientHeight || 380;
        const apW = aperture.clientWidth || 280;
        const apH = aperture.clientHeight || 280;

        const baseScale = Math.max(apW / naturalW, apH / naturalH);
        const renderW = naturalW * baseScale * zoom;
        const renderH = naturalH * baseScale * zoom;

        const maxPanX = Math.max(0, (renderW - apW) / 2);
        const maxPanY = Math.max(0, (renderH - apH) / 2);

        panX = Math.max(-maxPanX, Math.min(maxPanX, panX));
        panY = Math.max(-maxPanY, Math.min(maxPanY, panY));

        return { stageW, stageH, apW, apH, renderW, renderH, maxPanX, maxPanY };
    }

    function applyTransform() {
        const { stageW, stageH, renderW, renderH } = computeGeometry();
        const left = (stageW - renderW) / 2 + panX;
        const top = (stageH - renderH) / 2 + panY;

        sourceImg.style.setProperty('width', renderW + 'px', 'important');
        sourceImg.style.setProperty('height', renderH + 'px', 'important');
        sourceImg.style.setProperty('left', left + 'px', 'important');
        sourceImg.style.setProperty('top', top + 'px', 'important');
        updateSliderFill();
    }

    function exportCroppedCanvas() {
        if (!sourceImg.complete || !naturalW) return;
        const { apW, apH, renderW, renderH } = computeGeometry();
        const outW = 800;
        const outH = Math.round(800 * (apH / apW));
        const ratio = outW / apW;

        const canvas = document.createElement('canvas');
        canvas.width = outW;
        canvas.height = outH;
        const ctx = canvas.getContext('2d');

        if (currentMimeType !== 'image/png') {
            ctx.fillStyle = '#fbf2e6';
            ctx.fillRect(0, 0, outW, outH);
        }

        const drawX = ((apW - renderW) / 2 + panX) * ratio;
        const drawY = ((apH - renderH) / 2 + panY) * ratio;
        const drawW = renderW * ratio;
        const drawH = renderH * ratio;

        try {
            ctx.drawImage(sourceImg, drawX, drawY, drawW, drawH);
            const dataUrl = canvas.toDataURL(currentMimeType, 0.92);
            if (prevImg) {
                prevImg.src = dataUrl;
            }
            if (hasUserAdjusted && croppedInput) {
                croppedInput.value = dataUrl;
            }
        } catch (err) {}
    }

    sourceImg.addEventListener('load', function () {
        naturalW = sourceImg.naturalWidth || 800;
        naturalH = sourceImg.naturalHeight || 600;
        applyTransform();
        if (hasUserAdjusted) {
            exportCroppedCanvas();
        }
    });

    if (sourceImg.complete && sourceImg.naturalWidth) {
        naturalW = sourceImg.naturalWidth;
        naturalH = sourceImg.naturalHeight;
        applyTransform();
    }

    // Khi chọn file ảnh mới -> Tự động bật Popup Chỉnh Vị Trí Hình Ảnh
    if (imgInput) {
        imgInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                currentMimeType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
                const reader = new FileReader();
                reader.onload = (e) => {
                    zoom = 1;
                    panX = 0;
                    panY = 0;
                    if (zoomSlider) zoomSlider.value = '1';
                    hasUserAdjusted = true;
                    sourceImg.src = e.target.result;
                    openCropModal();
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function startDrag(clientX, clientY) {
        isDragging = true;
        hasUserAdjusted = true;
        startX = clientX;
        startY = clientY;
        startPanX = panX;
        startPanY = panY;
        stage.classList.add('is-dragging');
        stage.classList.add('hide-toast');
        stage.focus();
    }

    function moveDrag(clientX, clientY) {
        if (!isDragging) return;
        panX = startPanX + (clientX - startX);
        panY = startPanY + (clientY - startY);
        applyTransform();
    }

    function endDrag() {
        if (!isDragging) return;
        isDragging = false;
        stage.classList.remove('is-dragging');
    }

    stage.addEventListener('mousedown', (e) => {
        e.preventDefault();
        startDrag(e.clientX, e.clientY);
    });
    window.addEventListener('mousemove', (e) => moveDrag(e.clientX, e.clientY));
    window.addEventListener('mouseup', endDrag);

    stage.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) {
            startDrag(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });
    window.addEventListener('touchmove', (e) => {
        if (isDragging && e.touches.length === 1) {
            moveDrag(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });
    window.addEventListener('touchend', endDrag);

    stage.addEventListener('keydown', (e) => {
        const step = 10;
        if (['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
            e.preventDefault();
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            if (e.key === 'ArrowUp') panY -= step;
            if (e.key === 'ArrowDown') panY += step;
            if (e.key === 'ArrowLeft') panX -= step;
            if (e.key === 'ArrowRight') panX += step;
            applyTransform();
        } else if (e.key === 'Escape') {
            closeCropModal();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            hasUserAdjusted = true;
            exportCroppedCanvas();
            closeCropModal();
        }
    });

    stage.addEventListener('wheel', (e) => {
        e.preventDefault();
        hasUserAdjusted = true;
        stage.classList.add('hide-toast');
        const delta = e.deltaY < 0 ? 0.08 : -0.08;
        zoom = Math.max(1, Math.min(3, zoom + delta));
        if (zoomSlider) zoomSlider.value = zoom.toFixed(2);
        applyTransform();
    }, { passive: false });

    if (zoomSlider) {
        zoomSlider.addEventListener('input', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = parseFloat(this.value || '1');
            applyTransform();
        });
    }

    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = Math.max(1, zoom - 0.15);
            if (zoomSlider) zoomSlider.value = zoom.toFixed(2);
            applyTransform();
        });
    }

    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = Math.min(3, zoom + 0.15);
            if (zoomSlider) zoomSlider.value = zoom.toFixed(2);
            applyTransform();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            zoom = 1;
            panX = 0;
            panY = 0;
            if (zoomSlider) zoomSlider.value = '1';
            stage.classList.remove('hide-toast');
            applyTransform();
        });
    }

    window.addEventListener('resize', applyTransform);
});
</script>
@endsection
