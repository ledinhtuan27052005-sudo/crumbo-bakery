@extends('layouts.admin')

@section('title', 'Quản Lý Mã Giảm Giá (Coupons) — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 4 — BẢNG COUPONS &amp; COUPON_USAGES</span>
    <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ MÃ GIẢM GIÁ KHUYẾN MÃI</h2>
</div>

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
                <div class="mb-2">
                    <label class="form-label fw-bold small">Mã Code (<code>code</code>)</label>
                    <input type="text" name="code" value="{{ old('code', $editingCoupon->code ?? '') }}" class="form-control text-uppercase" placeholder="CRUMBO50K" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Loại giảm (<code>discount_type</code>)</label>
                    <select name="discount_type" class="form-select">
                        <option value="percent" {{ old('discount_type', $editingCoupon->discount_type ?? 'percent') === 'percent' ? 'selected' : '' }}>Giảm theo % (percent)</option>
                        <option value="fixed" {{ old('discount_type', $editingCoupon->discount_type ?? '') === 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (fixed)</option>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Giá trị giảm</label>
                        <input type="number" name="discount_value" value="{{ old('discount_value', isset($editingCoupon) ? (int) $editingCoupon->discount_value : 20) }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Đơn tối thiểu</label>
                        <input type="number" name="min_order_amount" value="{{ old('min_order_amount', isset($editingCoupon) ? (int) $editingCoupon->min_order_amount : 150000) }}" class="form-control">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Tổng lượt dùng</label>
                        <input type="number" name="usage_limit" value="{{ old('usage_limit', $editingCoupon->usage_limit ?? 100) }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Giới hạn / 1 khách</label>
                        <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $editingCoupon->per_user_limit ?? 1) }}" class="form-control">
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
            <table class="table align-middle small">
                <thead>
                    <tr class="text-muted text-uppercase">
                        <th>Mã Code</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Đã dùng / Giới hạn</th>
                        <th>Giới hạn / Khách</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $cp)
                        <tr>
                            <td><span class="badge bg-warning text-dark fs-6">{{ $cp->code }}</span></td>
                            <td class="fw-bold">{{ $cp->discount_type === 'percent' ? $cp->discount_value . '%' : number_format($cp->discount_value, 0, ',', '.') . 'đ' }}</td>
                            <td>{{ number_format($cp->min_order_amount, 0, ',', '.') }} đ</td>
                            <td>{{ $cp->used_count }} / {{ $cp->usage_limit }}</td>
                            <td>{{ $cp->per_user_limit }} lần/user</td>
                            <td><span class="badge bg-success">Đang kích hoạt</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.coupons.index', ['edit' => $cp->id]) }}" class="btn btn-sm btn-outline-dark rounded-pill me-1" title="Sửa mã">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $cp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mã giảm giá này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
