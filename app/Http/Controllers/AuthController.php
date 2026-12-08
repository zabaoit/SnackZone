<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cart)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email hoặc mật khẩu chưa đúng.']);
        }
        if ($request->user()->isBlocked()) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Tài khoản này đang bị khoá. Vui lòng liên hệ cửa hàng.']);
        }

        $request->session()->regenerate();
        $cart->mergeSessionInto($request->user());

        $fallback = $request->user()->isAdmin() ? route('admin.dashboard') : route('home');

        return redirect()->intended($fallback)->with('toast', 'Chào '.$request->user()->full_name.'!');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cart)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'regex:/^(0|\+84)\d{9,10}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'phone.regex' => 'Số điện thoại cần 10–11 chữ số, bắt đầu bằng 0 hoặc +84.',
            'email.unique' => 'Email này đã có tài khoản. Bạn có thể đăng nhập.',
            'phone.unique' => 'Số điện thoại này đã được dùng cho tài khoản khác.',
        ]);

        $user = User::create($data + ['role' => 'customer', 'status' => 'active']);
        Auth::login($user);
        $request->session()->regenerate();
        $cart->mergeSessionInto($user);

        return redirect()->intended(route('home'))->with('toast', 'Tạo tài khoản thành công. Chào '.$user->full_name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', 'Bạn đã đăng xuất.');
    }
}
