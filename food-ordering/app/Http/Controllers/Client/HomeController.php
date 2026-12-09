<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Food;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Cố định đúng 8 dòng bánh nghệ thuật gốc trên Trang chủ (số lượng món tự động cộng dồn theo DB)
        $fixedCategoryIds = [1, 2, 3, 4, 5, 6, 7, 8];
        $categories = Category::withCount('foods')
            ->whereIn('id', $fixedCategoryIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(8)
            ->get();

        $foods = Food::with('category')->get();
        $foodsById = $foods->keyBy('id');

        // Đồng bộ 100% Top 5 bán chạy nhất từ CSDL (đơn không hủy, cùng logic với Admin Dashboard)
        $topSoldRows = DB::table('order_items')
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
            ->limit(5)
            ->get();

        $reviewAverages = DB::table('reviews')
            ->where('status', 'visible')
            ->select('food_id', DB::raw('AVG(rating) as avg_rating'))
            ->groupBy('food_id')
            ->pluck('avg_rating', 'food_id');

        $topSellingFoods = $topSoldRows->map(function ($row) use ($foodsById, $reviewAverages) {
            $food = $foodsById->get($row->food_id);
            if (!$food) {
                return null;
            }
            $clone = clone $food;
            $clone->total_sold = (int) $row->total_sold;
            $clone->avg_rating = isset($reviewAverages[$food->id])
                ? round((float) $reviewAverages[$food->id], 1)
                : 5.0;
            return $clone;
        })->filter()->values();

        // 8 sản phẩm đang bán (available) mới nhất theo thời gian tạo mới nhất trong Admin
        $newFoods = Food::with('category')
            ->where('food_status', 'available')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Tối đa 3 mã giảm giá đang hoạt động, còn lượt dùng, còn hạn và ưu tiên hạn gần nhất (end_date sớm nhất)
        $now = now();
        $coupons = Coupon::where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->whereColumn('used_count', '<', 'usage_limit')
            ->orderByRaw('CASE WHEN end_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('end_date', 'asc')
            ->orderBy('id', 'asc')
            ->take(3)
            ->get();

        $soonestCoupon = $coupons->first(fn($c) => $c->end_date !== null);

        return view('client.home', compact(
            'categories',
            'foods',
            'topSellingFoods',
            'newFoods',
            'coupons',
            'soonestCoupon'
        ));
    }

    public function subscribeNewsletter(Request $request): JsonResponse
    {
        $contact = trim((string) $request->input('contact', ''));
        $birthMonth = $request->filled('birth_month') ? (int) $request->input('birth_month') : null;

        if (mb_strlen($contact) > 150) {
            return response()->json([
                'ok'      => false,
                'message' => 'Email hoặc Số điện thoại không được vượt quá 150 ký tự.',
            ], 422);
        }

        $isEmail = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false;
        $isPhone = preg_match('/^0[0-9]{9,10}$/', $contact) === 1;

        if (!$isEmail && !$isPhone) {
            return response()->json([
                'ok'      => false,
                'message' => 'Vui lòng nhập đúng định dạng Email hoặc Số điện thoại (10–11 số bắt đầu bằng 0).',
            ], 422);
        }

        if ($birthMonth !== null && ($birthMonth < 1 || $birthMonth > 12)) {
            return response()->json([
                'ok'      => false,
                'message' => 'Tháng sinh nhật không hợp lệ (từ 1 đến 12).',
            ], 422);
        }

        DB::table('newsletter_subscribers')->updateOrInsert(
            ['contact' => $contact],
            [
                'birth_month' => $birthMonth,
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        $now = now();
        $activeCodes = Coupon::where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->whereColumn('used_count', '<', 'usage_limit')
            ->orderByRaw('CASE WHEN end_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('end_date', 'asc')
            ->orderBy('id')
            ->pluck('code')
            ->take(2)
            ->values()
            ->all();

        $message = !empty($activeCodes)
            ? 'Đăng ký thành công! Áp dụng ngay mã ưu đãi hoạt động tại bước thanh toán:'
            : 'Đăng ký nhận ưu đãi thành công! CRUMBO sẽ gửi ngay mã giảm giá mới nhất cho bạn ngay khi có chương trình khuyến mãi.';

        return response()->json([
            'ok'      => true,
            'message' => $message,
            'codes'   => $activeCodes,
        ]);
    }
}
