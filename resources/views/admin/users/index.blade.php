@extends('layouts.admin')

@section('title', 'Quản Lý Tài Khoản & Nhân Sự — CRUMBO Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 1 — PHÂN QUYỀN 3 VAI TRÒ (ADMIN / STAFF / CUSTOMER)</span>
        <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ TÀI KHOẢN &amp; NHÂN SỰ ({{ $users->count() }})</h2>
    </div>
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
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form tạo nhanh tài khoản Nhân viên (Staff) --}}
<div class="crumbo-section-card mb-3">
    <h5 class="crumbo-display fs-6 mb-3">
        <i class="bi bi-person-plus-fill text-primary me-1"></i> THÊM TÀI KHOẢN NHÂN VIÊN BẾP / BÁN HÀNG (STAFF)
    </h5>
    <form action="{{ route('admin.users.store') }}" method="POST" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3">
            <label class="form-label small fw-bold mb-1">Họ và tên *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control form-control-sm" placeholder="VD: Trần Minh Bếp" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold mb-1">Email đăng nhập *</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-sm" placeholder="staff2@crumbo.vn" required>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold mb-1">Số điện thoại *</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control form-control-sm" placeholder="0909xxxxxx" required>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold mb-1">Mật khẩu *</label>
            <input type="password" name="password" class="form-control form-control-sm" placeholder="Tối thiểu 6 ký tự" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-crumbo-caramel w-100 justify-content-center py-2">
                <i class="bi bi-plus-circle-fill"></i> Tạo Staff
            </button>
        </div>
    </form>
</div>

<div class="crumbo-section-card mb-3 py-3">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-3">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="Tìm họ tên, email, SĐT...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tất cả vai trò</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Nhân viên bếp (Staff)</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Khách hàng (Customer)</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Tất cả trạng thái</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn-crumbo-dark flex-grow-1 justify-content-center">
                <i class="bi bi-search"></i> Tìm kiếm
            </button>
            @if(request()->hasAny(['keyword', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}" class="btn-crumbo-outline" title="Xóa bộ lọc">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<div class="crumbo-section-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="small text-muted text-uppercase">
                    <th>STT</th>
                    <th>Họ và tên</th>
                    <th>Email / SĐT</th>
                    <th class="text-center">Số đơn đặt</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="fw-bold">#{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $u->name }}</td>
                        <td class="small">{{ $u->email }}<br><span class="text-muted">{{ $u->phone }}</span></td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">{{ $u->orders_count ?? 0 }} đơn</span>
                        </td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-danger">ADMIN</span>
                            @elseif($u->role === 'staff')
                                <span class="badge bg-primary">STAFF</span>
                            @else
                                <span class="badge bg-dark">CUSTOMER</span>
                            @endif
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="badge bg-success-subtle text-success">Đang hoạt động</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Đã khóa</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if($u->role !== 'admin')
                                <form action="{{ route('admin.users.role', $u->id) }}" method="POST" class="d-inline me-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="role" value="{{ $u->role === 'staff' ? 'customer' : 'staff' }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill" title="{{ $u->role === 'staff' ? 'Chuyển về Khách hàng' : 'Nâng lên Nhân viên (Staff)' }}">
                                        <i class="bi bi-arrow-left-right"></i> {{ $u->role === 'staff' ? 'Về Customer' : 'Lên Staff' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill">
                                        <i class="bi {{ $u->is_active ? 'bi-lock-fill' : 'bi-unlock-fill' }}"></i> {{ $u->is_active ? 'Khóa' : 'Mở khóa' }}
                                    </button>
                                </form>
                            @else
                                <span class="small text-muted fst-italic">Quản trị viên</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Không tìm thấy tài khoản phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
