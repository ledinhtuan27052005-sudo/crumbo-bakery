@extends('layouts.admin')

@section('title', 'Quản Lý Mã Giảm Giá (Coupons) — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 4 — BẢNG COUPONS &amp; COUPON_USAGES</span>
    <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ MÃ GIẢM GIÁ KHUYẾN MÃI</h2>
</div>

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
@if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Vui lòng kiểm tra lại thông tin mã giảm giá:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="crumbo-section-card mb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="crumbo-display fs-5 mb-0">
                    {{ isset($editingCoupon) && $editingCoupon ? 'CẬP NHẬT MÃ: ' . $editingCoupon->code : 'TẠO MÃ GIẢM GIÁ MỚI' }}
                </h4>
                @if(isset($editingCoupon) && $editingCoupon)
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Hủy</a>
                @endif
            </div>
            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                @if(isset($editingCoupon) && $editingCoupon)
                    <input type="hidden" name="coupon_id" value="{{ $editingCoupon->id }}">
                @endif
                <div class="mb-2">
                    <label class="form-label fw-bold small">Mã Code (<code>code</code>)</label>
                    <input type="text" name="code" value="{{ old('code', $editingCoupon->code ?? '') }}" class="form-control text-uppercase @error('code') is-invalid @enderror" placeholder="CRUMBO50K" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Loại giảm (<code>discount_type</code>)</label>
                    <select name="discount_type" id="couponDiscountType" class="form-select" onchange="syncCouponDiscountBounds()">
                        <option value="percent" {{ old('discount_type', $editingCoupon->discount_type ?? 'percent') === 'percent' ? 'selected' : '' }}>Giảm theo % (percent)</option>
                        <option value="fixed" {{ old('discount_type', $editingCoupon->discount_type ?? '') === 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (fixed)</option>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Giá trị giảm *</label>
                        <input type="number" id="couponDiscountVal" name="discount_value" min="1" value="{{ old('discount_value', isset($editingCoupon) ? (int) $editingCoupon->discount_value : 20) }}" class="form-control @error('discount_value') is-invalid @enderror" required>
                        @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Giảm tối đa (VNĐ)</label>
                        <input type="number" id="couponMaxDiscount" name="max_discount_amount" min="0" step="1000" value="{{ old('max_discount_amount', isset($editingCoupon) && $editingCoupon->max_discount_amount !== null ? (int) $editingCoupon->max_discount_amount : '') }}" class="form-control @error('max_discount_amount') is-invalid @enderror" placeholder="VD: 35000">
                        @error('max_discount_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Đơn tối thiểu</label>
                        <input type="number" name="min_order_amount" min="0" step="1000" value="{{ old('min_order_amount', isset($editingCoupon) ? (int) $editingCoupon->min_order_amount : 150000) }}" class="form-control @error('min_order_amount') is-invalid @enderror">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Tổng lượt dùng</label>
                        <input type="number" name="usage_limit" min="1" value="{{ old('usage_limit', $editingCoupon->usage_limit ?? 100) }}" class="form-control @error('usage_limit') is-invalid @enderror">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Ngày bắt đầu</label>
                        <input type="date" name="start_date" value="{{ old('start_date', isset($editingCoupon) && $editingCoupon->start_date ? $editingCoupon->start_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="form-control @error('start_date') is-invalid @enderror">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Ngày hết hạn</label>
                        <input type="date" name="end_date" value="{{ old('end_date', isset($editingCoupon) && $editingCoupon->end_date ? $editingCoupon->end_date->format('Y-m-d') : now()->addYear()->format('Y-m-d')) }}" class="form-control @error('end_date') is-invalid @enderror">
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center">
                    <i class="bi bi-ticket-perforated-fill"></i> {{ isset($editingCoupon) && $editingCoupon ? 'Cập Nhật Mã Giảm Giá' : 'Lưu Mã Giảm Giá' }}
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-5 mb-3">DANH SÁCH COUPON ĐANG HOẠT ĐỘNG</h4>
            <div class="table-responsive">
                <table class="table table-compact align-middle small">
                    <thead>
                        <tr class="text-muted text-uppercase">
                            <th>STT</th>
                            <th>Mã</th>
                            <th>Mức giảm</th>
                            <th>Tối thiểu</th>
                            <th>Lượt / HSD</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $cp)
                            <tr>
                                <td class="fw-bold text-nowrap">#{{ $loop->iteration }}</td>
                                <td class="text-nowrap"><span class="badge bg-warning text-dark">{{ $cp->code }}</span></td>
                                <td class="text-nowrap">
                                    <div class="fw-bold">{{ $cp->discount_type === 'percent' ? (float) $cp->discount_value . '%' : number_format($cp->discount_value, 0, ',', '.') . 'đ' }}</div>
                                    @if($cp->discount_type === 'percent' && $cp->max_discount_amount)
                                        <small class="text-muted">Tối đa {{ number_format($cp->max_discount_amount, 0, ',', '.') }}đ</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ number_format($cp->min_order_amount, 0, ',', '.') }}đ</td>
                                <td class="text-nowrap">
                                    <div>{{ $cp->used_count }}/{{ $cp->usage_limit }}</div>
                                    @if($cp->end_date)
                                        <small class="text-muted">{{ $cp->end_date->format('d/m/Y') }}</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    @php
                                        $nowCp = now();
                                        $isExpiredCp = $cp->end_date && $nowCp->gt($cp->end_date);
                                        $isNotStartedCp = $cp->start_date && $nowCp->lt($cp->start_date);
                                        $isExhaustedCp = $cp->used_count >= $cp->usage_limit;
                                    @endphp
                                    @if($cp->status !== 'active')
                                        <span class="badge bg-secondary">Đang tắt</span>
                                    @elseif($isExhaustedCp)
                                        <span class="badge bg-danger">Hết lượt</span>
                                    @elseif($isExpiredCp)
                                        <span class="badge bg-dark">Hết hạn</span>
                                    @elseif($isNotStartedCp)
                                        <span class="badge bg-info text-dark">Chưa mở</span>
                                    @else
                                        <span class="badge bg-success">Hoạt động</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <form action="{{ route('admin.coupons.toggle', $cp->id) }}" method="POST" class="d-inline me-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $cp->status === 'active' ? 'btn-outline-warning text-dark' : 'btn-outline-success' }} rounded-pill" title="{{ $cp->status === 'active' ? 'Tạm tắt mã' : 'Bật lại mã' }}">
                                            <i class="bi {{ $cp->status === 'active' ? 'bi-pause-fill' : 'bi-play-fill' }}"></i> {{ $cp->status === 'active' ? 'Tắt' : 'Bật' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.coupons.index', ['edit' => $cp->id]) }}" class="btn btn-sm btn-outline-dark rounded-pill me-1" title="Sửa mã">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <form action="{{ route('admin.coupons.destroy', $cp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mã giảm giá này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Xóa mã" aria-label="Xóa mã"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
function syncCouponDiscountBounds() {
    const typeEl = document.getElementById('couponDiscountType');
    const valEl = document.getElementById('couponDiscountVal');
    const maxEl = document.getElementById('couponMaxDiscount');
    if (!typeEl || !valEl) return;
    if (typeEl.value === 'percent') {
        valEl.max = '100';
        if (maxEl) maxEl.disabled = false;
    } else {
        valEl.removeAttribute('max');
        if (maxEl) maxEl.disabled = true;
    }
}
document.addEventListener('DOMContentLoaded', syncCouponDiscountBounds);
</script>
@endsection
