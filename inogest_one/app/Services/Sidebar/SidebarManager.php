<?php

namespace App\Services\Sidebar;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * SIDEBAR MANAGER
 * 
 * Motor central que resolve a sidebar dinâmica baseada em:
 * - Tenant actual
 * - Plano activo
 * - Role do utilizador
 * - Permissões
 * - Perfil operacional
 * - Módulos activos
 */
class SidebarManager
{
    protected User $user;
    protected Tenant $tenant;
    protected array $config;
    protected array $resolvedSidebar = [];

    public function __construct()
    {
        $this->config = config('sidebar');
    }

    /**
     * Resolver sidebar para utilizador actual
     */
    public function resolve(User $user, Tenant $tenant): array
    {
        $this->user = $user;
        $this->tenant = $tenant;

        // Tentar cache primeiro
        $cacheKey = "sidebar:{$tenant->id}:{$user->id}";
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Construir sidebar
        $sidebar = $this->buildSidebar();

        // Cache por 1 hora
        Cache::put($cacheKey, $sidebar, 3600);

        return $sidebar;
    }

    /**
     * Construir sidebar completa
     */
    protected function buildSidebar(): array
    {
        $sidebar = [];

        // 1. Dashboard (sempre visível)
        $sidebar['dashboard'] = $this->resolveDashboard();

        // 2. Processar grupos
        foreach ($this->config as $key => $item) {
            if ($key === 'dashboard') continue;

            if (isset($item['items'])) {
                // É um grupo
                $group = $this->resolveGroup($key, $item);
                if (!empty($group['items'])) {
                    $sidebar[$key] = $group;
                }
            }
        }

        return $sidebar;
    }

    /**
     * Resolver dashboard
     */
    protected function resolveDashboard(): array
    {
        return [
            'label' => $this->config['dashboard']['label'],
            'icon' => $this->config['dashboard']['icon'],
            'route' => $this->config['dashboard']['route'],
            'active' => request()->routeIs('dashboard'),
        ];
    }

    /**
     * Resolver grupo de menu
     */
    protected function resolveGroup(string $key, array $group): array
    {
        $items = [];

        foreach ($group['items'] as $itemKey => $item) {
            if ($this->isItemVisible($item)) {
                $items[$itemKey] = $this->resolveItem($item);
            }
        }

        if (empty($items)) {
            return [];
        }

        return [
            'label' => $group['label'],
            'icon' => $group['icon'],
            'order' => $group['order'] ?? 999,
            'items' => $items,
        ];
    }

    /**
     * Resolver item individual
     */
    protected function resolveItem(array $item): array
    {
        return [
            'label' => $item['label'],
            'icon' => $item['icon'],
            'route' => $item['route'],
            'active' => request()->routeIs($item['route']),
            'badge' => $item['badge'] ?? null,
        ];
    }

    /**
     * Verificar se item é visível
     */
    protected function isItemVisible(array $item): bool
    {
        // 1. Verificar módulo
        if ($item['module'] && !$this->isModuleEnabled($item['module'])) {
            return false;
        }

        // 2. Verificar role
        if (!empty($item['roles']) && !$this->userHasRole($item['roles'])) {
            return false;
        }

        // 3. Verificar permissões
        if (!empty($item['permissions']) && !$this->userHasPermissions($item['permissions'])) {
            return false;
        }

        // 4. Verificar perfil operacional
        if (!empty($item['profiles']) && !$this->userHasProfile($item['profiles'])) {
            return false;
        }

        return true;
    }

    /**
     * Verificar se módulo está activo
     */
    protected function isModuleEnabled(?string $module): bool
    {
        if (!$module) {
            return true;
        }

        // Verificar se módulo está activo no plano
        $enabledModules = $this->tenant->enabled_modules ?? [];
        
        return in_array($module, $enabledModules);
    }

    /**
     * Verificar se utilizador tem role
     */
    protected function userHasRole(array $roles): bool
    {
        $userRole = $this->user->role?->slug;
        
        return in_array($userRole, $roles);
    }

    /**
     * Verificar se utilizador tem permissões
     */
    protected function userHasPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->user->can($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Verificar se utilizador tem perfil operacional
     */
    protected function userHasProfile(array $profiles): bool
    {
        $userProfile = $this->user->operational_profile?->slug;
        
        return in_array($userProfile, $profiles);
    }

    /**
     * Invalidar cache da sidebar
     */
    public static function invalidateCache(User $user, Tenant $tenant): void
    {
        Cache::forget("sidebar:{$tenant->id}:{$user->id}");
    }

    /**
     * Invalidar cache para todo o tenant
     */
    public static function invalidateTenantCache(Tenant $tenant): void
    {
        // Invalidar para todos os utilizadores do tenant
        $users = $tenant->users()->pluck('id');
        
        foreach ($users as $userId) {
            Cache::forget("sidebar:{$tenant->id}:{$userId}");
        }
    }
}
