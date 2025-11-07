<?php

namespace App\Providers;

use App\ApiProxy\ContextHandler;
use App\Platform1\AuthService;
use App\Platform1\Client;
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
        $this->app->singleton(Client::class, function ($app) {
            return new Client(config('services.platform1.endpoint'));
        });
        $this->app->singleton(AuthService::class, function ($app) {
            return new AuthService(config('services.platform1.auth'));
        });
    }
}
