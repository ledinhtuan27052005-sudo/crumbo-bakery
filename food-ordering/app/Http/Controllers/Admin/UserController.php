<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('orders')->orderBy('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể khóa tài khoản Quản trị viên (Admin).');
        }

        $newStatus = $user->status === 'active' ? 'locked' : 'active';
        $user->update(['status' => $newStatus]);

        $msg = $newStatus === 'locked'
            ? 'Đã khóa tài khoản khách hàng "' . $user->full_name . '".'
            : 'Đã mở khóa tài khoản khách hàng "' . $user->full_name . '".';

        return back()->with('success', $msg);
    }
}
