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
    max-width: 640px !important;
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
    height: 440px !important;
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
.fb-dark-stage.has-transparent-bg {
    background-color: #202124 !important;
    background-image:
        linear-gradient(45deg, #2b2d30 25%, transparent 25%),
        linear-gradient(-45deg, #2b2d30 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #2b2d30 75%),
        linear-gradient(-45deg, transparent 75%, #2b2d30 75%) !important;
    background-size: 20px 20px !important;
    background-position: 0 0, 0 10px, 10px -10px, -10px 0 !important;
}
.fb-ai-loading-overlay {
    position: absolute !important;
    inset: 0 !important;
    z-index: 30 !important;
    background: rgba(18, 19, 22, 0.86) !important;
    backdrop-filter: blur(6px) !important;
    -webkit-backdrop-filter: blur(6px) !important;
    display: none !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 12px !important;
    color: #f0f2f5 !important;
    text-align: center !important;
    padding: 1.5rem !important;
}
.fb-ai-loading-overlay.show {
    display: flex !important;
}
.fb-ai-spinner {
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    border: 3.5px solid rgba(255, 255, 255, 0.18) !important;
    border-top-color: #38bdf8 !important;
    animation: fbAiSpin 0.8s linear infinite !important;
}
@keyframes fbAiSpin {
    to { transform: rotate(360deg); }
}
.fb-ai-status-bar {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
    padding: 0.6rem 1.25rem !important;
    background: #1e1f21 !important;
    border-top: 1px solid #303133 !important;
    font-size: 0.78rem !important;
    color: #d0d3d8 !important;
}
.fb-ai-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    font-weight: 700 !important;
}
.fb-ai-badge.is-cutout {
    color: #4ade80 !important;
}
.fb-ai-badge.is-original {
    color: #fbbf24 !important;
}
.fb-btn-ai-toggle {
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    background: #303236 !important;
    color: #f0f2f5 !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    padding: 0.32rem 0.8rem !important;
    border-radius: 999px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    transition: all 0.15s ease !important;
}
.fb-btn-ai-toggle:hover:not(:disabled) {
    background: #1b74e4 !important;
    border-color: #1b74e4 !important;
    color: #ffffff !important;
}
.fb-btn-ai-toggle:disabled {
    opacity: 0.55 !important;
    cursor: not-allowed !important;
}
#previewFoodImg.is-cutout-preview {
    object-fit: contain !important;
    padding: 14px !important;
    filter: drop-shadow(0 12px 16px rgba(38, 20, 12, 0.22));
}
.gallery-thumbs-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.gallery-thumb-card {
    position: relative;
    width: 112px;
    background: #fbf5ee;
    border: 1.5px solid #e6d5c3;
    border-radius: 14px;
    padding: 6px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
}
.gallery-thumb-card.is-main-slot {
    border-color: var(--crumbo-caramel-dark);
    box-shadow: 0 4px 12px rgba(201, 115, 59, 0.16);
}
.gallery-thumb-box {
    width: 96px;
    height: 76px;
    border-radius: 10px;
    overflow: hidden;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.gallery-thumb-box.is-png-checker {
    background-color: #f3ece4;
    background-image:
        linear-gradient(45deg, #e5dacd 25%, transparent 25%),
        linear-gradient(-45deg, #e5dacd 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #e5dacd 75%),
        linear-gradient(-45deg, transparent 75%, #e5dacd 75%);
    background-size: 12px 12px;
    background-position: 0 0, 0 6px, 6px -6px, -6px 0;
}
.gallery-thumb-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.gallery-thumb-remove {
    position: absolute;
    top: -7px;
    right: -7px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: none;
    background: #dc2626;
    color: #fff;
    font-size: 0.72rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(220, 38, 38, 0.35);
}
.gallery-thumb-remove:hover {
    background: #b91c1c;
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
    width: 400px !important;
    height: 300px !important;
    border-radius: 18px !important;
    box-shadow: 0 0 0 9999px rgba(12, 12, 14, 0.62) !important;
    border: 1.5px solid rgba(255, 255, 255, 0.25) !important;
    pointer-events: none !important;
    z-index: 5 !important;
    transition: border-radius 0.25s ease, width 0.25s ease, height 0.25s ease !important;
}
.fb-crop-aperture.is-circle-aperture {
    width: 380px !important;
    height: 380px !important;
    border-radius: 50% !important;
}
@media (max-width: 520px) {
    .fb-dark-stage {
        height: min(340px, 65vw) !important;
    }
    .fb-crop-aperture {
        width: min(280px, 80vw) !important;
        height: min(210px, 60vw) !important;
    }
    .fb-crop-aperture.is-circle-aperture {
        width: min(260px, 76vw) !important;
        height: min(260px, 76vw) !important;
    }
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
                    <a href="{{ route('admin.foods.create') }}" class="btn btn-sm btn-outline-secondary rounded-pill text-nowrap flex-shrink-0">
                        <i class="bi bi-plus-lg"></i> Thêm mới
                    </a>
                @endif
            </div>

            <form id="foodCreateForm"
                  action="{{ $editingFood ? route('admin.foods.update', $editingFood->id) : route('admin.foods.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="row g-3">
                @csrf
                @if($editingFood)
                    @method('PUT')
                @endif
                <input type="hidden" name="cropped_image_data" id="croppedImageData" value="">
                <input type="hidden" name="gallery_submitted" value="1">
                <input type="file" name="upload_files[]" id="hiddenUploadFilesInput" class="d-none" multiple>
                <div id="galleryHiddenInputs" class="d-none"></div>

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
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <label class="form-label fw-bold small mb-1 text-nowrap">Danh mục *</label>
                        <a href="{{ route('admin.categories.index') }}" class="small fw-bold text-decoration-none text-nowrap" style="color:var(--crumbo-caramel-dark);font-size:0.75rem;">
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
                    <input type="text"
                           inputmode="numeric"
                           pattern="[1-9][0-9]{0,8}"
                           maxlength="9"
                           autocomplete="off"
                           name="price"
                           id="inputFoodPrice"
                           class="form-control js-positive-int-only"
                           placeholder="VD: 75000 hoặc 75555"
                           value="{{ old('price', isset($editingFood) ? (int) $editingFood->price : '') }}"
                           required>
                    <small class="text-muted" style="font-size:0.72rem;">Số nguyên dương, tối đa 999.999.999đ.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">Giá khuyến mãi (VNĐ)</label>
                    <input type="text"
                           inputmode="numeric"
                           pattern="[1-9][0-9]{0,8}"
                           maxlength="9"
                           autocomplete="off"
                           name="sale_price"
                           id="inputFoodSalePrice"
                           class="form-control js-positive-int-only"
                           placeholder="VD: 65000 hoặc 64999"
                           value="{{ old('sale_price', isset($editingFood) && $editingFood->sale_price ? (int) $editingFood->sale_price : '') }}">
                    <small class="text-muted" style="font-size:0.72rem;">Số nguyên dương nhỏ hơn giá niêm yết.</small>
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
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <label class="form-label fw-bold small mb-0">Hình ảnh sản phẩm (tối đa 3 ảnh — .png tách nền 3D hoặc .jpg)</label>
                        <span class="badge rounded-pill bg-dark text-warning" id="galleryCountBadge" style="font-size:0.7rem;">0/3 ảnh</span>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <input type="file"
                               id="inputFoodImage"
                               class="form-control"
                               accept="image/*"
                               multiple>
                        <button type="button"
                                class="btn-crumbo-outline flex-shrink-0 text-nowrap justify-content-center"
                                id="btnOpenCropModal1"
                                title="Mở popup chỉnh vị trí & tách nền ảnh chính">
                            <i class="bi bi-crop"></i> Chỉnh vị trí ảnh
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1">Chọn 1 đến tối đa 3 ảnh (ảnh đầu tiên là ảnh chính; toàn bộ ảnh sẽ hiển thị ở mục "Các góc chụp &amp; biến thể" trên trang chi tiết).</small>
                    <div id="galleryLimitAlert" class="small text-danger fw-semibold mt-1 d-none"></div>
                    <div class="gallery-thumbs-strip" id="galleryThumbsStrip"></div>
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
                                    <th>STT</th>
                                    <th>Nhóm tùy chọn</th>
                                    <th>Tên kích cỡ / Phụ kiện</th>
                                    <th>Phụ thu</th>
                                    <th class="text-end">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($editingFood->options as $opt)
                                    <tr>
                                        <td class="fw-bold text-nowrap">#{{ $loop->iteration }}</td>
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
                        <input type="number" name="extra_price" value="15000" min="0" max="999999999" step="1" class="form-control" required>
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

            <!-- Lớp phủ tiến trình Tự động tách phông nền bằng AI -->
            <div class="fb-ai-loading-overlay" id="fbAiLoadingOverlay">
                <div class="fb-ai-spinner"></div>
                <div class="fw-bold" style="font-size:0.9rem;">Đang tự động tách phông nền bằng AI...</div>
                <div class="small" id="fbAiProgressText" style="color:#9ca3af;max-width:340px;">
                    Lần đầu có thể mất vài giây để tải mô hình AI vào bộ nhớ đệm trình duyệt.
                </div>
                <button type="button" class="fb-btn-dark-secondary mt-1" id="fbAiSkipBtn" style="font-size:0.76rem;padding:0.35rem 0.9rem;">
                    Bỏ qua, dùng ảnh gốc
                </button>
            </div>
        </div>

        <!-- Thanh trạng thái Tách nền AI + Hoàn tác về ảnh gốc -->
        <div class="fb-ai-status-bar">
            <span class="fb-ai-badge is-original" id="fbAiStatusBadge">
                <i class="bi bi-stars"></i>
                <span id="fbAiStatusText">Chưa tách nền (dùng ảnh gốc)</span>
            </span>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="fb-btn-ai-toggle" id="fbToggleBgRemoveBtn">
                    <i class="bi bi-magic"></i>
                    <span id="fbToggleBgRemoveLabel">Tách phông nền AI</span>
                </button>
            </div>
        </div>

        <!-- Thanh trượt Zoom trục Z (Thu nhỏ 30% ↔ Phóng to 350%) -->
        <div class="fb-dark-zoom-bar">
            <button type="button" class="fb-dark-zoom-btn" id="fbZoomOutBtn" title="Thu nhỏ">
                <i class="bi bi-dash-lg"></i>
            </button>
            <input type="range"
                   id="fbZoomSlider"
                   class="fb-blue-slider"
                   min="0.3"
                   max="3.5"
                   step="0.01"
                   value="1"
                   style="--zoom-pct: 21.9%;">
            <button type="button" class="fb-dark-zoom-btn" id="fbZoomInBtn" title="Phóng to">
                <i class="bi bi-plus-lg"></i>
            </button>
            <span id="fbZoomPercentLabel" class="small fw-bold" style="color:#b0b3b8;min-width:44px;text-align:right;">100%</span>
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
    const aiOverlay = document.getElementById('fbAiLoadingOverlay');
    const aiProgressText = document.getElementById('fbAiProgressText');
    const aiSkipBtn = document.getElementById('fbAiSkipBtn');
    const aiStatusBadge = document.getElementById('fbAiStatusBadge');
    const aiStatusText = document.getElementById('fbAiStatusText');
    const toggleBgRemoveBtn = document.getElementById('fbToggleBgRemoveBtn');
    const toggleBgRemoveLabel = document.getElementById('fbToggleBgRemoveLabel');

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

    // Quản lý tối đa 3 ảnh (1 ảnh chính + tối đa 2 ảnh phụ) & tách nền AI cho từng ảnh
    const MAX_GALLERY_IMAGES = 3;
    const galleryThumbsStrip = document.getElementById('galleryThumbsStrip');
    const galleryCountBadge = document.getElementById('galleryCountBadge');
    const galleryLimitAlert = document.getElementById('galleryLimitAlert');
    const galleryHiddenInputs = document.getElementById('galleryHiddenInputs');
    const hiddenUploadFilesInput = document.getElementById('hiddenUploadFilesInput');
    const defaultPreviewSrc = "{{ asset('images/cakes/BANH_SINH_NHAT/5270083d9ade37cd63a923a302160775.jpg') }}";

    @php
        $initialGallerySlots = [];
        if (isset($editingFood) && $editingFood) {
            if ($editingFood->image) {
                $initialGallerySlots[] = [
                    'mode'       => 'existing',
                    'path'       => $editingFood->image,
                    'previewUrl' => asset($editingFood->image),
                ];
            }
            if ($editingFood->relationLoaded('images') || $editingFood->images) {
                foreach ($editingFood->images->sortBy('sort_order')->take(2) as $gImg) {
                    if ($gImg->image_path && $gImg->image_path !== $editingFood->image) {
                        $initialGallerySlots[] = [
                            'mode'       => 'existing',
                            'path'       => $gImg->image_path,
                            'previewUrl' => asset($gImg->image_path),
                        ];
                    }
                }
            }
        }
        $initialGallerySlots = array_slice($initialGallerySlots, 0, 3);
    @endphp

    let gallerySlots = @json($initialGallerySlots).map((item) => ({
        mode: 'existing',
        path: item.path,
        file: null,
        originalUrl: item.previewUrl,
        cutoutUrl: null,
        previewUrl: item.previewUrl,
        croppedData: null,
        isCutout: item.previewUrl.toLowerCase().endsWith('.png'),
    }));

    let activeSlotIndex = gallerySlots.length > 0 ? 0 : -1;
    let originalImageDataUrl = gallerySlots[0] ? gallerySlots[0].originalUrl : sourceImg.src;
    let cutoutImageDataUrl = null;
    let isUsingCutout = false;
    let aiJobCounter = 0;
    let aiModulePromise = null;

    function showGalleryWarning(msg) {
        if (!galleryLimitAlert) return;
        if (!msg) {
            galleryLimitAlert.classList.add('d-none');
            galleryLimitAlert.textContent = '';
        } else {
            galleryLimitAlert.textContent = msg;
            galleryLimitAlert.classList.remove('d-none');
        }
    }

    function syncGalleryFormInputs() {
        if (!galleryHiddenInputs) return;
        galleryHiddenInputs.innerHTML = '';

        const dt = typeof DataTransfer !== 'undefined' ? new DataTransfer() : null;
        let fileCounter = 0;

        gallerySlots.slice(0, MAX_GALLERY_IMAGES).forEach((slot, idx) => {
            const addHidden = (name, val) => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = name;
                inp.value = val;
                galleryHiddenInputs.appendChild(inp);
            };

            if (slot.croppedData) {
                addHidden(`gallery_slots[${idx}][mode]`, 'cropped');
                addHidden(`gallery_slots[${idx}][data]`, slot.croppedData);
            } else if (slot.mode === 'existing' && slot.path) {
                addHidden(`gallery_slots[${idx}][mode]`, 'existing');
                addHidden(`gallery_slots[${idx}][path]`, slot.path);
            } else if (slot.file && dt) {
                dt.items.add(slot.file);
                addHidden(`gallery_slots[${idx}][mode]`, 'upload');
                addHidden(`gallery_slots[${idx}][file_index]`, String(fileCounter));
                fileCounter++;
            } else if (slot.previewUrl && slot.previewUrl.startsWith('data:image/')) {
                addHidden(`gallery_slots[${idx}][mode]`, 'cropped');
                addHidden(`gallery_slots[${idx}][data]`, slot.previewUrl);
            }
        });

        if (hiddenUploadFilesInput && dt) {
            hiddenUploadFilesInput.files = dt.files;
        }
        if (croppedInput) {
            croppedInput.value = (gallerySlots[0] && gallerySlots[0].croppedData) ? gallerySlots[0].croppedData : '';
        }
    }

    function syncMainPreviewCard() {
        if (!prevImg) return;
        if (gallerySlots.length > 0) {
            const mainSlot = gallerySlots[0];
            prevImg.src = mainSlot.previewUrl;
            const isPng = mainSlot.isCutout || mainSlot.previewUrl.startsWith('data:image/png') || mainSlot.previewUrl.toLowerCase().endsWith('.png');
            prevImg.classList.toggle('is-cutout-preview', isPng);
        } else {
            prevImg.src = defaultPreviewSrc;
            prevImg.classList.remove('is-cutout-preview');
        }
    }

    function renderGalleryThumbs() {
        if (galleryCountBadge) {
            galleryCountBadge.textContent = `${gallerySlots.length}/${MAX_GALLERY_IMAGES} ảnh`;
        }
        if (!galleryThumbsStrip) return;
        galleryThumbsStrip.innerHTML = '';

        gallerySlots.forEach((slot, idx) => {
            const card = document.createElement('div');
            card.className = 'gallery-thumb-card' + (idx === 0 ? ' is-main-slot' : '');

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'gallery-thumb-remove';
            removeBtn.title = 'Xóa ảnh này';
            removeBtn.innerHTML = '<i class="bi bi-x"></i>';
            removeBtn.addEventListener('click', () => {
                gallerySlots.splice(idx, 1);
                if (activeSlotIndex >= gallerySlots.length) {
                    activeSlotIndex = gallerySlots.length - 1;
                }
                showGalleryWarning('');
                renderGalleryThumbs();
                syncMainPreviewCard();
                syncGalleryFormInputs();
            });

            const box = document.createElement('div');
            const isPng = slot.isCutout || slot.previewUrl.startsWith('data:image/png') || slot.previewUrl.toLowerCase().endsWith('.png');
            box.className = 'gallery-thumb-box' + (isPng ? ' is-png-checker' : '');
            const thumbImg = document.createElement('img');
            thumbImg.src = slot.previewUrl;
            thumbImg.style.objectFit = isPng ? 'contain' : 'cover';
            thumbImg.alt = idx === 0 ? 'Ảnh chính' : `Ảnh phụ ${idx + 1}`;
            box.appendChild(thumbImg);

            const badge = document.createElement('div');
            badge.className = 'fw-bold text-center';
            badge.style.fontSize = '0.68rem';
            badge.style.color = idx === 0 ? '#c9733b' : '#5c5752';
            badge.textContent = idx === 0 ? 'Ảnh chính (1)' : `Ảnh phụ (${idx + 1})`;

            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'btn btn-xs btn-outline-dark rounded-pill w-100 py-0 px-2';
            editBtn.style.fontSize = '0.68rem';
            editBtn.innerHTML = '<i class="bi bi-crop"></i> Chỉnh ảnh';
            editBtn.addEventListener('click', () => openCropModalForSlot(idx, false));

            card.appendChild(removeBtn);
            card.appendChild(box);
            card.appendChild(badge);
            card.appendChild(editBtn);
            galleryThumbsStrip.appendChild(card);
        });

        syncMainPreviewCard();
        syncGalleryFormInputs();
    }

    function openCropModalForSlot(slotIdx, autoRunAi = false) {
        if (slotIdx < 0 || slotIdx >= gallerySlots.length) {
            openCropModal();
            return;
        }
        activeSlotIndex = slotIdx;
        const slot = gallerySlots[slotIdx];
        zoom = 1;
        panX = 0;
        panY = 0;
        if (zoomSlider) zoomSlider.value = '1';
        originalImageDataUrl = slot.originalUrl;
        cutoutImageDataUrl = slot.cutoutUrl;
        isUsingCutout = !!(slot.isCutout && slot.cutoutUrl);
        currentMimeType = isUsingCutout ? 'image/png' : 'image/jpeg';
        sourceImg.src = isUsingCutout ? slot.cutoutUrl : slot.originalUrl;
        updateBgStatusUI();
        openCropModal();
        if (autoRunAi && !slot.cutoutUrl) {
            runAutoBackgroundRemoval(slot.originalUrl);
        }
    }

    function updateBgStatusUI() {
        if (!aiStatusBadge || !aiStatusText || !toggleBgRemoveLabel) return;
        if (isUsingCutout) {
            aiStatusBadge.classList.remove('is-original');
            aiStatusBadge.classList.add('is-cutout');
            aiStatusText.textContent = 'Đã tách phông nền (PNG trong suốt)';
            toggleBgRemoveLabel.textContent = 'Hoàn tác về ảnh gốc';
            stage.classList.add('has-transparent-bg');
        } else {
            aiStatusBadge.classList.remove('is-cutout');
            aiStatusBadge.classList.add('is-original');
            aiStatusText.textContent = 'Đang dùng ảnh gốc';
            toggleBgRemoveLabel.textContent = cutoutImageDataUrl ? 'Dùng ảnh đã tách nền' : 'Tách phông nền AI';
            stage.classList.remove('has-transparent-bg');
        }
    }

    function setAiLoading(loading, msg) {
        if (aiOverlay) aiOverlay.classList.toggle('show', !!loading);
        if (aiProgressText && msg) aiProgressText.textContent = msg;
        if (toggleBgRemoveBtn) toggleBgRemoveBtn.disabled = !!loading;
        if (applyBtn) applyBtn.disabled = !!loading;
    }

    function loadImageElement(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = (err) => reject(err);
            img.src = src;
        });
    }

    // Kiểm tra xem ảnh PNG đã có nền trong suốt sẵn hay chưa
    async function hasTransparentBorder(imgSrc) {
        try {
            const img = await loadImageElement(imgSrc);
            const c = document.createElement('canvas');
            const w = Math.min(200, img.naturalWidth || 200);
            const h = Math.min(200, img.naturalHeight || 200);
            c.width = w;
            c.height = h;
            const ctx = c.getContext('2d', { willReadFrequently: true });
            ctx.drawImage(img, 0, 0, w, h);
            const data = ctx.getImageData(0, 0, w, h).data;
            let borderPixels = 0;
            let transparentPixels = 0;
            for (let x = 0; x < w; x++) {
                const topA = data[(x) * 4 + 3];
                const botA = data[((h - 1) * w + x) * 4 + 3];
                borderPixels += 2;
                if (topA < 30) transparentPixels++;
                if (botA < 30) transparentPixels++;
            }
            for (let y = 0; y < h; y++) {
                const leftA = data[(y * w) * 4 + 3];
                const rightA = data[(y * w + (w - 1)) * 4 + 3];
                borderPixels += 2;
                if (leftA < 30) transparentPixels++;
                if (rightA < 30) transparentPixels++;
            }
            return borderPixels > 0 && (transparentPixels / borderPixels) > 0.15;
        } catch (e) {
            return false;
        }
    }

    // Thu gọn ảnh trước khi đưa vào AI (tối đa 1200px) để tách nền nhanh & mượt
    async function prepareBlobForAi(imgSrc) {
        const img = await loadImageElement(imgSrc);
        const maxSide = 1200;
        let w = img.naturalWidth || 800;
        let h = img.naturalHeight || 800;
        if (Math.max(w, h) > maxSide) {
            const s = maxSide / Math.max(w, h);
            w = Math.round(w * s);
            h = Math.round(h * s);
        }
        const c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        const ctx = c.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);
        return await new Promise((resolve) => c.toBlob(resolve, 'image/png'));
    }

    // Nạp thư viện tách nền AI chạy trực tiếp trên trình duyệt (WebAssembly, không cần server)
    async function loadAiBgRemover() {
        if (!aiModulePromise) {
            aiModulePromise = (async () => {
                const urls = [
                    'https://esm.sh/@imgly/background-removal@1.5.5',
                    'https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.5.5/+esm'
                ];
                let lastErr = null;
                for (const u of urls) {
                    try {
                        const mod = await import(u);
                        if (mod && typeof mod.removeBackground === 'function') {
                            return mod.removeBackground;
                        }
                    } catch (e) {
                        lastErr = e;
                    }
                }
                throw lastErr || new Error('Không thể tải mô hình AI tách nền');
            })();
        }
        return aiModulePromise;
    }

    // Bộ dự phòng tách nền cục bộ (Flood-fill theo màu viền + làm mềm biên) nếu máy không có mạng
    async function localEdgeFloodCutout(imgSrc) {
        const img = await loadImageElement(imgSrc);
        const maxSide = 1000;
        let w = img.naturalWidth || 800;
        let h = img.naturalHeight || 800;
        if (Math.max(w, h) > maxSide) {
            const s = maxSide / Math.max(w, h);
            w = Math.round(w * s);
            h = Math.round(h * s);
        }
        const c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        const ctx = c.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(img, 0, 0, w, h);
        const imgData = ctx.getImageData(0, 0, w, h);
        const d = imgData.data;

        // Lấy mẫu màu nền từ 4 góc
        const corners = [
            [0, 0], [w - 1, 0], [0, h - 1], [w - 1, h - 1],
            [Math.floor(w / 2), 0], [0, Math.floor(h / 2)], [w - 1, Math.floor(h / 2)]
        ];
        const samples = corners.map(([x, y]) => {
            const i = (y * w + x) * 4;
            return [d[i], d[i + 1], d[i + 2]];
        });

        const tol = 46;
        const softTol = 68;
        const colorDistToBg = (r, g, b) => {
            let best = 999;
            for (const [sr, sg, sb] of samples) {
                const dist = Math.sqrt((r - sr) ** 2 + (g - sg) ** 2 + (b - sb) ** 2);
                if (dist < best) best = dist;
            }
            return best;
        };

        const visited = new Uint8Array(w * h);
        const queue = new Int32Array(w * h);
        let head = 0, tail = 0;

        const enqueue = (x, y) => {
            const idx = y * w + x;
            if (visited[idx]) return;
            const p = idx * 4;
            if (colorDistToBg(d[p], d[p + 1], d[p + 2]) <= softTol) {
                visited[idx] = 1;
                queue[tail++] = idx;
            }
        };

        for (let x = 0; x < w; x++) { enqueue(x, 0); enqueue(x, h - 1); }
        for (let y = 0; y < h; y++) { enqueue(0, y); enqueue(w - 1, y); }

        while (head < tail) {
            const idx = queue[head++];
            const p = idx * 4;
            const dist = colorDistToBg(d[p], d[p + 1], d[p + 2]);
            if (dist <= tol) {
                d[p + 3] = 0;
            } else {
                const factor = Math.min(1, Math.max(0, (dist - tol) / (softTol - tol)));
                d[p + 3] = Math.round(d[p + 3] * factor);
            }
            const x = idx % w;
            const y = (idx - x) / w;
            if (x > 0) enqueue(x - 1, y);
            if (x < w - 1) enqueue(x + 1, y);
            if (y > 0) enqueue(x, y - 1);
            if (y < h - 1) enqueue(x, y + 1);
        }

        ctx.putImageData(imgData, 0, 0);
        return c.toDataURL('image/png');
    }

    async function runAutoBackgroundRemoval(srcUrl) {
        const jobId = ++aiJobCounter;

        // Nếu ảnh upload đã có nền trong suốt sẵn -> dùng luôn không cần tách lại
        const alreadyCutout = await hasTransparentBorder(srcUrl);
        if (jobId !== aiJobCounter) return;
        if (alreadyCutout) {
            cutoutImageDataUrl = srcUrl;
            isUsingCutout = true;
            currentMimeType = 'image/png';
            updateBgStatusUI();
            if (aiStatusText) aiStatusText.textContent = 'Ảnh đã tách nền sẵn (PNG trong suốt)';
            return;
        }

        setAiLoading(true, 'Đang phân tích và tách chủ thể bánh bằng AI (lần đầu cần vài giây để tải mô hình)...');
        try {
            const blob = await prepareBlobForAi(srcUrl);
            if (jobId !== aiJobCounter) return;

            let resultDataUrl = null;
            try {
                const removeBackground = await loadAiBgRemover();
                if (jobId !== aiJobCounter) return;
                const resultBlob = await removeBackground(blob, {
                    model: 'isnet_quint8',
                    output: { format: 'image/png', quality: 0.92 },
                    progress: (key, current, total) => {
                        if (jobId !== aiJobCounter) return;
                        if (total > 0 && aiProgressText) {
                            const pct = Math.min(100, Math.round((current / total) * 100));
                            aiProgressText.textContent = key && key.includes('fetch')
                                ? `Đang tải mô hình AI tách nền (${pct}%)...`
                                : `Đang xử lý tách phông nền bánh (${pct}%)...`;
                        }
                    }
                });
                if (jobId !== aiJobCounter) return;
                resultDataUrl = await new Promise((resolve) => {
                    const fr = new FileReader();
                    fr.onload = () => resolve(fr.result);
                    fr.readAsDataURL(resultBlob);
                });
            } catch (aiErr) {
                if (jobId !== aiJobCounter) return;
                if (aiProgressText) {
                    aiProgressText.textContent = 'Đang dùng chế độ tách nền nhanh cục bộ...';
                }
                resultDataUrl = await localEdgeFloodCutout(srcUrl);
            }

            if (jobId !== aiJobCounter || !resultDataUrl) return;
            cutoutImageDataUrl = resultDataUrl;
            isUsingCutout = true;
            currentMimeType = 'image/png';
            hasUserAdjusted = true;
            if (activeSlotIndex >= 0 && gallerySlots[activeSlotIndex]) {
                gallerySlots[activeSlotIndex].cutoutUrl = cutoutImageDataUrl;
                gallerySlots[activeSlotIndex].isCutout = true;
                gallerySlots[activeSlotIndex].previewUrl = cutoutImageDataUrl;
                gallerySlots[activeSlotIndex].croppedData = cutoutImageDataUrl;
                renderGalleryThumbs();
            }
            sourceImg.src = cutoutImageDataUrl;
            updateBgStatusUI();
        } finally {
            if (jobId === aiJobCounter) {
                setAiLoading(false);
            }
        }
    }

    if (aiSkipBtn) {
        aiSkipBtn.addEventListener('click', function () {
            aiJobCounter++;
            setAiLoading(false);
            isUsingCutout = false;
            sourceImg.src = originalImageDataUrl;
            updateBgStatusUI();
        });
    }

    if (toggleBgRemoveBtn) {
        toggleBgRemoveBtn.addEventListener('click', function () {
            if (isUsingCutout) {
                // Hoàn tác về ảnh gốc tức thì
                isUsingCutout = false;
                hasUserAdjusted = true;
                if (activeSlotIndex >= 0 && gallerySlots[activeSlotIndex]) {
                    gallerySlots[activeSlotIndex].isCutout = false;
                    gallerySlots[activeSlotIndex].previewUrl = gallerySlots[activeSlotIndex].originalUrl;
                    gallerySlots[activeSlotIndex].croppedData = null;
                    renderGalleryThumbs();
                }
                sourceImg.src = originalImageDataUrl;
                updateBgStatusUI();
            } else if (cutoutImageDataUrl) {
                // Chuyển lại sang bản đã tách nền (không cần chạy lại AI)
                isUsingCutout = true;
                currentMimeType = 'image/png';
                hasUserAdjusted = true;
                if (activeSlotIndex >= 0 && gallerySlots[activeSlotIndex]) {
                    gallerySlots[activeSlotIndex].isCutout = true;
                    gallerySlots[activeSlotIndex].previewUrl = cutoutImageDataUrl;
                    gallerySlots[activeSlotIndex].croppedData = cutoutImageDataUrl;
                    renderGalleryThumbs();
                }
                sourceImg.src = cutoutImageDataUrl;
                updateBgStatusUI();
            } else {
                // Chạy tách nền AI cho ảnh hiện tại (kể cả khi đang sửa sản phẩm cũ)
                runAutoBackgroundRemoval(originalImageDataUrl);
            }
        });
    }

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
        aiJobCounter++;
        setAiLoading(false);
        modalBackdrop.classList.remove('show');
        modalBackdrop.setAttribute('aria-hidden', 'true');
    }

    openBtns.forEach((btn) => {
        if (btn) btn.addEventListener('click', () => {
            if (gallerySlots.length > 0) {
                openCropModalForSlot(0, false);
            } else {
                openCropModal();
            }
        });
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

    function sanitizePositiveIntInput(el) {
        if (!el) return;
        const maxLen = parseInt(el.getAttribute('maxlength') || '9', 10) || 9;
        const cleaned = String(el.value || '').replace(/[^0-9]/g, '').replace(/^0+/, '').slice(0, maxLen);
        if (el.value !== cleaned) {
            el.value = cleaned;
        }
    }

    document.querySelectorAll('.js-positive-int-only').forEach((inp) => {
        inp.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
            if (allowedKeys.includes(e.key)) return;
            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
                return;
            }
            // Không cho gõ số 0 ở đầu để luôn là số dương (> 0)
            if (e.key === '0' && this.selectionStart === 0 && (this.value === '' || this.selectionEnd === this.value.length)) {
                e.preventDefault();
            }
        });
        inp.addEventListener('input', function () {
            sanitizePositiveIntInput(this);
            updatePricePreview();
        });
        inp.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
            const digits = pasted.replace(/[^0-9]/g, '');
            const start = this.selectionStart || 0;
            const end = this.selectionEnd || 0;
            const maxLen = parseInt(this.getAttribute('maxlength') || '9', 10) || 9;
            const merged = (this.value.slice(0, start) + digits + this.value.slice(end)).replace(/[^0-9]/g, '').replace(/^0+/, '').slice(0, maxLen);
            this.value = merged;
            updatePricePreview();
        });
    });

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

    const MIN_ZOOM = 0.3;
    const MAX_ZOOM = 3.5;
    const zoomPercentLabel = document.getElementById('fbZoomPercentLabel');

    function updateSliderFill() {
        if (!zoomSlider) return;
        const pct = ((zoom - MIN_ZOOM) / (MAX_ZOOM - MIN_ZOOM)) * 100;
        zoomSlider.style.setProperty('--zoom-pct', Math.max(0, Math.min(100, pct)).toFixed(1) + '%');
        if (zoomPercentLabel) {
            zoomPercentLabel.textContent = Math.round(zoom * 100) + '%';
        }
    }

    function computeGeometry() {
        const stageW = stage.clientWidth || 600;
        const stageH = stage.clientHeight || 440;
        const apW = aperture.clientWidth || 380;
        const apH = aperture.clientHeight || 380;

        // Khớp gọn toàn bộ ảnh vào khung ở mức 100%, cho phép thu nhỏ/phóng to tự do theo trục Z
        const baseScale = Math.min(apW / naturalW, apH / naturalH);
        const renderW = naturalW * baseScale * zoom;
        const renderH = naturalH * baseScale * zoom;

        // Di chuyển tự do trục X, Y toàn bộ ảnh — đi hết ảnh (còn mép 24px để nắm kéo lại) thì dừng
        const minOverlap = Math.min(24, renderW / 2, renderH / 2);
        const maxPanX = Math.max(0, (apW + renderW) / 2 - minOverlap);
        const maxPanY = Math.max(0, (apH + renderH) / 2 - minOverlap);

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
        const isCircleMode = aperture && aperture.classList.contains('is-circle-aperture');
        const outW = 720;
        const outH = Math.round(outW * (apH / apW));
        const ratio = outW / apW;

        const canvas = document.createElement('canvas');
        canvas.width = outW;
        canvas.height = outH;
        const ctx = canvas.getContext('2d');

        // Nếu đang ở chế độ tách nền hoặc khung Hình tròn -> luôn xuất PNG trong suốt
        const exportAsPng = isUsingCutout || isCircleMode || currentMimeType === 'image/png';

        if (!exportAsPng) {
            ctx.fillStyle = '#fbf2e6';
            ctx.fillRect(0, 0, outW, outH);
        }

        if (isCircleMode) {
            ctx.save();
            ctx.beginPath();
            ctx.arc(outW / 2, outH / 2, Math.min(outW, outH) / 2, 0, Math.PI * 2);
            ctx.closePath();
            ctx.clip();
        }

        const drawX = ((apW - renderW) / 2 + panX) * ratio;
        const drawY = ((apH - renderH) / 2 + panY) * ratio;
        const drawW = renderW * ratio;
        const drawH = renderH * ratio;

        try {
            ctx.drawImage(sourceImg, drawX, drawY, drawW, drawH);
            if (isCircleMode) {
                ctx.restore();
            }
            const outMime = exportAsPng ? 'image/png' : 'image/jpeg';
            const dataUrl = canvas.toDataURL(outMime, 0.92);
            if (activeSlotIndex >= 0 && gallerySlots[activeSlotIndex]) {
                gallerySlots[activeSlotIndex].previewUrl = dataUrl;
                gallerySlots[activeSlotIndex].croppedData = dataUrl;
                gallerySlots[activeSlotIndex].isCutout = exportAsPng;
                renderGalleryThumbs();
            } else {
                if (prevImg) {
                    prevImg.src = dataUrl;
                    prevImg.classList.toggle('is-cutout-preview', exportAsPng);
                }
                if (hasUserAdjusted && croppedInput) {
                    croppedInput.value = dataUrl;
                }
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

    // Khi chọn 1..3 file ảnh mới -> Thêm vào danh sách tối đa 3 ảnh & mở Popup tự tách nền cho ảnh mới đầu tiên
    if (imgInput) {
        imgInput.addEventListener('change', function () {
            const picked = Array.from(this.files || []);
            if (!picked.length) return;

            const remaining = MAX_GALLERY_IMAGES - gallerySlots.length;
            if (remaining <= 0) {
                showGalleryWarning('Mỗi sản phẩm chỉ được tải lên tối đa 3 ảnh. Hãy bấm dấu X để xóa bớt ảnh cũ trước khi thêm ảnh mới.');
                this.value = '';
                return;
            }

            let toAdd = picked;
            if (picked.length > remaining) {
                toAdd = picked.slice(0, remaining);
                showGalleryWarning(`Chỉ được tải lên tối đa ${MAX_GALLERY_IMAGES} ảnh. Hệ thống đã chọn ${toAdd.length} ảnh đầu tiên.`);
            } else {
                showGalleryWarning('');
            }

            const firstNewIdx = gallerySlots.length;
            let loadedCount = 0;

            toAdd.forEach((file) => {
                const slot = {
                    mode: 'upload',
                    path: null,
                    file: file,
                    originalUrl: '',
                    cutoutUrl: null,
                    previewUrl: '',
                    croppedData: null,
                    isCutout: file.type === 'image/png',
                };
                gallerySlots.push(slot);

                const reader = new FileReader();
                reader.onload = (e) => {
                    slot.originalUrl = e.target.result;
                    slot.previewUrl = e.target.result;
                    loadedCount++;
                    if (loadedCount === toAdd.length) {
                        renderGalleryThumbs();
                        hasUserAdjusted = true;
                        openCropModalForSlot(firstNewIdx, true);
                    }
                };
                reader.readAsDataURL(file);
            });

            this.value = '';
        });
    }

    renderGalleryThumbs();
    updateBgStatusUI();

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
        zoom = Math.max(MIN_ZOOM, Math.min(MAX_ZOOM, zoom + delta));
        if (zoomSlider) zoomSlider.value = zoom.toFixed(2);
        applyTransform();
    }, { passive: false });

    if (zoomSlider) {
        zoomSlider.addEventListener('input', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = Math.max(MIN_ZOOM, Math.min(MAX_ZOOM, parseFloat(this.value || '1')));
            applyTransform();
        });
    }

    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = Math.max(MIN_ZOOM, zoom - 0.15);
            if (zoomSlider) zoomSlider.value = zoom.toFixed(2);
            applyTransform();
        });
    }

    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', function () {
            hasUserAdjusted = true;
            stage.classList.add('hide-toast');
            zoom = Math.min(MAX_ZOOM, zoom + 0.15);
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
