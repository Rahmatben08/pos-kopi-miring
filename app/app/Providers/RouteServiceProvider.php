<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/';

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->configureRoutes();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }

    protected function configureRoutes(): void
    {
        $this->loadRoutesFrom(base_path('routes/public.php'));
        $this->loadRoutesFrom(base_path('routes/auth.php'));
        $this->loadRoutesFrom(base_path('routes/admin.php'));
        $this->loadRoutesFrom(base_path('routes/seller.php'));
        $this->loadRoutesFrom(base_path('routes/manager.php'));
        $this->loadRoutesFrom(base_path('routes/web.php'));
    }
}
