@extends('layouts.admin')

@section('title', 'Kiểm Duyệt Đánh Giá Sao & Phản Hồi — CRUMBO Quản Trị')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="badge bg-warning text-dark fw-bold mb-1">QUẢN LÝ ĐÁNH GIÁ KHÁCH HÀNG</span>
        <h2 class="crumbo-display fs-3 mb-0">KIỂM DUYỆT ĐÁNH GIÁ &amp; PHẢN HỒI KHÁCH HÀNG ({{ $reviews->count() }})</h2>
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

<div class="crumbo-section-card mb-3 py-3">
    <form action="{{ route('admin.reviews.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <select name="rating" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Lọc theo số sao --</option>
                @for($star = 5; $star >= 1; $star--)
                    <option value="{{ $star }}" {{ (string) request('rating') === (string) $star ? 'selected' : '' }}>{{ $star }} Sao</option>
                @endfor
            </select>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái hiển thị --</option>
                <option value="visible" {{ request('status') === 'visible' ? 'selected' : '' }}>Đang hiển thị</option>
                <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Đang ẩn</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn-crumbo-dark flex-grow-1 justify-content-center">
                <i class="bi bi-funnel"></i> Lọc đánh giá
            </button>
            @if(request()->hasAny(['rating', 'status']))
                <a href="{{ route('admin.reviews.index') }}" class="btn-crumbo-outline" title="Xóa bộ lọc">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<div class="crumbo-section-card">
    @forelse($reviews as $rev)
        <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                <div>
                    <span class="badge bg-dark me-1">#{{ $loop->iteration }}</span>
                    <strong>{{ $rev->user->name ?? 'Khách hàng' }}</strong> đánh giá món
                    <a href="{{ url('/menu/' . ($rev->food->slug ?? '')) }}" class="fw-bold text-dark">{{ $rev->food->name ?? 'Món bánh CRUMBO' }}</a>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="text-warning">
                        @for($i=1; $i<=5; $i++)
                            <i class="bi {{ $i <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                    <span class="badge bg-dark">{{ $rev->rating }}/5</span>
                </div>
            </div>
            <p class="small mb-2">
                {{ $rev->comment }}
                @if($rev->status === 'hidden')
                    <span class="badge bg-danger ms-1">Đang ẩn</span>
                @else
                    <span class="badge bg-success ms-1">Đang hiển thị</span>
                @endif
            </p>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <form action="{{ route('admin.reviews.toggle', $rev->id) }}" method="POST" class="d-flex flex-wrap gap-2 flex-grow-1">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="admin_reply" class="form-control form-control-sm flex-grow-1" style="min-width:220px;" placeholder="Nhập phản hồi của Tiệm bánh CRUMBO...">
                    <button type="submit" name="action_type" value="reply" class="btn btn-sm btn-dark rounded-pill px-3 flex-shrink-0">Gửi phản hồi</button>
                    <button type="submit" name="action_type" value="toggle" class="btn btn-sm {{ $rev->status === 'visible' ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3 flex-shrink-0">
                        {{ $rev->status === 'visible' ? 'Ẩn đánh giá' : 'Hiện đánh giá' }}
                    </button>
                </form>
                <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" class="m-0" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn bình luận đánh giá này không?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 flex-shrink-0">
                        <i class="bi bi-trash3-fill me-1"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-center text-muted py-4 mb-0">Không có đánh giá nào phù hợp với bộ lọc.</p>
    @endforelse
</div>
@endsection
