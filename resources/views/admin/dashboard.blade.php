@extends('layouts.admin')

@section('title', 'Tổng Quan & Thống Kê Doanh Thu — CRUMBO Quản Trị')

@section('content')
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<!-- THANH LỌC THỐNG KÊ THEO KHOẢNG NGÀY -->
<div class="crumbo-section-card mb-3 py-3">
    <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label class="form-label small fw-bold mb-1">Từ ngày</label>
            <input type="date" name="from_date" value="{{ $fromDate ?? '' }}" class="form-control form-control-sm">
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label class="form-label small fw-bold mb-1">Đến ngày</label>
            <input type="date" name="to_date" value="{{ $toDate ?? '' }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 col-lg-6 d-flex flex-wrap gap-2">
            <button type="submit" class="btn-crumbo-dark">
                <i class="bi bi-funnel-fill"></i> Lọc thống kê
            </button>
            @if(!empty($fromDate) || !empty($toDate))
                <a href="{{ route('admin.dashboard') }}" class="btn-crumbo-outline">
                    <i class="bi bi-arrow-counterclockwise"></i> Xem tất cả
                </a>
            @endif
            <a href="{{ route('admin.dashboard', array_filter(['export' => 'csv', 'from_date' => $fromDate ?? null, 'to_date' => $toDate ?? null])) }}" class="btn btn-sm rounded-3 fw-bold px-3 py-2 ms-sm-auto" style="background:#ffe347;color:#26140c;">
                <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Xuất báo cáo CSV
            </a>
        </div>
    </form>
</div>

