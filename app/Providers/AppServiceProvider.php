<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // IHS'teki MariaDB 10.2 dizin anahtarını 1000 baytla sınırlıyor; utf8mb4 için 191 karakter güvenli.
        Schema::defaultStringLength(191);
    }
}
