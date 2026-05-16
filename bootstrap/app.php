<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ✅ Excluir logout da proteção CSRF para evitar erro 419 ao deslogar com sessão expirada
        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);

        // ✅ Isolamento multi-tenant: injeta company_id e valida empresa em cada pedido
        $middleware->append(\App\Http\Middleware\TenantMiddleware::class);
        
        // ✅ Contexto Operacional: injeta contexto visual (dashboard/sidebar) baseado no perfil do user
        $middleware->append(\App\Http\Middleware\OperationalContextMiddleware::class);

        $middleware->alias([
            'tenant' => \App\Http\Middleware\TenantMiddleware::class,
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'op_profile' => \App\Http\Middleware\OperationalContextMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Redirecionar para a home se houver erro 419 no logout (caso o token expire)
        $exceptions->respond(function ($response, $e, $request) {
            if ($response instanceof \Illuminate\Http\Response && $response->getStatusCode() === 419) {
                return redirect()->route('login');
            }
            return $response;
        });
    })->create();