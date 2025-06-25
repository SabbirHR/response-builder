<?php

namespace Sabbir\ResponseBuilder\Providers;

use Illuminate\Support\ServiceProvider;
use Sabbir\ResponseBuilder\Services\ResourceService;
use Sabbir\ResponseBuilder\Contracts\ResourceServiceInterface;
use Sabbir\ResponseBuilder\Http\Helpers\ExceptionHandlerHelper;
use Illuminate\Foundation\Exceptions\Handler as Exceptions;
use Throwable;
class ResourceServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Merge the Resourceservice.php config
        $this->mergeConfigFrom(__DIR__ . '/../Config/Resourceservice.php', 'resourcebuilder');

        // Merge the responsebuilder.php config
        $this->mergeConfigFrom(__DIR__ . '/../Config/responsebuilder.php', 'responsebuilder');

        // Bind the ResourceServiceInterface to ResourceService
        $this->app->bind(ResourceServiceInterface::class, ResourceService::class);
    }

    public function boot()
    {
        // Publish both config files
        $this->publishes([
            __DIR__ . '/../Config/Resourceservice.php' => config_path('resourcebuilder.php'),
            __DIR__ . '/../Config/responsebuilder.php' => config_path('responsebuilder.php'),
        ], 'config');

        // Register exception handler
        $this->app->booted(function () {
            $this->app->call(function (Exceptions $exceptions) {
                $exceptions->renderable(function (Throwable $ex, $request) {
                    return ExceptionHandlerHelper::render($request, $ex);
                });
            });
        });
    }
}
