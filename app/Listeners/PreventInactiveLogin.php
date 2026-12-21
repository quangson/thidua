<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;

/**
 * Chặn đăng nhập nếu tài khoản đã bị admin khoá (is_active = false),
 * mà không cần sửa lại AuthenticatedSessionController của Breeze.
 */
class PreventInactiveLogin
{
    public function handle(Login $event): void
    {
        if (! $event->user->is_active) {
            Auth::guard($event->guard)->logout();

            abort(403, 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.');
        }
    }
}
