<?php

namespace App\Providers;

use App\Auth\JWTGuard;
use App\Auth\JWTUserProvider;
use App\Models\Store;
use App\Models\StoreRating;
use App\Policies\StorePolicy;
use App\Policies\StoreRatingPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services
     */
    public function register(): void
    {
        // Register JWT guard
        Auth::extend('jwt', function ($app, $name, array $config) {
            return new JWTGuard(
                Auth::createUserProvider($config['provider'] ?? 'jwt_users'),
                $app['request'],
                $config['public_key'] ?? null
            );
        });

        // Register JWT user provider
        Auth::provider('jwt', function ($app, array $config) {
            return new JWTUserProvider();
        });
    }

    /**
     * Bootstrap any application services
     */
    public function boot(): void
    {
        // Register store policies
        Gate::policy(Store::class, StorePolicy::class);
        Gate::policy(StoreRating::class, StoreRatingPolicy::class);
    }
}
