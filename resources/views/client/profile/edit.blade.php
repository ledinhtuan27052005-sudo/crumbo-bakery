@extends('layouts.client')

@section('title', 'Hồ Sơ Cá Nhân & Sổ Địa Chỉ — CRUMBO Patisserie')

@section('content')
<div class="mb-4">
    <h1 class="crumbo-display fs-2 mb-0">HỒ SƠ CÁ NHÂN &amp; SỔ ĐỊA CHỈ NHẬN BÁNH</h1>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Cột trái: Cập nhật hồ sơ & Đổi mật khẩu -->
    <div class="col-lg-5">
        <div class="crumbo-section-card mb-4">
            <h4 class="crumbo-display fs-5 mb-3">1. THÔNG TIN TÀI KHOẢN</h4>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold small">Họ và tên</label>
                    <input type="text" name="name" value="{{ old('name', $user->full_name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Email đăng nhập</label>
                    <input type="email" value="{{ $user->email ?? '' }}" class="form-control" readonly>
                </div>
                <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center">
                    <i class="bi bi-check2-circle"></i> Lưu thông tin cá nhân
                </button>
            </form>
        </div>

        <div class="crumbo-section-card mb-0" id="password-section">
            <h4 class="crumbo-display fs-5 mb-3">2. ĐỔI MẬT KHẨU BẢO MẬT</h4>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <input type="password" name="current_password" class="form-control" placeholder="Mật khẩu hiện tại" required>
                </div>
                <div class="mb-2">
                    <input type="password" name="new_password" class="form-control" placeholder="Mật khẩu mới (tối thiểu 6 ký tự)" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="new_password_confirmation" class="form-control" placeholder="Xác nhận mật khẩu mới" required>
                </div>
                <button type="submit" class="btn-crumbo-dark w-100 justify-content-center">
                    <i class="bi bi-key-fill"></i> Cập nhật mật khẩu
                </button>
            </form>
        </div>
    </div>

    <!-- Cột phải: Quản lý Sổ địa chỉ -->
    <div class="col-lg-7">
        <div class="crumbo-section-card mb-0" id="address-section">
            <h4 class="crumbo-display fs-5 mb-3">3. SỔ ĐỊA CHỈ NHẬN BÁNH</h4>

            @foreach($addresses as $addr)
                <div class="p-3 rounded-4 mb-3 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2" style="background:#fbf5ee;">
                    <div class="min-w-0">
                        <div class="fw-bold">
                            <span class="badge bg-dark me-1">#{{ $loop->iteration }}</span>
                            {{ $addr->receiver_name }} — {{ $addr->receiver_phone }}
                            @if($addr->is_default)
                                <span class="badge bg-warning text-dark ms-1">Mặc định</span>
                            @endif
                        </div>
                        <div class="small text-muted">{{ $addr->address_line }}</div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        @if(!$addr->is_default)
                            <form action="{{ route('profile.addresses.default', $addr->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill text-nowrap">Đặt mặc định</button>
                            </form>
                        @endif
                        <a href="{{ route('profile.edit', ['edit_address' => $addr->id]) }}#address-section" class="btn btn-sm btn-outline-dark rounded-pill text-nowrap">
                            <i class="bi bi-pencil"></i> Sửa
                        </a>
                        <form action="{{ route('profile.addresses.destroy', $addr->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle flex-shrink-0" title="Xóa địa chỉ" aria-label="Xóa địa chỉ"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @endforeach

            <hr class="my-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="crumbo-display fs-6 mb-0">
                    {{ isset($editingAddress) && $editingAddress ? 'CẬP NHẬT ĐỊA CHỈ GIAO BÁNH' : 'THÊM ĐỊA CHỈ GIAO BÁNH MỚI' }}
                </h5>
                @if(isset($editingAddress) && $editingAddress)
                    <a href="{{ route('profile.edit') }}#address-section" class="btn btn-sm btn-outline-secondary rounded-pill">Hủy sửa</a>
                @endif
            </div>
            <form action="{{ isset($editingAddress) && $editingAddress ? route('profile.addresses.update', $editingAddress->id) : route('profile.addresses.store') }}" method="POST" class="row g-2">
                @csrf
                @if(isset($editingAddress) && $editingAddress)
                    @method('PUT')
                @endif
                <div class="col-md-6">
                    <input type="text" name="receiver_name" value="{{ old('receiver_name', $editingAddress->recipient_name ?? '') }}" class="form-control @error('receiver_name') is-invalid @enderror" placeholder="Họ tên người nhận" required>
                    @error('receiver_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <input type="text" name="receiver_phone" value="{{ old('receiver_phone', $editingAddress->phone ?? '') }}" class="form-control @error('receiver_phone') is-invalid @enderror" placeholder="Số điện thoại (VD: 0912345678)" required>
                    @error('receiver_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <input type="text" name="address_line" value="{{ old('address_line', $editingAddress->address_line ?? '') }}" class="form-control @error('address_line') is-invalid @enderror" placeholder="Số nhà, ngõ, tên đường..." required>
                    @error('address_line')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @if(!isset($editingAddress) || !$editingAddress)
                    <div class="col-md-4">
                        <input type="text" name="ward" value="{{ old('ward') }}" class="form-control" placeholder="Phường / Xã">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="district" value="{{ old('district') }}" class="form-control" placeholder="Quận / Huyện">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="city" value="{{ old('city', 'Hà Nội') }}" class="form-control">
                    </div>
                @endif
                <div class="col-12 mt-2">
                    <button type="submit" class="btn-crumbo-caramel">
                        <i class="bi bi-{{ isset($editingAddress) && $editingAddress ? 'check2-circle' : 'plus-circle-fill' }}"></i>
                        {{ isset($editingAddress) && $editingAddress ? 'Lưu cập nhật địa chỉ' : 'Thêm vào Sổ địa chỉ' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
