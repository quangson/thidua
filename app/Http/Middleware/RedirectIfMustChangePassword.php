<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chặn mọi trang khác nếu tài khoản đang đăng nhập bắt buộc phải đổi mật khẩu
 * (tài khoản mới tạo với mật khẩu mặc định Admin@123) — bắt về trang đổi mật khẩu.
 */
class RedirectIfMustChangePassword
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->must_change_password) {
            return redirect()->route('password.force-change');
        }

        return $next($request);
    }
}
