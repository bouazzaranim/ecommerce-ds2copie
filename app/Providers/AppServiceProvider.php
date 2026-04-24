<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// 1. AJOUTE CETTE LIGNE EN HAUT
use Illuminate\Support\Facades\Schema;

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
        // 2. AJOUTE CETTE LIGNE ICI
        Schema::defaultStringLength(191);
    }
}