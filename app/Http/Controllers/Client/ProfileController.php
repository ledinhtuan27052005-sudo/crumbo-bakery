<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private function currentUser(): User
    {
        return Auth::user() ?? User::where('role', 'customer')->firstOrFail();
    }

    public function edit(Request $request): View
    {
        $user = $this->currentUser();
        $addresses = Address::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        $editingAddress = null;
        if ($request->filled('edit_address')) {
            $editingAddress = Address::where('user_id', $user->id)->find($request->input('edit_address'));
        }

        return view('client.profile.edit', compact('user', 'addresses', 'editingAddress'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->currentUser();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^0[0-9]{9,10}$/', Rule::unique('users', 'phone')->ignore($user->id)],
        ], [
            'name.required'  => 'Vui lòng nhập họ và tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex'    => 'Số điện thoại không hợp lệ (10–11 chữ số).',
            'phone.unique'   => 'Số điện thoại này đã được tài khoản khác sử dụng.',
        ]);

        $user->update([
            'full_name' => $validated['name'],
            'phone'     => $validated['phone'],
        ]);

        return back()->with('success', 'Đã cập nhật thông tin hồ sơ cá nhân thành công!');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $user = $this->currentUser();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required'     => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min'          => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            'new_password.confirmed'    => 'Xác nhận mật khẩu mới không trùng khớp.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không chính xác.');
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu bảo mật thành công!');
    }
}
