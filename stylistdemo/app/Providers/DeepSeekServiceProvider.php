<?php

namespace App\Providers;

use App\Services\DeepSeekChatService;
use DeepSeek\DeepSeekClient;
use Illuminate\Support\ServiceProvider;

class DeepSeekServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(DeepSeekChatService::class, function ($app) {
            return new DeepSeekChatService(
                $app->make(DeepSeekClient::class)
            );
        });

        $this->app->alias(DeepSeekChatService::class, 'dsclient');
    }

    /**
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
