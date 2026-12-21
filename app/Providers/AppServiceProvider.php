<?php

namespace App\Providers;

use App\Models\AnnualRecord;
use App\Observers\AnnualRecordObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        AnnualRecord::observe(AnnualRecordObserver::class);

        // Giao diện AdminLTE dùng Bootstrap 4 — phải báo cho Laravel vẽ thanh phân trang
        // theo Bootstrap, nếu không sẽ dùng bản Tailwind mặc định và mũi tên bị phóng to.
        Paginator::useBootstrapFour();
    }
}