<!-- TẦNG 1: KHỐI LỚN 7 CỘT (DOANH THU & BIỂU ĐỒ ĐỘNG) + KHỐI 5 CỘT CHIA 4 Ô NHỎ KHÁC KÍCH CỠ/MÀU SẮC -->
<div class="row g-4 mb-4">
    <!-- Khối Đại (7 cột): Doanh thu thực thu + Biểu đồ 7 ngày tự chuyển động -->
    <div class="col-lg-7">
        <div class="bento-dash-card bento-theme-espresso shadow">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="badge rounded-pill mb-2 text-wrap text-start lh-sm" style="background:rgba(255,227,71,0.2);color:#ffe347;font-weight:800;">
                        <i class="bi bi-stars me-1"></i> BÁO CÁO TÀI CHÍNH THỰC THU (ĐƠN HOÀN THÀNH)
                    </span>
                    <div class="crumbo-display bento-revenue-value" style="font-size:2.4rem;line-height:1.05;color:#ffffff !important;">
                        {{ number_format($totalRevenue ?? 0, 0, ',', '.') }} đ
                    </div>
                    <div class="small text-warning mt-1 fw-semibold">
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        {{ $completedOrdersCount ?? 0 }} đơn hoàn thành • Đã trừ chiết khấu mã giảm giá
                        @if(!empty($fromDate) || !empty($toDate))
                            ({{ $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d/m/Y') : '...' }} – {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('d/m/Y') : '...' }})
                        @endif
                    </div>
                </div>
            </div>

            <!-- Biểu đồ cột 7 ngày tự động nhấp nhô (Animated Revenue Bars) -->
            <div class="p-3 rounded-4 mt-3" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                <div class="d-flex justify-content-between align-items-center mb-2 small text-white-50 fw-bold">
                    <span>BIỂU ĐỒ DOANH THU 7 NGÀY GẦN NHẤT</span>
                    <span class="text-warning">Số liệu thực tế từ CSDL</span>
                </div>
                <div class="d-flex align-items-end justify-content-between gap-2 pt-2">
                    @foreach($chartDays as $idx => $d)
                        <div class="bento-bar-col">
                            <span class="text-white-50 mb-1" style="font-size:0.68rem;">{{ $d['val'] }}</span>
                            <div class="bento-bar-fill" style="height: {{ $d['h'] }}; animation-delay: {{ $idx * 0.2 }}s;"></div>
                            <span class="text-white fw-bold mt-2" style="font-size:0.72rem;">{{ $d['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Cụm 5 cột bên phải: Chia thành các khối nhỏ & vừa bất đối xứng -->
    <div class="col-lg-5">
        <div class="row g-3 h-100">
            <!-- Ô Vừa Ngang (12 cột con): Cảnh báo Đơn chờ hoàn tiền & Điều phối Kanban -->
            <div class="col-12">
                <div class="bento-dash-card bento-theme-yellow d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="pe-3">
                        <span class="badge rounded-pill bg-dark text-white mb-1">CẦN XỬ LÝ NGAY</span>
                        <h4 class="crumbo-display fs-5 mb-1">
                            {{ $pendingOrdersCount + $pendingRefundOrders->count() }} ĐƠN CẦN BẾP &amp; THU NGÂN DUYỆT
                        </h4>
                        @if($pendingRefundOrders->isNotEmpty())
                            <p class="small mb-2 opacity-75">
                                Có <strong>{{ $pendingRefundOrders->count() }} đơn thanh toán</strong> ({{ $pendingRefundOrders->pluck('order_code')->join(', ') }}) khách yêu cầu hủy đang <code>Chờ hoàn tiền</code>.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ url('/admin/orders/' . $pendingRefundOrders->first()->id) }}" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">
                                    <i class="bi bi-arrow-repeat me-1"></i> Xác nhận hoàn đơn {{ $pendingRefundOrders->first()->order_code }}
                                </a>
                                <a href="{{ url('/admin/orders/kanban') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">
                                    Mở bảng điều phối 4 cột
                                </a>
                            </div>
                        @else
                            <p class="small mb-2 opacity-75">Toàn bộ giao dịch thanh toán đã được đối soát hoàn tất. Không có đơn chờ hoàn tiền.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ url('/admin/orders/kanban') }}" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">
                                    Mở bảng điều phối 4 cột
                                </a>
                            </div>
                        @endif
                    </div>
                    <img src="{{ asset('images/cakes/IMG_REMOVE/75b08dd4424e393d5edaf620fca44425-removebg-preview.png') }}" style="width:92px;height:92px;object-fit:contain;filter:drop-shadow(0 12px 16px rgba(38,20,12,0.22));animation:cardCakeWave 4s ease-in-out infinite;" alt="Cake 3D">
                </div>
            </div>

            <!-- 2 Ô Nhỏ (6 cột + 6 cột) bên dưới -->
            <div class="col-sm-6">
                <div class="bento-dash-card bento-theme-mint">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase">Món Đang Mở Bán</span>
                        <i class="bi bi-check2-circle fs-5"></i>
                    </div>
                    <div class="crumbo-display fs-3">
                        {{ $foods->where('food_status', 'available')->count() }}<span class="fs-6 opacity-75">/{{ $foods->count() }}</span>
                    </div>
                    <div class="small mt-1 fw-semibold">
                        {{ $foods->where('food_status', 'out_of_stock')->count() }} Tạm hết • {{ $foods->where('food_status', 'discontinued')->count() }} Ngừng bán
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="bento-dash-card bento-theme-lavender">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase">Tổng Đơn Đặt Bánh</span>
                        <i class="bi bi-bag-heart-fill fs-5"></i>
                    </div>
                    <div class="crumbo-display fs-3">{{ $orders->count() }} đơn</div>
                    <div class="small mt-1 fw-semibold">
                        Đầy đủ 7 trạng thái đơn
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TẦNG 2: KHỐI 5 CỘT (TOP 5 BÁNH BÁN CHẠY 3D) + KHỐI 7 CỘT (ĐƠN HÀNG MỚI NHẤT) -->
<div class="row g-4">
    <!-- Khối 5 cột: Top 5 món bánh bán chạy nhất (Sử dụng ảnh thật 3D từ CAKE) -->
    <div class="col-xxl-5">
        <div class="bento-dash-card bento-theme-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge rounded-pill px-2 py-1 mb-1" style="background:#fbf5ee;color:#c9733b;font-weight:800;">BÁN CHẠY NHẤT</span>
                    <h4 class="crumbo-display fs-5 mb-0">TOP 5 BÁNH BÁN CHẠY</h4>
                </div>
                <a href="{{ url('/admin/foods') }}" class="btn-crumbo-outline py-1 px-3">Kho bánh</a>
            </div>

            @forelse($topSellingFoods as $idx => $f)
                <div class="d-flex align-items-center justify-content-between p-2 rounded-4 mb-2" style="background:#fbf5ee;border:1px solid #f0e3d4;">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;background:{{ $idx === 0 ? '#ffe347' : '#26140c' }};color:{{ $idx === 0 ? '#26140c' : '#fff' }};font-weight:800;">
                            {{ $idx + 1 }}
                        </span>
                        <div class="thumb-3d-badge" style="width:52px;height:52px;border-radius:16px;">
                            <img src="{{ asset($f->image) }}" alt="{{ $f->name }}">
                        </div>
                        <div>
                            <div class="fw-bold small">{{ \Illuminate\Support\Str::limit($f->name, 26) }}</div>
                            <div class="text-muted" style="font-size:0.72rem;">{{ $f->category->name ?? 'Bánh ngọt thủ công' }}</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold small" style="color:#c9733b;">{{ number_format($f->effectivePrice(), 0, ',', '.') }} đ</div>
                        <span class="badge bg-success-subtle text-success">{{ (int) ($f->total_sold ?? 0) }} đã bán</span>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4 small">
                    <i class="bi bi-bag-dash fs-3 d-block mb-2 opacity-50"></i>
                    Chưa có dữ liệu bánh đã bán.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Khối 7 cột: Danh sách đơn hàng mới nhất -->
    <div class="col-xxl-7">
        <div class="bento-dash-card bento-theme-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="badge rounded-pill px-2 py-1 mb-1" style="background:#ffe347;color:#26140c;font-weight:800;">ĐƠN HÀNG TRỰC TIẾP</span>
                    <h4 class="crumbo-display fs-5 mb-0">ĐƠN ĐẶT BÁNH MỚI NHẤT (7 BƯỚC)</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/admin/orders/kanban') }}" class="btn-crumbo-outline py-1 px-3">
                        <i class="bi bi-kanban"></i> Bảng điều phối
                    </a>
                    <a href="{{ url('/admin/orders') }}" class="btn-crumbo-outline py-1 px-3" style="background:#26140c;color:#fff;">
                        Tất cả đơn
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-compact align-middle mb-0" style="font-size:0.75rem;">
                    <thead>
                        <tr class="small text-muted text-uppercase" style="font-size:0.68rem;">
                            <th class="px-1">STT</th>
                            <th class="px-1">Mã đơn</th>
                            <th class="px-1">Khách hàng</th>
                            <th class="px-1">TT</th>
                            <th class="px-1">Trạng thái</th>
                            <th class="px-1 text-end">Tổng tiền</th>
                            <th class="px-1 text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $dashOrderStatusLabels = config('food_ordering.order_statuses', []); @endphp
                        @forelse($orders as $o)
                            <tr>
                                <td class="px-1 fw-bold text-nowrap" style="font-size:0.74rem;">#{{ $loop->iteration }}</td>
                                <td class="px-1 fw-bold text-nowrap" style="font-size:0.74rem;">{{ $o->order_code }}</td>
                                <td class="px-1">
                                    <div class="fw-semibold text-nowrap" style="font-size:0.75rem;">{{ $o->receiver_name }}</div>
                                    <div class="text-muted text-nowrap" style="font-size:0.68rem;">{{ $o->receiver_phone }}</div>
                                </td>
                                <td class="px-1 text-nowrap">
                                    <span class="badge rounded-pill bg-light text-dark border" style="font-size:0.66rem;">{{ strtoupper($o->payment_method) }}</span>
                                </td>
                                <td class="px-1 text-nowrap">
                                    <span class="badge rounded-pill {{ $o->order_status === 'completed' ? 'bg-success text-white' : ($o->order_status === 'cancelled' ? 'bg-danger text-white' : 'bg-warning text-dark') }} fw-bold" style="font-size:0.66rem;">{{ $dashOrderStatusLabels[$o->order_status] ?? $o->order_status }}</span>
                                </td>
                                <td class="px-1 text-end fw-bold text-nowrap" style="color:#c9733b;font-size:0.75rem;">
                                    {{ number_format($o->total_amount, 0, ',', '.') }} đ
                                </td>
                                <td class="px-1 text-end text-nowrap">
                                    <a href="{{ url('/admin/orders/' . $o->id) }}" class="btn btn-sm btn-dark rounded-pill px-2 text-nowrap" style="font-size:0.7rem;">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4 small">Chưa có đơn đặt bánh nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
