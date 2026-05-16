<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

/**
 * RESOLVES COMPANY CONTEXT TRAIT — Inogest-One
 *
 * Helper para Controllers resolverem company_id corretamente
 * considerando Super Admin e contextos multi-tenant.
 *
 * Uso:
 * ```php
 * use ResolvesCompanyContext;
 * 
 * $companyId = $this->resolveCompanyId($request);
 * ```
 */
trait ResolvesCompanyContext
{
    /**
     * Resolve company_id com prioridade:
     * 1. Explicitamente fornecido no request (para Super Admin)
     * 2. Do container (injetado pelo middleware)
     * 3. Do usuário autenticado (para usuários normais)
     *
     * @param \Illuminate\Http\Request|null $request
     * @param bool $throwIfMissing Se true, lança exceção se não encontrar
     * @return string|null
     * @throws \RuntimeException
     */
    protected function resolveCompanyId($request = null, bool $throwIfMissing = true): ?string
    {
        $companyId = null;

        // 1. Do request (Super Admin pode enviar explicitamente)
        if ($request && $request->has('company_id')) {
            $companyId = $request->input('company_id');
        }

        // 2. Do container (injetado pelo TenantMiddleware)
        if (!$companyId && app()->bound('current_company_id')) {
            $companyId = app('current_company_id');
        }

        // 3. Do usuário autenticado
        if (!$companyId && Auth::check()) {
            $user = Auth::user();
            // Para usuários normais, pegamos o company_id direto do modelo
            if ($user->role !== 'super_admin') {
                $companyId = $user->company_id ?? null;
            }
        }

        // 4. Fallback para administradores sem empresa (Super Admins)
        if (!$companyId && Auth::check()) {
            $user = Auth::user();
            $isAdmin = in_array($user->role, ['super_admin', 'admin']);
            $hasNoCompany = empty($user->company_id);

            if ($isAdmin && $hasNoCompany) {
                // Tenta Eloquent primeiro
                $firstCompany = \App\Models\Company::first();
                $companyId = $firstCompany?->id;

                // Tenta DB direto como último recurso (evita falhas de Global Scopes ou Models)
                if (!$companyId) {
                    try {
                        $companyId = \Illuminate\Support\Facades\DB::table('companies')->whereNull('deleted_at')->value('id');
                    } catch (\Exception $e) {
                        \Log::warning('ResolvesCompanyContext: Falha ao consultar DB diretamente: ' . $e->getMessage());
                    }
                }

                if ($companyId) {
                    // Injetar no container para que o resto do request saiba qual empresa estamos a usar
                    app()->instance('current_company_id', (string) $companyId);
                }
            }
        }

        if (!$companyId && $throwIfMissing) {
            $errorInfo = [
                'user_id' => Auth::id(),
                'user_role' => Auth::check() ? Auth::user()->role : 'guest',
                'is_super_admin' => Auth::check() && Auth::user()->role === 'super_admin',
                'request_has_company_id' => $request ? $request->has('company_id') : false,
                'container_bound' => app()->bound('current_company_id'),
                'total_companies' => \App\Models\Company::count(),
            ];

            \Log::error('ResolvesCompanyContext: company_id não determinado', $errorInfo);

            throw new \RuntimeException(
                'Não foi possível determinar a Empresa (company_id). ' .
                'Super Admin deve selecionar uma empresa antes de prosseguir. ' .
                'Informação de Diagnóstico: ' . json_encode($errorInfo)
            );
        }

        return $companyId;
    }

    /**
     * Injeta company_id no container para uso pelos traits BelongsToCompany
     *
     * @param string $companyId
     * @return void
     */
    protected function setCompanyContext(string $companyId): void
    {
        app()->instance('current_company_id', $companyId);
    }

    /**
     * Verifica se o usuário atual é Super Admin
     *
     * @return bool
     */
    protected function isSuperAdmin(): bool
    {
        return Auth::check() 
            && method_exists(Auth::user(), 'isSuperAdmin') 
            && Auth::user()->isSuperAdmin();
    }
}
