<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    private function currentUser(): User
    {
        return Auth::user() ?? User::where('role', 'customer')->firstOrFail();
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->currentUser();

        $validated = $request->validate([
            'receiver_name'  => ['required', 'string', 'max:120'],
            'receiver_phone' => ['required', 'regex:/^0[0-9]{9,10}$/'],
            'address_line'   => ['required', 'string', 'max:255'],
            'ward'           => ['nullable', 'string', 'max:80'],
            'district'       => ['nullable', 'string', 'max:80'],
            'city'           => ['nullable', 'string', 'max:80'],
        ], [
            'receiver_name.required'  => 'Vui lòng nhập họ tên người nhận bánh.',
            'receiver_phone.required' => 'Vui lòng nhập số điện thoại nhận bánh.',
            'receiver_phone.regex'    => 'Số điện thoại không đúng định dạng.',
            'address_line.required'   => 'Vui lòng nhập địa chỉ chi tiết.',
        ]);

        $parts = array_filter([
            $validated['address_line'],
            $validated['ward'] ?? null,
            $validated['district'] ?? null,
            $validated['city'] ?? null,
        ]);
        $fullAddress = implode(', ', $parts);

        if (mb_strlen($fullAddress) > 255) {
            return back()
                ->withInput()
                ->withErrors([
                    'address_line' => 'Tổng độ dài địa chỉ đầy đủ (bao gồm phường/xã, quận/huyện, thành phố) không được vượt quá 255 ký tự.',
                ]);
        }

        $hasAddresses = Address::where('user_id', $user->id)->exists();

        Address::create([
            'user_id'        => $user->id,
            'recipient_name' => $validated['receiver_name'],
            'phone'          => $validated['receiver_phone'],
            'address_line'   => $fullAddress,
            'is_default'     => !$hasAddresses,
        ]);

        return back()->with('success', 'Đã thêm địa chỉ giao bánh mới vào sổ địa chỉ!');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $user = $this->currentUser();
        if ((int) $address->user_id !== (int) $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'receiver_name'  => ['required', 'string', 'max:120'],
            'receiver_phone' => ['required', 'regex:/^0[0-9]{9,10}$/'],
            'address_line'   => ['required', 'string', 'max:255'],
        ], [
            'receiver_name.required'  => 'Vui lòng nhập họ tên người nhận bánh.',
            'receiver_phone.required' => 'Vui lòng nhập số điện thoại nhận bánh.',
            'receiver_phone.regex'    => 'Số điện thoại không đúng định dạng.',
            'address_line.required'   => 'Vui lòng nhập địa chỉ chi tiết.',
        ]);

        $address->update([
            'recipient_name' => $validated['receiver_name'],
            'phone'          => $validated['receiver_phone'],
            'address_line'   => $validated['address_line'],
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Đã cập nhật địa chỉ giao bánh thành công!');
    }

    public function setDefault(Address $address): RedirectResponse
    {
        $user = $this->currentUser();
        if ((int) $address->user_id !== (int) $user->id && !$user->isAdmin()) {
            abort(403, 'Bạn không có quyền thao tác trên địa chỉ của tài khoản khác.');
        }

        Address::where('user_id', $address->user_id)->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Đã đặt địa chỉ của "' . $address->recipient_name . '" làm địa chỉ mặc định!');
    }

    public function destroy(Address $address): RedirectResponse
    {
        $user = $this->currentUser();
        if ((int) $address->user_id !== (int) $user->id && !$user->isAdmin()) {
            abort(403, 'Bạn không có quyền xóa địa chỉ của tài khoản khác.');
        }

        $wasDefault = $address->is_default;
        $userId = $address->user_id;
        $address->delete();

        if ($wasDefault) {
            $first = Address::where('user_id', $userId)->first();
            if ($first) {
                $first->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Đã xóa địa chỉ khỏi sổ địa chỉ.');
    }
}
