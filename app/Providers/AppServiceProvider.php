<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\DolarApiService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->singleton(DolarApiService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Http::macro('dolarApi', fn () => Http::baseUrl('https://dolarapi.com/v1/dolares'));
    }
}
