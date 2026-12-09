<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $rows = StoreSetting::pluck('setting_value', 'setting_key')->toArray();

        $setting = (object) [
            'store_name'            => $rows['store_name'] ?? 'CRUMBO Artisan Bakery & Patisserie',
            'hotline'               => $rows['store_phone'] ?? '0901234567',
            'address'               => $rows['store_address'] ?? 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội',
            'open_time'             => $rows['open_time'] ?? '07:30',
            'close_time'            => $rows['close_time'] ?? '22:00',
            'is_temporarily_closed' => $rows['is_temporarily_closed'] ?? '0',
            'default_shipping_fee'  => $rows['default_shipping_fee'] ?? '15000',
            'free_shipping_min'     => $rows['free_shipping_min'] ?? '180000',
        ];

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name'            => ['required', 'string', 'max:150'],
            'hotline'               => ['required', 'string', 'max:30'],
            'address'               => ['required', 'string', 'max:255'],
            'open_time'             => ['required', 'date_format:H:i'],
            'close_time'            => ['required', 'date_format:H:i', 'after:open_time'],
            'is_temporarily_closed' => ['required', 'in:0,1'],
            'default_shipping_fee'  => ['required', 'numeric', 'min:0', 'max:999999999'],
            'free_shipping_min'     => ['required', 'numeric', 'min:0', 'max:999999999'],
        ], [
            'store_name.required'           => 'Vui lòng nhập tên tiệm bánh.',
            'hotline.required'              => 'Vui lòng nhập số điện thoại hotline.',
            'address.required'              => 'Vui lòng nhập địa chỉ cửa hàng.',
            'open_time.required'            => 'Vui lòng chọn giờ mở cửa.',
            'close_time.required'           => 'Vui lòng chọn giờ đóng cửa.',
            'close_time.after'              => 'Giờ đóng cửa phải lớn hơn giờ mở cửa.',
            'default_shipping_fee.required' => 'Vui lòng nhập phí giao bánh mặc định.',
            'default_shipping_fee.min'      => 'Phí giao bánh mặc định không được âm.',
            'default_shipping_fee.max'      => 'Phí giao bánh mặc định không được vượt quá 999.999.999đ.',
            'free_shipping_min.required'    => 'Vui lòng nhập mức đơn miễn phí giao bánh.',
            'free_shipping_min.min'         => 'Mức đơn miễn phí giao bánh không được âm.',
            'free_shipping_min.max'         => 'Mức đơn miễn phí giao bánh không được vượt quá 999.999.999đ.',
        ]);

        $mappings = [
            'store_name'            => trim($validated['store_name']),
            'store_phone'           => trim($validated['hotline']),
            'store_address'         => trim($validated['address']),
            'open_time'             => $validated['open_time'],
            'close_time'            => $validated['close_time'],
            'is_temporarily_closed' => $validated['is_temporarily_closed'],
            'default_shipping_fee'  => (string) (int) $validated['default_shipping_fee'],
            'free_shipping_min'     => (string) (int) $validated['free_shipping_min'],
        ];

        foreach ($mappings as $key => $val) {
            StoreSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => (string) $val]
            );
        }

        return redirect()->route('admin.settings')
            ->with('success', 'Đã lưu cấu hình vận hành tiệm bánh và phí giao hàng thành công!');
    }
}
