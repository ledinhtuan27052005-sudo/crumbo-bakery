@extends('layouts.admin')

@section('title', 'Kiểm Duyệt Đánh Giá Sao & Phản Hồi — CRUMBO Admin')

@section('content')
<div class="mb-4">
    <span class="badge bg-warning text-dark fw-bold mb-1">MODULE 6 — BẢNG REVIEWS</span>
    <h2 class="crumbo-display fs-3 mb-0">KIỂM DUYỆT ĐÁNH GIÁ &amp; PHẢN HỒI KHÁCH HÀNG</h2>
</div>

<div class="crumbo-section-card">
    @foreach($reviews as $rev)
        <div class="p-3 rounded-4 mb-3 border" style="background:#fbf5ee;">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <div>
                    <strong>{{ $rev->user->name ?? 'Khách hàng' }}</strong> đánh giá món
                    <a href="{{ url('/menu/' . ($rev->food->slug ?? 'the-peninsula-berry-cream-cake')) }}" class="fw-bold text-dark">{{ $rev->food->name ?? 'The Peninsula Berry Cream Cake' }}</a>
                </div>
                <div class="text-warning">
                    @for($i=1; $i<=5; $i++)
                        <i class="bi {{ $i <= $rev->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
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
            <form action="{{ route('admin.reviews.toggle', $rev->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                @method('PATCH')
                <input type="text" name="admin_reply" class="form-control form-control-sm" placeholder="Nhập phản hồi của Tiệm bánh CRUMBO...">
                <button type="submit" name="action_type" value="reply" class="btn btn-sm btn-dark rounded-pill px-3 flex-shrink-0">Gửi phản hồi</button>
                <button type="submit" name="action_type" value="toggle" class="btn btn-sm {{ $rev->status === 'visible' ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3 flex-shrink-0">
                    {{ $rev->status === 'visible' ? 'Ẩn đánh giá' : 'Hiện đánh giá' }}
                </button>
            </form>
        </div>
    @endforeach
</div>
@endsection
