<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('otp-verify', fn (Request $request) => Limit::perMinute(15)->by('otp-verify:' . ($request->user()?->id ?: $request->ip())));
        RateLimiter::for('otp-resend', fn (Request $request) => Limit::perMinute(6)->by('otp-resend:' . ($request->user()?->id ?: $request->ip())));
    }
}
