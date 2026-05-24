<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// --- TAMBAHKAN BARIS INI ---
use Illuminate\Pagination\Paginator;
// ---------------------------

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
        // --- TAMBAHKAN BARIS INI ---
        // Menggunakan Paginator versi Bootstrap 5 agar ikon panah tidak raksasa
        Paginator::useBootstrapFive();
        // ---------------------------
    }
}