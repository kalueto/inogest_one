<?php

namespace App\Services;

use App\Models\OperationalProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * OPERATIONAL PROFILE SERVICE — Inogest-One
 *
 * Serviço central para resolver e consultar o perfil operacional
 * do utilizador autenticado. Fornece acesso à configuração
 * de dashboard, widgets, sidebar e KPIs.
 *
 * Lógica de resolução:
 * 1. Se o user tem operational_profile_id → usa esse perfil
 * 2. Se não → mapeia o role do user ao fallback em config
 * 3. Se nenhum match → usa o default
 *
 * Uso:
 *   $service = app(OperationalProfileService::class);
 *   $dashboard = $service->dashboard();
 *   $widgets = $service->widgets();
 */
class OperationalProfileService
{
    /**
     * Cache interno para evitar múltiplas queries por request.
     */
    private ?OperationalProfile $cachedProfile = null;
    private ?array $cachedConfig = null;
    private ?User $cachedUser = null;

    /**
     * Retorna o OperationalProfile do utilizador autenticado.
     * Se não tiver perfil atribuído, retorna null (mas config() ainda funciona via fallback).
     */
    public function current(): ?OperationalProfile
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        // Cache por request
        if ($this->cachedProfile !== null && $this->cachedUser?->id === $user->id) {
            return $this->cachedProfile;
        }

        $this->cachedUser = $user;
        $this->cachedProfile = $this->resolveForUser($user);
        $this->cachedConfig = null; // Resetar cache de config

        return $this->cachedProfile;
    }

    /**
     * Retorna a configuração operacional completa ou uma chave específica.
     * Funciona mesmo sem perfil atribuído (usa fallback por role).
     */
    public function config(?string $key = null): mixed
    {
        if ($this->cachedConfig === null) {
            $profile = $this->current();

            if ($profile) {
                $this->cachedConfig = $profile->getConfig();
            } else {
                // Fallback: mapear role do user para config
                $this->cachedConfig = $this->resolveFallbackConfig();
            }
        }

        if ($key) {
            return $this->cachedConfig[$key] ?? null;
        }

        return $this->cachedConfig;
    }

    /**
     * Lista de widgets para o perfil actual.
     */
    public function widgets(): array
    {
        return $this->config('widgets') ?? [];
    }

    /**
     * Grupo de sidebar para o perfil actual.
     */
    public function sidebar(): string
    {
        return $this->config('sidebar_group') ?? 'default';
    }

    /**
     * Tipo de dashboard para o perfil actual.
     */
    public function dashboard(): string
    {
        $profile = $this->current();

        // Se o modelo tem dashboard_type definido, priorizar
        if ($profile && $profile->dashboard_type !== 'default') {
            return $profile->dashboard_type;
        }

        return $this->config('dashboard') ?? 'default';
    }

    /**
     * Módulos prioritários para o perfil actual.
     */
    public function allowedModules(): array
    {
        return $this->config('priority_modules') ?? [];
    }

    /**
     * KPIs relevantes para o perfil actual.
     */
    public function kpis(): array
    {
        return $this->config('kpis') ?? [];
    }

    /**
     * Resolve o OperationalProfile para um utilizador específico.
     */
    public function resolveForUser(User $user): ?OperationalProfile
    {
        // 1. Perfil explícito (Atribuição Primária ou Legado)
        if ($user->hasOperationalProfile()) {
            $profile = $user->getPrimaryOperationalProfile() ?? $user->operationalProfile;

            if ($profile) {
                return $profile;
            }

            // Profile ID existia mas o profile foi eliminado (soft delete ou hard)
            Log::warning('OperationalProfileService: Profile ID existente mas não encontrado', [
                'user_id' => $user->id,
                'operational_profile_id' => $user->operational_profile_id,
            ]);
        }

        // 2. Tentar encontrar perfil na DB pelo slug do fallback
        $fallbackSlug = $this->roleFallbackSlug($user->role);

        if ($fallbackSlug) {
            return OperationalProfile::findBySlug($fallbackSlug);
        }

        return null;
    }

    /**
     * Resolve a configuração de fallback baseada no role do user.
     */
    private function resolveFallbackConfig(): array
    {
        $user = Auth::user();

        if (!$user) {
            return config('operational_profiles.default', []);
        }

        $fallbackSlug = $this->roleFallbackSlug($user->role);

        if ($fallbackSlug) {
            $config = config("operational_profiles.profiles.{$fallbackSlug}", []);
            if (!empty($config)) {
                return $config;
            }
        }

        return config('operational_profiles.default', []);
    }

    /**
     * Mapeia um role para o slug de perfil operacional padrão.
     */
    private function roleFallbackSlug(?string $role): ?string
    {
        if (!$role) {
            return null;
        }

        return config("operational_profiles.role_fallback.{$role}");
    }
}
