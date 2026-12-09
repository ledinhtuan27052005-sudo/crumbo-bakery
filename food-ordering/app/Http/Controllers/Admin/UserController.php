<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount('orders')->orderBy('id');

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('full_name', 'like', '%' . $kw . '%')
                  ->orWhere('email', 'like', '%' . $kw . '%')
                  ->orWhere('phone', 'like', '%' . $kw . '%');
            });
        }

        if ($request->filled('role') && in_array($request->role, ['customer', 'staff', 'admin'], true)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'locked'], true)) {
            $query->where('status', $request->status);
        }

        $users = $query->get();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email'     => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'     => ['required', 'regex:/^0[0-9]{9,10}$/', 'unique:users,phone'],
            'password'  => ['required', 'string', 'min:6'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên nhân viên.',
            'email.required'     => 'Vui lòng nhập email nhân viên.',
            'email.email'        => 'Email không đúng định dạng.',
            'email.unique'       => 'Email này đã tồn tại trên hệ thống.',
            'phone.required'     => 'Vui lòng nhập số điện thoại nhân viên.',
            'phone.regex'        => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'phone.unique'       => 'Số điện thoại này đã được đăng ký trên hệ thống.',
            'password.required'  => 'Vui lòng nhập mật khẩu khởi tạo.',
            'password.min'       => 'Mật khẩu phải có tối thiểu 6 ký tự.',
        ]);

        User::create([
            'full_name' => trim($validated['full_name']),
            'email'     => trim($validated['email']),
            'phone'     => trim($validated['phone']),
            'password'  => Hash::make($validated['password']),
            'role'      => 'staff',
            'status'    => 'active',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã tạo tài khoản Nhân viên "' . $validated['full_name'] . '" thành công!');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể thay đổi vai trò của tài khoản Quản trị viên (Admin).');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['customer', 'staff'])],
        ], [
            'role.in' => 'Vai trò mục tiêu không hợp lệ (chỉ hỗ trợ customer hoặc staff).',
        ]);

        $user->update(['role' => $validated['role']]);
        $label = $validated['role'] === 'staff' ? 'Nhân viên cửa hàng (STAFF)' : 'Khách hàng (CUSTOMER)';

        return back()->with('success', 'Đã chuyển vai trò tài khoản "' . $user->full_name . '" sang ' . $label . '.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể khóa tài khoản Quản trị viên (Admin).');
        }

        $newStatus = $user->status === 'active' ? 'locked' : 'active';
        $user->update(['status' => $newStatus]);

        $roleLabel = $user->role === 'staff' ? 'nhân viên' : 'khách hàng';
        $msg = $newStatus === 'locked'
            ? 'Đã khóa tài khoản ' . $roleLabel . ' "' . $user->full_name . '".'
            : 'Đã mở khóa tài khoản ' . $roleLabel . ' "' . $user->full_name . '".';

        return back()->with('success', $msg);
    }
}
