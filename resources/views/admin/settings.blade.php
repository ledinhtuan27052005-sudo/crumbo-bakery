@extends('layouts.admin')

@section('title', 'Cấu Hình Tiệm Bánh & Phí Giao Hàng — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">BẢNG STORE_SETTINGS</span>
    <h2 class="crumbo-display fs-3 mb-0">CẤU HÌNH GIỜ MỞ CỬA &amp; PHÍ GIAO BÁNH</h2>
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
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Vui lòng kiểm tra lại cấu hình:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="crumbo-section-card">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')
        <div class="col-md-6">
            <label class="form-label fw-bold small">Tên tiệm bánh (<code>store_name</code>)</label>
            <input type="text" name="store_name" value="{{ old('store_name', $setting->store_name ?? 'CRUMBO Artisan Bakery & Patisserie') }}" class="form-control @error('store_name') is-invalid @enderror" required>
            @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Hotline hỗ trợ đặt bánh (<code>hotline</code>)</label>
            <input type="text" name="hotline" value="{{ old('hotline', $setting->hotline ?? '0901234567') }}" class="form-control @error('hotline') is-invalid @enderror" required>
            @error('hotline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label fw-bold small">Địa chỉ cửa hàng (<code>address</code>)</label>
            <input type="text" name="address" value="{{ old('address', $setting->address ?? 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội') }}" class="form-control @error('address') is-invalid @enderror" required>
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Giờ mở cửa nhận đơn (<code>open_time</code>)</label>
            <input type="time" name="open_time" value="{{ old('open_time', $setting->open_time ?? '07:30') }}" class="form-control @error('open_time') is-invalid @enderror" required>
            @error('open_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Giờ đóng cửa (<code>close_time</code>)</label>
            <input type="time" name="close_time" value="{{ old('close_time', $setting->close_time ?? '22:00') }}" class="form-control @error('close_time') is-invalid @enderror" required>
            @error('close_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Tạm ngưng nhận đơn (<code>is_temporarily_closed</code>)</label>
            <select name="is_temporarily_closed" class="form-select">
                <option value="0" {{ old('is_temporarily_closed', $setting->is_temporarily_closed ?? '0') == '0' ? 'selected' : '' }}>Đang mở cửa nhận đơn bình thường</option>
                <option value="1" {{ old('is_temporarily_closed', $setting->is_temporarily_closed ?? '0') == '1' ? 'selected' : '' }}>Tạm ngưng nhận đơn (Quá tải bếp bánh)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Phí giao bánh mặc định (<code>default_shipping_fee</code>)</label>
            <input type="number" name="default_shipping_fee" min="0" step="1000" value="{{ old('default_shipping_fee', $setting->default_shipping_fee ?? 15000) }}" class="form-control @error('default_shipping_fee') is-invalid @enderror" required>
            @error('default_shipping_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Mức đơn tối thiểu Miễn phí giao bánh (<code>free_shipping_min</code>)</label>
            <input type="number" name="free_shipping_min" min="0" step="1000" value="{{ old('free_shipping_min', $setting->free_shipping_min ?? 180000) }}" class="form-control @error('free_shipping_min') is-invalid @enderror" required>
            @error('free_shipping_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 mt-3">
            <button type="submit" class="btn-crumbo-caramel">
                <i class="bi bi-save2-fill"></i> LƯU CẤU HÌNH HỆ THỐNG
            </button>
        </div>
    </form>
</div>
@endsection
