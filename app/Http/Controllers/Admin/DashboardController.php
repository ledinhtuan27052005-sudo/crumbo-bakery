<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View|StreamedResponse|RedirectResponse
    {
        $fromDate = $request->filled('from_date') ? trim((string) $request->query('from_date')) : null;
        $toDate = $request->filled('to_date') ? trim((string) $request->query('to_date')) : null;

        $isValidYmd = function (?string $val): bool {
            if ($val === null) {
                return true;
            }
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
                return false;
            }
            try {
                return \Carbon\Carbon::createFromFormat('Y-m-d', $val)->format('Y-m-d') === $val;
            } catch (\Throwable $e) {
                return false;
            }
        };

        if (!$isValidYmd($fromDate) || !$isValidYmd($toDate)) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Định dạng ngày lọc không hợp lệ (đúng chuẩn YYYY-MM-DD).');
        }

        if ($fromDate && $toDate && $fromDate > $toDate) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Khoảng ngày lọc không hợp lệ: "Từ ngày" phải nhỏ hơn hoặc bằng "Đến ngày".');
        }

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($fromDate, $toDate);
        }

        $ordersQuery = Order::orderByDesc('id');
        if ($fromDate) {
            $ordersQuery->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $ordersQuery->whereDate('created_at', '<=', $toDate);
        }

        $orders = $ordersQuery->get();
        $foods = Food::with('category')->get();
        $totalRevenue = (float) $orders->where('order_status', 'completed')->sum('total_amount');

        // Top 5 bánh bán chạy thực tế từ CSDL (order_items + orders, không tính đơn đã hủy — đồng bộ 100% với Trang chủ)
        $topSoldQuery = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', '!=', 'cancelled')
            ->select(
                'order_items.food_id',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('MAX(orders.created_at) as last_ordered_at')
            )
            ->groupBy('order_items.food_id')
            ->orderByDesc('total_sold')
            ->orderByDesc('last_ordered_at')
            ->limit(5);
        if ($fromDate) {
            $topSoldQuery->whereDate('orders.created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $topSoldQuery->whereDate('orders.created_at', '<=', $toDate);
        }
        $topSoldRows = $topSoldQuery->get();
        $foodsById = $foods->keyBy('id');
        $topSellingFoods = $topSoldRows->map(function ($row) use ($foodsById) {
            $food = $foodsById->get($row->food_id);
            if (!$food) {
                return null;
            }
            $clone = clone $food;
            $clone->total_sold = (int) $row->total_sold;
            return $clone;
        })->filter()->values();

        // Thống kê đơn cần xử lý thực tế từ CSDL
        $pendingRefundOrders = Order::where('payment_status', 'refund_pending')->get();
        $pendingOrdersCount = $orders->where('order_status', 'pending')->count();
        $completedOrdersCount = $orders->where('order_status', 'completed')->count();

        // Biểu đồ doanh thu 7 ngày gần nhất (hoặc kết thúc tại to_date nếu có lọc)
        $chartEnd = $toDate ? \Carbon\Carbon::parse($toDate) : now();
        $chartDays = [];
        $maxDaily = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = $chartEnd->copy()->subDays($i);
            $dayQuery = Order::whereDate('created_at', $date->toDateString())
                ->where('order_status', 'completed');
            if ($fromDate) {
                $dayQuery->whereDate('created_at', '>=', $fromDate);
            }
            if ($toDate) {
                $dayQuery->whereDate('created_at', '<=', $toDate);
            }
            $dayRevenue = (float) $dayQuery->sum('total_amount');

            if ($dayRevenue > $maxDaily) {
                $maxDaily = $dayRevenue;
            }

            $chartDays[] = [
                'label'       => $date->format('d/m'),
                'raw_revenue' => $dayRevenue,
                'val'         => $dayRevenue > 0 ? (number_format($dayRevenue / 1000, 0, ',', '.') . 'k') : '0đ',
            ];
        }

        foreach ($chartDays as &$cd) {
            $cd['h'] = $maxDaily > 0 ? max(15, min(100, round(($cd['raw_revenue'] / $maxDaily) * 100))) . '%' : '20%';
        }
        unset($cd);

        return view('admin.dashboard', compact(
            'orders',
            'foods',
            'topSellingFoods',
            'totalRevenue',
            'pendingRefundOrders',
            'pendingOrdersCount',
            'completedOrdersCount',
            'chartDays',
            'fromDate',
            'toDate'
        ));
    }

    public function exportCsv(?string $fromDate = null, ?string $toDate = null): StreamedResponse
    {
        $ordersQuery = Order::orderByDesc('id');
        if ($fromDate) {
            $ordersQuery->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $ordersQuery->whereDate('created_at', '<=', $toDate);
        }
        $orders = $ordersQuery->get();
        $filename = 'bao_cao_doanh_thu_crumbo_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Mã đơn hàng',
                'Người nhận',
                'Số điện thoại',
                'Địa chỉ giao',
                'Phương thức TT',
                'Trạng thái TT',
                'Trạng thái đơn',
                'Tổng thanh toán (VNĐ)',
                'Ngày đặt',
            ]);

            $sanitizeCsv = function (?string $val): string {
                $str = (string) ($val ?? '');
                if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
                    return "'" . $str;
                }
                return $str;
            };

            foreach ($orders as $o) {
                fputcsv($handle, [
                    $sanitizeCsv($o->order_code),
                    $sanitizeCsv($o->recipient_name),
                    $sanitizeCsv($o->phone),
                    $sanitizeCsv($o->delivery_address),
                    strtoupper($o->payment_method),
                    $o->payment_status,
                    $o->order_status,
                    (float) $o->total_amount,
                    $o->created_at ? $o->created_at->format('d/m/Y H:i') : '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
