<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Detecta el túnel de Cloudflare o SSL y fuerza HTTPS en estilos, imágenes y fuentes
        if (request()->header('x-forwarded-proto') === 'https' || request()->server('HTTPS') === 'on' || app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}