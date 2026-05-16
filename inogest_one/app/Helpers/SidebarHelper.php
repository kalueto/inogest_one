<?php

use App\Services\Sidebar\SidebarManager;
use App\Services\Sidebar\SidebarResolver;
use Illuminate\Support\Facades\Auth;

/**
 * SIDEBAR HELPERS
 * 
 * Funções globais para acesso rápido à sidebar
 */

if (!function_exists('currentSidebar')) {
    /**
     * Obter sidebar do utilizador actual
     */
    function currentSidebar(): array
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return [];
        }

        $manager = new SidebarManager();
        return $manager->resolve($user, $tenant);
    }
}

if (!function_exists('sidebarGroups')) {
    /**
     * Obter grupos da sidebar
     */
    function sidebarGroups(): array
    {
        $sidebar = currentSidebar();
        
        return array_filter($sidebar, function ($item) {
            return isset($item['items']);
        });
    }
}

if (!function_exists('visibleSidebarItems')) {
    /**
     * Obter itens visíveis da sidebar
     */
    function visibleSidebarItems(): array
    {
        $sidebar = currentSidebar();
        $items = [];

        foreach ($sidebar as $group) {
            if (isset($group['items'])) {
                $items = array_merge($items, $group['items']);
            }
        }

        return $items;
    }
}

if (!function_exists('sidebarBadges')) {
    /**
     * Obter badges da sidebar
     */
    function sidebarBadges(): array
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return [];
        }

        $resolver = new SidebarResolver($user, $tenant);
        return $resolver->resolveBadges();
    }
}

if (!function_exists('sidebarContext')) {
    /**
     * Obter contexto operacional da sidebar
     */
    function sidebarContext(): array
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if (!$user || !$tenant) {
            return [];
        }

        $resolver = new SidebarResolver($user, $tenant);
        return $resolver->resolveContext();
    }
}

if (!function_exists('sidebarItemActive')) {
    /**
     * Verificar se item está activo
     */
    function sidebarItemActive(string $route): bool
    {
        return request()->routeIs($route);
    }
}

if (!function_exists('sidebarBreadcrumb')) {
    /**
     * Obter breadcrumb da rota actual
     */
    function sidebarBreadcrumb(): array
    {
        $sidebar = currentSidebar();
        $route = request()->route()?->getName();

        if (!$route) {
            return [];
        }

        return \App\Services\Sidebar\SidebarItemService::getBreadcrumb($sidebar, $route);
    }
}

if (!function_exists('invalidateSidebar')) {
    /**
     * Invalidar cache da sidebar
     */
    function invalidateSidebar(): void
    {
        $user = Auth::user();
        $tenant = Auth::user()?->tenant;

        if ($user && $tenant) {
            SidebarManager::invalidateCache($user, $tenant);
        }
    }
}

if (!function_exists('invalidateTenantSidebar')) {
    /**
     * Invalidar cache da sidebar para todo o tenant
     */
    function invalidateTenantSidebar(): void
    {
        $tenant = Auth::user()?->tenant;

        if ($tenant) {
            SidebarManager::invalidateTenantCache($tenant);
        }
    }
}
