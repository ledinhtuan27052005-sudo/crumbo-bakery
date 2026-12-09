<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        $user = Auth::user();

        if ($user->status === 'locked') {
            Auth::logout();
            return redirect('/login')->with('error', 'Tài khoản của bạn đã bị khóa.');
        }

        $allowedRoles = !empty($roles) ? $roles : ['admin'];
        if (!in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Bạn không có quyền truy cập khu vực quản trị này.');
        }

        return $next($request);
    }
}
