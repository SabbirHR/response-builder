<?php

namespace Sabbir\ResponseBuilder\Providers;

use Illuminate\Support\ServiceProvider;
use Sabbir\ResponseBuilder\Services\ResourceService;
use Sabbir\ResponseBuilder\Contracts\ResourceServiceInterface;

class ResourceServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/Resourceservice.php', 'resourcebuilder');

        $this->app->bind(ResourceServiceInterface::class, ResourceService::class);
    }

    public function boot()
    {
        // Optionally publish config
        $this->publishes([
            __DIR__ . '/../Config/Resourceservice.php' => config_path('resourcebuilder.php'),
        ], 'config');
    }
}
