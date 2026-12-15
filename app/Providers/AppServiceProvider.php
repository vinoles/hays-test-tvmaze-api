<?php

namespace App\Providers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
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
        Http::macro('tvmaze', function (): PendingRequest {
            return Http::baseUrl((string) config('services.tvmaze.url'))
                ->acceptJson()
                ->timeout((int) config('services.tvmaze.timeout'))
                ->retry((int) config('services.tvmaze.retries'), (int) config('services.tvmaze.retry_delay'), throw: false);
        });
    }
}
