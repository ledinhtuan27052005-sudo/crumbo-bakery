@extends('layouts.admin')

@section('title', 'Quản Lý Tài Khoản Khách Hàng — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 1 — BẢNG USERS</span>
    <h2 class="crumbo-display fs-3 mb-0">QUẢN LÝ TÀI KHOẢN KHÁCH HÀNG &amp; PHÂN QUYỀN</h2>
</div>

<div class="crumbo-section-card">
    <table class="table align-middle">
        <thead>
            <tr class="small text-muted text-uppercase">
                <th>ID</th>
                <th>Họ và tên</th>
                <th>Email / SĐT</th>
                <th>Vai trò (<code>role</code>)</th>
                <th>Trạng thái (<code>is_active</code>)</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td class="fw-bold">#{{ $u->id }}</td>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td class="small">{{ $u->email }}<br><span class="text-muted">{{ $u->phone }}</span></td>
                    <td><span class="badge {{ $u->role === 'admin' ? 'bg-danger' : 'bg-dark' }}">{{ strtoupper($u->role) }}</span></td>
                    <td>
                        @if($u->is_active)
                            <span class="badge bg-success-subtle text-success">Đang hoạt động (1)</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">Đã khóa (0)</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($u->role !== 'admin')
                            <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill">
                                    <i class="bi {{ $u->is_active ? 'bi-lock-fill' : 'bi-unlock-fill' }}"></i> {{ $u->is_active ? 'Khóa tài khoản' : 'Mở khóa' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
