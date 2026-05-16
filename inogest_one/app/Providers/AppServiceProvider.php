<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\Workflow\AutomationManager::class);
        $this->app->singleton(\App\Services\Workflow\WorkflowEngine::class);
        $this->app->singleton(\App\Services\Workflow\WorkflowRuntime::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compatibilidade de comprimento de string para índices no MySQL/PostgreSQL
        Schema::defaultStringLength(191);

        /**
         * O company_id é injetado globalmente pelo TenantMiddleware.
         * Não usamos singleton aqui para evitar recursão infinita no bootstrapping do Container.
         */
    }
}