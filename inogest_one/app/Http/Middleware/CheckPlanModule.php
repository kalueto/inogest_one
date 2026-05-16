<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanModule
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $module  Nome do módulo a verificar (ex: 'production_control')
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();
        
        // Super Admin tem acesso a tudo
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }
        
        // Verifica se a empresa do usuário tem o módulo
        if ($user && $user->company && plan_has_module($user->company, $module)) {
            return $next($request);
        }
        
        // Redireciona para dashboard com mensagem de upgrade
        return redirect()
            ->route('dashboard')
            ->with('error', 'Este recurso não está disponível no seu plano atual. Faça upgrade para acessar.');
    }
}
