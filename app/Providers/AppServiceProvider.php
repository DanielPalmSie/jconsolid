<?php

namespace App\Providers;

use App\Contracts\Service\JackpotServiceInterface;
use App\Contracts\Service\WheelOfJackpotsServiceInterface;
use App\Services\JackpotService;
use App\Services\WheelOfJackpotsService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
		$this->app->singleton(JackpotServiceInterface::class, JackpotService::class);
		$this->app->singleton(WheelOfJackpotsServiceInterface::class, WheelOfJackpotsService::class);
	}

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
