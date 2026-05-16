<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Se o utilizador estiver logado, identificamos o seu Tenant
        if (auth()->check()) {
            $tenantId = auth()->user()->tenant_id;

            // 2. Injetamos o ID na sessão para o Trait 'BelongsToTenant' usar
            session(['tenant_id' => $tenantId]);
        }

        return $next($request);
    }
}