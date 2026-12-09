<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $coupons = Coupon::orderByDesc('id')->get();
        $editingCoupon = $request->filled('edit') ? Coupon::find($request->input('edit')) : null;

        return view('admin.coupons.index', compact('coupons', 'editingCoupon'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'             => ['required', 'string', 'max:50'],
            'discount_type'    => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value'   => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit'      => ['nullable', 'integer', 'min:1'],
            'per_user_limit'   => ['nullable', 'integer', 'min:1'],
        ], [
            'code.required'           => 'Vui lòng nhập mã code giảm giá.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm.',
        ]);

        $code = strtoupper(trim($validated['code']));

        Coupon::updateOrCreate(
            ['code' => $code],
            [
                'discount_type'    => $validated['discount_type'],
                'discount_value'   => $validated['discount_value'],
                'min_order_amount' => $validated['min_order_amount'] ?? 0,
                'usage_limit'      => $validated['usage_limit'] ?? 100,
                'per_user_limit'   => $validated['per_user_limit'] ?? 1,
                'start_date'       => now()->subDay(),
                'end_date'         => now()->addYear(),
                'status'           => 'active',
            ]
        );

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã lưu mã giảm giá "' . $code . '" thành công!');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã xóa mã giảm giá "' . $code . '"!');
    }
}
