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
        $mappings = [
            'store_name'            => $request->input('store_name', 'CRUMBO Artisan Bakery & Patisserie'),
            'store_phone'           => $request->input('hotline', '0901234567'),
            'store_address'         => $request->input('address', 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội'),
            'open_time'             => $request->input('open_time', '07:30'),
            'close_time'            => $request->input('close_time', '22:00'),
            'is_temporarily_closed' => $request->input('is_temporarily_closed', '0'),
            'default_shipping_fee'  => (string) max(0, (int) $request->input('default_shipping_fee', 15000)),
            'free_shipping_min'     => (string) max(0, (int) $request->input('free_shipping_min', 180000)),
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
