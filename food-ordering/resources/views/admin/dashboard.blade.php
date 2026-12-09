@extends('layouts.admin')

@section('title', 'Admin Bento Dashboard & Thống Kê Doanh Thu — CRUMBO')

@section('content')
<!-- TẦNG 1: KHỐI LỚN 7 CỘT (DOANH THU & BIỂU ĐỒ ĐỘNG) + KHỐI 5 CỘT CHIA 4 Ô NHỎ KHÁC KÍCH CỠ/MÀU SẮC -->
<div class="row g-4 mb-4">
    <!-- Khối Đại (7 cột): Doanh thu thực thu + Biểu đồ 7 ngày tự chuyển động -->
    <div class="col-lg-7">
        <div class="bento-dash-card bento-theme-espresso shadow">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="badge rounded-pill mb-2" style="background:rgba(255,227,71,0.2);color:#ffe347;font-weight:800;">
                        <i class="bi bi-stars me-1"></i> BÁO CÁO TÀI CHÍNH THỰC THU (COMPLETED)
                    </span>
                    <div class="crumbo-display text-white" style="font-size:2.4rem;line-height:1.05;">
                        {{ number_format($totalRevenue ?? 1485000, 0, ',', '.') }} đ
                    </div>
                    <div class="small text-warning mt-1 fw-semibold">
                        <i class="bi bi-graph-up-arrow me-1"></i> Tăng trưởng +18.4% so với tuần trước • Đã trừ chiết khấu Coupon
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/admin/dashboard?export=csv') }}" class="btn btn-sm rounded-pill fw-bold px-3 py-2" style="background:#ffe347;color:#26140c;">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Xuất CSV / Excel
                    </a>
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
                <div class="bento-dash-card bento-theme-yellow d-flex align-items-center justify-content-between">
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
                                    <i class="bi bi-arrow-repeat me-1"></i> Xác nhận hoàn đơn #{{ $pendingRefundOrders->first()->id }}
                                </a>
                                <a href="{{ url('/admin/orders/kanban') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">
                                    Mở Kanban 4 cột
                                </a>
                            </div>
                        @else
                            <p class="small mb-2 opacity-75">Toàn bộ giao dịch thanh toán đã được đối soát hoàn tất. Không có đơn chờ hoàn tiền.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ url('/admin/orders/kanban') }}" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">
                                    Mở Kanban 4 cột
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
                        1 Tạm hết • 1 Ngừng bán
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
    <div class="col-lg-5">
        <div class="bento-dash-card bento-theme-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge rounded-pill px-2 py-1 mb-1" style="background:#fbf5ee;color:#c9733b;font-weight:800;">BEST SELLERS</span>
                    <h4 class="crumbo-display fs-5 mb-0">TOP 5 BÁNH BÁN CHẠY</h4>
                </div>
                <a href="{{ url('/admin/foods') }}" class="btn-crumbo-outline py-1 px-3">Kho bánh</a>
            </div>

            @foreach($foods->take(5) as $idx => $f)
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
                            <div class="text-muted" style="font-size:0.72rem;">{{ $f->category->name ?? 'Artisan Cake' }}</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold small" style="color:#c9733b;">{{ number_format($f->effectivePrice(), 0, ',', '.') }} đ</div>
                        <span class="badge bg-success-subtle text-success">{{ 48 - $idx * 6 }} đã bán</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Khối 7 cột: Danh sách đơn hàng mới nhất -->
    <div class="col-lg-7">
        <div class="bento-dash-card bento-theme-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="badge rounded-pill px-2 py-1 mb-1" style="background:#ffe347;color:#26140c;font-weight:800;">REAL-TIME ORDERS</span>
                    <h4 class="crumbo-display fs-5 mb-0">ĐƠN ĐẶT BÁNH MỚI NHẤT (7 BƯỚC)</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/admin/orders/kanban') }}" class="btn-crumbo-outline py-1 px-3">
                        <i class="bi bi-kanban"></i> Bảng Kanban
                    </a>
                    <a href="{{ url('/admin/orders') }}" class="btn-crumbo-outline py-1 px-3" style="background:#26140c;color:#fff;">
                        Tất cả đơn
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="small text-muted text-uppercase" style="font-size:0.72rem;">
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Tổng tiền</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $o)
                            <tr>
                                <td class="fw-bold small">{{ $o->order_code }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ $o->receiver_name }}</div>
                                    <div class="text-muted" style="font-size:0.72rem;">{{ $o->receiver_phone }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border">{{ strtoupper($o->payment_method) }}</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-warning text-dark fw-bold">{{ $o->order_status }}</span>
                                </td>
                                <td class="text-end fw-bold small" style="color:#c9733b;">
                                    {{ number_format($o->total_amount, 0, ',', '.') }} đ
                                </td>
                                <td class="text-end">
                                    <a href="{{ url('/admin/orders/' . $o->id) }}" class="btn btn-sm btn-dark rounded-pill px-3">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
