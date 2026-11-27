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
        RateLimiter::for('training-code', function (Request $request) {
            $limited = fn () => to_route('login.verify')->withErrors([
                'code' => 'Слишком много попыток. Попробуйте через минуту.',
            ]);

            return [
                Limit::perMinute(20)->by('ip:'.$request->ip())->response($limited),
                Limit::perMinute(5)->by('phone:'.$request->session()->get('login_phone', $request->ip()))->response($limited),
            ];
        });
    }
}
