@extends('layouts.admin')

@section('title', 'Quản Lý Danh Mục Bánh Ngọt — CRUMBO Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">QUẢN LÝ HÀNG HÓA &amp; DANH MỤC</span>
        <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ DANH MỤC SẢN PHẨM ({{ $categories->count() }})</h2>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.foods.index') }}" class="btn-crumbo-outline bg-white">
            <i class="bi bi-box-seam-fill"></i> Trang Danh sách Sản phẩm
        </a>
        <a href="{{ route('admin.foods.create') }}" class="btn-crumbo-caramel">
            <i class="bi bi-plus-circle-fill"></i> Thêm hàng hóa vào Menu
        </a>
    </div>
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

<div class="row g-4">
    <!-- Form thêm / cập nhật danh mục -->
    <div class="col-lg-4">
        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-5 mb-3">
                {{ $editingCategory ? 'CẬP NHẬT DANH MỤC' : 'THÊM DANH MỤC MỚI' }}
            </h4>

            <form action="{{ $editingCategory ? route('admin.categories.update', $editingCategory->id) : route('admin.categories.store') }}" method="POST">
                @csrf
                @if($editingCategory)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold small">Tên danh mục bánh *</label>
                    <input type="text" name="name" class="form-control" placeholder="VD: Bánh Croissant & Viennoiserie" value="{{ old('name', $editingCategory->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Đường dẫn tĩnh (<code>slug</code>)</label>
                    <input type="text" name="slug" class="form-control" placeholder="banh-croissant-viennoiserie" value="{{ old('slug', $editingCategory->slug ?? '') }}">
                    <small class="text-muted">Để trống hệ thống sẽ tự động tạo từ tên danh mục.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Mô tả danh mục</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Nhập mô tả dòng bánh...">{{ old('description', $editingCategory->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Thứ tự hiển thị (<code>sort_order</code>) *</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $editingCategory->sort_order ?? ($categories->count() + 1)) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Trạng thái hiển thị *</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $editingCategory->status ?? 'active') === 'active' ? 'selected' : '' }}>Đang hiển thị (Active)</option>
                        <option value="hidden" {{ old('status', $editingCategory->status ?? 'active') === 'hidden' ? 'selected' : '' }}>Tạm ẩn (Hidden)</option>
                    </select>
                </div>

                <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center">
                    <i class="bi bi-{{ $editingCategory ? 'check2-circle' : 'plus-circle-fill' }}"></i>
                    {{ $editingCategory ? 'Cập nhật danh mục' : 'Lưu danh mục' }}
                </button>

                @if($editingCategory)
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary w-100 rounded-pill mt-2">
                        Hủy chỉnh sửa
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Bảng danh sách Danh mục -->
    <div class="col-lg-8">
        <div class="crumbo-section-card mb-0">
            <h4 class="crumbo-display fs-5 mb-3">DANH SÁCH DANH MỤC HIỆN CÓ ({{ $categories->count() }})</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="small text-muted text-uppercase">
                            <th>STT</th>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th class="text-center">Số món bánh</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td class="fw-bold">#{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold">{{ $cat->name }}</div>
                                    <div class="small text-muted">{{ $cat->description }}</div>
                                </td>
                                <td><code>{{ $cat->slug }}</code></td>
                                <td class="text-center">
                                    <span class="badge bg-dark rounded-pill">{{ $cat->foods_count }} món</span>
                                </td>
                                <td>
                                    @if($cat->status === 'active')
                                        <span class="badge bg-success-subtle text-success">Hiển thị</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tạm ẩn</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.categories.index', ['edit' => $cat->id]) }}" class="btn btn-sm btn-outline-dark rounded-pill me-1" title="Sửa danh mục">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục {{ addslashes($cat->name) }} không?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Chặn xóa nếu còn bánh">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Chưa có danh mục nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
