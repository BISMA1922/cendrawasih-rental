<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        // Aman untuk MySQL < 5.7.7 / MariaDB < 10.2.2 (mis. XAMPP lama) dengan utf8mb4
        Schema::defaultStringLength(191);

        Paginator::useBootstrapFive();
        Carbon::setLocale('id');
    }
}
