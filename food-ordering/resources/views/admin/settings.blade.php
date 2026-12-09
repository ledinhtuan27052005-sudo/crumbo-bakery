@extends('layouts.admin')

@section('title', 'Cấu Hình Tiệm Bánh & Phí Giao Hàng — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">BẢNG STORE_SETTINGS</span>
    <h2 class="crumbo-display fs-3 mb-0">CẤU HÌNH GIỜ MỞ CỬA &amp; PHÍ GIAO BÁNH</h2>
</div>

<div class="crumbo-section-card">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')
        <div class="col-md-6">
            <label class="form-label fw-bold small">Tên tiệm bánh (<code>store_name</code>)</label>
            <input type="text" name="store_name" value="{{ $setting->store_name ?? 'CRUMBO Artisan Bakery & Patisserie' }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Hotline hỗ trợ đặt bánh (<code>hotline</code>)</label>
            <input type="text" name="hotline" value="{{ $setting->hotline ?? '0901234567' }}" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label fw-bold small">Địa chỉ cửa hàng (<code>address</code>)</label>
            <input type="text" name="address" value="{{ $setting->address ?? 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội' }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Giờ mở cửa nhận đơn (<code>open_time</code>)</label>
            <input type="time" name="open_time" value="{{ $setting->open_time ?? '07:30' }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Giờ đóng cửa (<code>close_time</code>)</label>
            <input type="time" name="close_time" value="{{ $setting->close_time ?? '22:00' }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold small">Tạm ngưng nhận đơn (<code>is_temporarily_closed</code>)</label>
            <select name="is_temporarily_closed" class="form-select">
                <option value="0" {{ ($setting->is_temporarily_closed ?? '0') == '0' ? 'selected' : '' }}>Đang mở cửa nhận đơn bình thường</option>
                <option value="1" {{ ($setting->is_temporarily_closed ?? '0') == '1' ? 'selected' : '' }}>Tạm ngưng nhận đơn (Quá tải bếp bánh)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Phí giao bánh mặc định (<code>default_shipping_fee</code>)</label>
            <input type="number" name="default_shipping_fee" value="{{ $setting->default_shipping_fee ?? 15000 }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Mức đơn tối thiểu Miễn phí giao bánh (<code>free_shipping_min</code>)</label>
            <input type="number" name="free_shipping_min" value="{{ $setting->free_shipping_min ?? 180000 }}" class="form-control">
        </div>
        <div class="col-12 mt-3">
            <button type="submit" class="btn-crumbo-caramel">
                <i class="bi bi-save2-fill"></i> LƯU CẤU HÌNH HỆ THỐNG
            </button>
        </div>
    </form>
</div>
@endsection
