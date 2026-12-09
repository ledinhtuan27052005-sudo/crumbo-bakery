<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Carbon\Carbon;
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
        $couponId = $request->filled('coupon_id') ? (int) $request->input('coupon_id') : null;
        $rawCode = strtoupper(trim((string) $request->input('code', '')));
        $request->merge(['code' => $rawCode]);

        $discountRules = ['required', 'numeric', 'min:1'];
        if ($request->input('discount_type') === 'percent') {
            $discountRules[] = 'max:100';
        } else {
            $discountRules[] = 'max:999999999';
        }

        $validated = $request->validate([
            'coupon_id'           => ['nullable', 'integer', 'exists:coupons,id'],
            'code'                => [
                'required',
                'string',
                'max:50',
                $couponId ? Rule::unique('coupons', 'code')->ignore($couponId) : Rule::unique('coupons', 'code'),
            ],
            'discount_type'       => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value'      => $discountRules,
            'max_discount_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'min_order_amount'    => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'usage_limit'         => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'start_date'          => ['nullable', 'date'],
            'end_date'            => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'code.required'           => 'Vui lòng nhập mã code giảm giá.',
            'code.unique'             => 'Mã giảm giá "' . $rawCode . '" đã tồn tại. Vui lòng bấm Sửa trong danh sách nếu muốn cập nhật.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm.',
            'discount_value.min'      => 'Giá trị giảm phải lớn hơn 0.',
            'discount_value.max'      => $request->input('discount_type') === 'percent'
                ? 'Mã giảm theo phần trăm không được vượt quá 100%.'
                : 'Số tiền giảm không được vượt quá 999.999.999đ.',
            'max_discount_amount.min' => 'Mức giảm tối đa không được âm.',
            'max_discount_amount.max' => 'Mức giảm tối đa không được vượt quá 999.999.999đ.',
            'min_order_amount.min'    => 'Đơn tối thiểu không được âm.',
            'min_order_amount.max'    => 'Đơn tối thiểu không được vượt quá 999.999.999đ.',
            'usage_limit.min'         => 'Tổng lượt dùng tối thiểu là 1.',
            'usage_limit.max'         => 'Tổng lượt dùng không được vượt quá 1.000.000.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);

        $payload = [
            'code'                => $validated['code'],
            'discount_type'       => $validated['discount_type'],
            'discount_value'      => $validated['discount_value'],
            'max_discount_amount' => $validated['discount_type'] === 'percent' && $request->filled('max_discount_amount')
                ? $validated['max_discount_amount']
                : null,
            'min_order_amount'    => $validated['min_order_amount'] ?? 0,
            'usage_limit'         => $validated['usage_limit'] ?? 100,
            'start_date'          => !empty($validated['start_date']) ? Carbon::parse($validated['start_date'])->startOfDay() : now()->subDay(),
            'end_date'            => !empty($validated['end_date']) ? Carbon::parse($validated['end_date'])->endOfDay() : now()->addYear()->endOfDay(),
        ];

        if ($couponId) {
            $coupon = Coupon::findOrFail($couponId);
            if ($request->filled('status') && in_array($request->input('status'), ['active', 'inactive'], true)) {
                $payload['status'] = $request->input('status');
            }
            $coupon->update($payload);
            $msg = 'Đã cập nhật mã giảm giá "' . $validated['code'] . '" thành công!';
        } else {
            $payload['status'] = in_array($request->input('status'), ['active', 'inactive'], true)
                ? $request->input('status')
                : 'active';
            Coupon::create($payload);
            $msg = 'Đã tạo mới mã giảm giá "' . $validated['code'] . '" thành công!';
        }

        return redirect()->route('admin.coupons.index')->with('success', $msg);
    }

    public function toggleStatus(Coupon $coupon): RedirectResponse
    {
        $newStatus = $coupon->status === 'active' ? 'inactive' : 'active';
        $coupon->update(['status' => $newStatus]);

        $msg = $newStatus === 'active'
            ? 'Đã bật lại mã giảm giá "' . $coupon->code . '".'
            : 'Đã tạm tắt mã giảm giá "' . $coupon->code . '".';

        return redirect()->route('admin.coupons.index')->with('success', $msg);
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Đã xóa mã giảm giá "' . $code . '"!');
    }
}
