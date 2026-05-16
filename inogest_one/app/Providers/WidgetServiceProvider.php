<?php

namespace App\Providers;

use App\Services\Widgets\WidgetDataService;
use App\Services\Widgets\WidgetManager;
use App\Services\Widgets\WidgetRegistry;
use App\Services\Widgets\WidgetResolver;
use App\Services\Widgets\WidgetVisibilityService;
use Illuminate\Support\ServiceProvider;

class WidgetServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(WidgetRegistry::class, function () {
            return new WidgetRegistry();
        });

        $this->app->singleton(WidgetVisibilityService::class, function ($app) {
            return new WidgetVisibilityService($app->make(WidgetRegistry::class));
        });

        $this->app->singleton(WidgetDataService::class, function ($app) {
            return new WidgetDataService($app->make(WidgetRegistry::class));
        });

        $this->app->singleton(WidgetResolver::class, function ($app) {
            return new WidgetResolver(
                $app->make(WidgetRegistry::class),
                $app->make(WidgetVisibilityService::class),
                $app->make(WidgetDataService::class)
            );
        });

        $this->app->singleton(WidgetManager::class, function ($app) {
            return new WidgetManager(
                $app->make(WidgetRegistry::class),
                $app->make(WidgetVisibilityService::class),
                $app->make(WidgetDataService::class),
                $app->make(WidgetResolver::class)
            );
        });
    }

    public function boot(): void
    {
        $this->loadHelpers();
    }

    protected function loadHelpers(): void
    {
        $helperPath = app_path('Helpers/WidgetHelper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }
}
