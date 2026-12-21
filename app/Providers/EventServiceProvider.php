<?php

namespace App\Providers;

use App\Listeners\PreventInactiveLogin;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    // Laravel 10: file này có sẵn trong project mới, chỉ cần thêm dòng dưới vào $listen.
    // Laravel 11+: không có EventServiceProvider mặc định — đăng ký Event::listen()
    // trong AppServiceProvider::boot() thay vì dùng file này (xem README).
    protected $listen = [
        Login::class => [
            PreventInactiveLogin::class,
        ],
    ];
}
