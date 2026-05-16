<?php

namespace App\Http\Middleware;

use App\Services\OperationalProfileService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * OPERATIONAL PROFILE MIDDLEWARE — Inogest-One
 *
 * Executa APÓS TenantMiddleware.
 * Responsabilidades:
 * 1. Resolver o perfil operacional do utilizador autenticado
 * 2. Carregar a configuração operacional
 * 3. Partilhar dados globalmente com todas as views Blade
 * 4. Bind no container para acesso via helpers globais
 *
 * Dados partilhados nas views:
 *   - $operationalProfile → Model OperationalProfile (ou null)
 *   - $opConfig           → Array de configuração do perfil
 *   - $opDashboard        → String com o tipo de dashboard
 *   - $opSidebarGroup     → String com o grupo de sidebar
 */
class OperationalProfileMiddleware
{
    public function __construct(
        protected OperationalProfileService $profileService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $profile = $this->profileService->current();
            $config  = $this->profileService->config();

            // Partilhar globalmente com Blade
            View::share('operationalProfile', $profile);
            View::share('opConfig', $config);
            View::share('opDashboard', $this->profileService->dashboard());
            View::share('opSidebarGroup', $this->profileService->sidebar());
            View::share('opWidgets', $this->profileService->widgets());
            View::share('opKpis', $this->profileService->kpis());
            View::share('opModules', $this->profileService->allowedModules());

            // Bind no container para acesso via helpers
            app()->instance('operational_profile', $profile);
            app()->instance('operational_profile_config', $config);
        }

        return $next($request);
    }
}
