<?php

namespace App\Providers;

use App\Contracts\Service\JackpotServiceInterface;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\Services\JackpotService;
use App\Services\WheelOfJackpotsService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(JackpotServiceInterface::class, JackpotService::class);
        $this->app->bind(WheelOfJackpotsServiceInterface::class, WheelOfJackpotsService::class);

        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');
    }
}
