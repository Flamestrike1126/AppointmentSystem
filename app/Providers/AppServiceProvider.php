<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL; // Add this
use Illuminate\Http\Request;         // Add this
use App\Models\ClinicUpdate;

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
    // Fix: If we are behind a proxy (like ngrok), force HTTPS
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        \Illuminate\Support\Facades\URL::forceScheme('https');
    }

    // Your existing view composer
    \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
        $view->with(
            'updates',
            \App\Models\ClinicUpdate::latest()->take(5)->get()
        );
    });
}
}