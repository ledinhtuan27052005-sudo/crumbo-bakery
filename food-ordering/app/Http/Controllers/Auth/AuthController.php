<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Client\CartController;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('client.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Vui lòng nhập địa chỉ email.',
            'email.email'       => 'Địa chỉ email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email hoặc mật khẩu không chính xác.');
        }

        if ($user->status === 'locked') {
            return back()->withInput($request->only('email'))
                ->with('error', 'Tài khoản của bạn hiện đang bị khóa. Vui lòng liên hệ hotline 0901.234.567.');
        }

        $guestSessionId = $request->session()->getId();
        Auth::login($user, $request->boolean('remember'));
        CartController::mergeGuestCartToUser($guestSessionId, $user->id);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Chào mừng Quản trị viên ' . $user->full_name . ' quay trở lại!');
        }

        if ($user->isStaff()) {
            return redirect()->route('admin.orders.kanban')
                ->with('success', 'Chào mừng Nhân viên ' . $user->full_name . ' vào ca vận hành bếp!');
        }

        return redirect()->route('home')
            ->with('success', 'Đăng nhập thành công! Chào mừng ' . $user->full_name . ' đến với CRUMBO.');
    }

    public function showRegister(): View
    {
        $captchaCode = strtoupper(Str::random(5));
        session(['captcha_code' => $captchaCode]);

        return view('client.auth.register', compact('captchaCode'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'phone'    => ['required', 'regex:/^0[0-9]{9,10}$/', 'unique:users,phone'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'captcha'  => ['required', 'string'],
        ], [
            'name.required'      => 'Vui lòng nhập họ và tên.',
            'phone.required'     => 'Vui lòng nhập số điện thoại.',
            'phone.regex'        => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'phone.unique'       => 'Số điện thoại này đã được đăng ký trên hệ thống.',
            'email.unique'       => 'Email này đã được đăng ký trên hệ thống.',
            'password.min'       => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'captcha.required'   => 'Vui lòng nhập mã xác thực CAPTCHA.',
        ]);

        $expectedCaptcha = strtoupper((string) session('captcha_code', ''));
        $inputCaptcha = strtoupper(trim($validated['captcha']));

        if ($expectedCaptcha === '' || $inputCaptcha !== $expectedCaptcha) {
            return back()->withInput($request->except('password', 'password_confirmation', 'captcha'))
                ->withErrors(['captcha' => 'Mã bảo mật CAPTCHA không chính xác. Vui lòng nhập đúng ký tự hiển thị.'])
                ->with('error', 'Mã bảo mật CAPTCHA không chính xác.');
        }

        $user = User::create([
            'full_name' => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'customer',
            'status'    => 'active',
        ]);

        $guestSessionId = $request->session()->getId();
        Auth::login($user);
        CartController::mergeGuestCartToUser($guestSessionId, $user->id);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Đăng ký thành viên thành công! Chào mừng ' . $user->full_name . ' đến với CRUMBO Patisserie.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Bạn đã đăng xuất khỏi hệ thống.');
    }
}
