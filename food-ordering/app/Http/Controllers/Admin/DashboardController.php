<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View|StreamedResponse
    {
        if ($request->query('export') === 'csv') {
            return $this->exportCsv();
        }

        $orders = Order::orderByDesc('id')->get();
        $foods = Food::with('category')->get();
        $totalRevenue = (float) Order::where('order_status', 'completed')->sum('total_amount');

        // Thống kê đơn cần xử lý thực tế từ CSDL
        $pendingRefundOrders = Order::where('payment_status', 'refund_pending')->get();
        $pendingOrdersCount = Order::where('order_status', 'pending')->count();
        $completedOrdersCount = Order::where('order_status', 'completed')->count();

        // Biểu đồ doanh thu 7 ngày gần nhất (tính thực tế)
        $chartDays = [];
        $maxDaily = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayRevenue = (float) Order::whereDate('created_at', $date->toDateString())
                ->where('order_status', 'completed')
                ->sum('total_amount');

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
            'totalRevenue',
            'pendingRefundOrders',
            'pendingOrdersCount',
            'completedOrdersCount',
            'chartDays'
        ));
    }

    public function exportCsv(): StreamedResponse
    {
        $orders = Order::orderByDesc('id')->get();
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

            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->order_code,
                    $o->recipient_name,
                    $o->phone,
                    $o->delivery_address,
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
