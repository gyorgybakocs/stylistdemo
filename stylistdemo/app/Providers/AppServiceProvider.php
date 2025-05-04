<?php

namespace App\Providers;

use App\Services\ProductFinderService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(ProductFinderService::class, function ($app) {
            return new ProductFinderService();
        });
    }

    /**
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
