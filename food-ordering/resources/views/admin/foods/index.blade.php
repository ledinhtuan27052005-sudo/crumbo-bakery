@extends('layouts.admin')

@section('title', 'Quản Lý Sản Phẩm & Thực Đơn — CRUMBO Quản Trị')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">QUẢN LÝ HÀNG HÓA &amp; SẢN PHẨM</span>
        <h2 class="crumbo-display fs-3 mb-0">DANH SÁCH SẢN PHẨM TRÊN THỰC ĐƠN ({{ $foods->count() }})</h2>
    </div>
    @if(auth()->check() && auth()->user()->isAdmin())
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn-crumbo-outline bg-white">
                <i class="bi bi-tags-fill"></i> Trang Danh mục sản phẩm
            </a>
            <a href="{{ route('admin.foods.create') }}" class="btn-crumbo-caramel">
                <i class="bi bi-plus-circle-fill"></i> Thêm món vào Thực đơn
            </a>
        </div>
    @endif
</div>

{{-- Bộ lọc nhanh sản phẩm trong Admin --}}
<div class="crumbo-section-card py-3 px-4 mb-4">
    <form action="{{ route('admin.foods.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Tìm tên sản phẩm, mô tả...">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Tất cả danh mục ({{ $categories->count() }}) --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->foods_count }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="food_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="available" {{ request('food_status') === 'available' ? 'selected' : '' }}>🟢 Đang bán</option>
                <option value="out_of_stock" {{ request('food_status') === 'out_of_stock' ? 'selected' : '' }}>🟡 Tạm hết hàng</option>
                <option value="discontinued" {{ request('food_status') === 'discontinued' ? 'selected' : '' }}>🔴 Ngừng bán</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn-crumbo-dark py-2 px-3 w-100 justify-content-center" style="font-size:0.78rem;">
                <i class="bi bi-search"></i> Lọc
            </button>
            @if(request()->hasAny(['keyword', 'category_id', 'food_status']))
                <a href="{{ route('admin.foods.index') }}" class="btn-crumbo-outline py-2 px-2" title="Xóa lọc">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Thông báo phản hồi --}}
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
        <div class="fw-bold mb-2"><i class="bi bi-exclamation-circle-fill me-2"></i>Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Bảng danh sách món bánh --}}
<div class="crumbo-section-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="crumbo-display fs-5 mb-0">DANH SÁCH MÓN BÁNH HIỆN CÓ</h4>
        <span class="badge bg-light text-dark border">Tổng cộng: {{ $foods->count() }} món</span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="small text-muted text-uppercase">
                    <th style="width:52px;">STT</th>
                    <th style="width:54px;">Ảnh</th>
                    <th>Tên bánh &amp; Danh mục</th>
                    <th class="text-nowrap">Giá bán</th>
                    <th style="width:165px;">Trạng thái</th>
                    <th class="text-end text-nowrap" style="width:155px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foods as $f)
                    <tr>
                        <td class="fw-bold text-nowrap">#{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset($f->image) }}" class="rounded-2 object-fit-cover bg-white border" style="width:40px;height:40px;" alt="{{ $f->name }}">
                        </td>
                        <td>
                            <div class="fw-bold">{{ $f->name }}</div>
                            <span class="badge bg-light text-dark border">{{ $f->category->name ?? 'Bánh ngọt thủ công' }}</span>
                        </td>
                        <td class="text-nowrap">
                            <div class="fw-bold" style="color:#c9733b;">{{ number_format($f->effectivePrice(), 0, ',', '.') }} đ</div>
                            @if($f->sale_price)
                                <small class="text-muted text-decoration-line-through">{{ number_format($f->price, 0, ',', '.') }} đ</small>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.foods.status', $f->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('PATCH')
                                <select name="food_status"
                                        class="form-select form-select-sm fw-bold rounded-pill {{ $f->food_status === 'available' ? 'border-success text-success' : ($f->food_status === 'out_of_stock' ? 'border-warning text-dark' : 'border-danger text-danger') }}"
                                        style="width: 155px; font-size: 0.76rem;"
                                        onchange="this.form.submit()"
                                        title="Nhấn chọn để đổi nhanh trạng thái">
                                    <option value="available" {{ $f->food_status === 'available' ? 'selected' : '' }}>🟢 Đang bán</option>
                                    <option value="out_of_stock" {{ $f->food_status === 'out_of_stock' ? 'selected' : '' }}>🟡 Tạm hết hàng</option>
                                    <option value="discontinued" {{ $f->food_status === 'discontinued' ? 'selected' : '' }}>🔴 Ngừng bán</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/menu/' . $f->slug) }}" class="btn btn-sm btn-outline-secondary rounded-pill me-1" target="_blank" title="Xem trên Thực đơn">
                                <i class="bi bi-eye"></i> Xem
                            </a>
                            @if(auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ route('admin.foods.edit', $f->id) }}" class="btn btn-sm btn-outline-dark rounded-pill me-1" title="Chỉnh sửa sản phẩm">
                                    <i class="bi bi-pencil"></i> Sửa
                                </a>
                                <form action="{{ route('admin.foods.destroy', $f->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa/ngừng bán món bánh {{ addslashes($f->name) }} không?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Xóa món" aria-label="Xóa món">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Chưa có món bánh nào trong hệ thống.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
