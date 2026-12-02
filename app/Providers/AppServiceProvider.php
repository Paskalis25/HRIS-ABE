<?php

namespace App\Providers;

use App\Contracts\LlmProvider;
use App\Services\AI\HttpLlmProvider;
use App\Services\AI\NullLlmProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $provider = config('llm.provider', 'null');
        $this->app->bind(LlmProvider::class, $provider === 'http'
            ? HttpLlmProvider::class
            : NullLlmProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
