<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        RateLimiter::for('api', function (Request $request) {
            $token = trim((string) $request->header('Authorization'));
            $key = $token !== '' ? hash('sha256', $token) : $request->ip();
            return Limit::perMinute(60)->by('api:'.$key);
        });

        RateLimiter::for('api-verify', function (Request $request) {
            $token = trim((string) $request->header('Authorization'));
            $key = $token !== '' ? hash('sha256', $token) : $request->ip();
            return Limit::perMinute(6)->by('verify:'.$key);
        });

        RateLimiter::for('subscription', function (Request $request) {
            return Limit::perMinute(6)->by('subscription:'.($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('webhook-write', function (Request $request) {
            return Limit::perMinute(10)->by('webhook-write:'.($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('internal-scheduler', function (Request $request) {
            return Limit::perMinute(20)->by('internal-scheduler:'.($request->ip()));
        });

        if (config('app.env') !== 'local') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
