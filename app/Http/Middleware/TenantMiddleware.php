<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * TENANT MIDDLEWARE — Inogest-One
 *
 * Responsabilidades (por ordem de execução):
 * 1. Verifica se o utilizador autenticado tem empresa associada
 * 2. Bloqueia acesso se a empresa estiver suspensa
 * 3. Injeta o company_id no container da aplicação
 *    via App::instance('current_company_id', ...)
 * 4. Passa o request para o próximo middleware
 *
 * Usado em: routes/web.php — grupo middleware ['auth', 'tenant']
 */
class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Usar a Facade Auth:: em vez do helper auth() para maior estabilidade
        if (Auth::check()) {
            $user = Auth::user();

            // Se for super admin e o company_id estiver vazio na sessão, forçar refresh para apanhar alterações recentes do DB
            if ($user->isSuperAdmin() && empty($user->company_id)) {
                $user->refresh();
            }

            // Segurança: o utilizador deve ter empresa associada (excepto Super Admin)
            if (empty($user->company_id) && !$user->isSuperAdmin()) {
                Auth::logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'A sua conta não está associada a nenhuma empresa.']);
            }

            // Resolução de company_id com prioridade:
            // 1. Sessão (para Super Admin)
            // 2. Usuário (para usuários normais)
            $companyId = null;
            
            if ($user->isSuperAdmin()) {
                // Super Admin: usar sessão se existir
                $companyId = session('selected_company_id');
            } else {
                // Usuário normal: usar company_id do usuário
                $companyId = $user->company_id;
            }

            // Injetar o company_id no container da app como uma instância simples (string)
            // Super Admin pode não ter company_id, então só injetamos se existir
            if (!empty($companyId)) {
                app()->instance('current_company_id', (string) $companyId);
            }

            // Carregar e partilhar a empresa na view para acesso fácil via $currentCompany
            if ($companyId) {
                $company = \App\Models\Company::find($companyId);
                if ($company) {
                    view()->share('currentCompany', $company);

                    // Verificar suspensão
                    if ($company->status === 'suspended') {
                        Auth::logout();
                        return redirect()->route('login')
                            ->withErrors(['email' => 'A conta da sua empresa foi suspensa.']);
                    }
                }
            }
        }

        return $next($request);
    }
}
