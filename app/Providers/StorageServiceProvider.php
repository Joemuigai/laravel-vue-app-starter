<?php

namespace App\Providers;

use App\Services\StorageService;
use Illuminate\Support\ServiceProvider;

class StorageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(StorageService::class, fn () => new StorageService());
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
