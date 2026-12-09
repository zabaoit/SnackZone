<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Đăng xuất ngay tài khoản bị admin khoá, kể cả khi người đó đang đăng nhập sẵn. */
class LogoutBlockedUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isBlocked()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Tài khoản này đang bị khoá. Vui lòng liên hệ cửa hàng.']);
        }

        return $next($request);
    }
}
