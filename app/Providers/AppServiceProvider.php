<?php

namespace App\Providers;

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
        Http::macro('api', function () {
            $request = Http::acceptJson()
                ->timeout(10)
                ->baseUrl(rtrim(config('services.api.base_uri'), '/'));

            if (session()->has('api_token')) {
                $request = $request->withToken(session('api_token'));
            }

            return $request;
        });
    }
}
