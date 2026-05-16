<?php

namespace App\Services\Sidebar;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * SIDEBAR VISIBILITY SERVICE — Inogest-One
 * 
 * Filtra itens da sidebar baseado em:
 * 1. Planos e Módulos (Module Gating)
 * 2. Roles e Permissões (RBAC)
 * 3. Perfil Operacional (Operational Profile)
 */
class SidebarVisibilityService
{
    /**
     * Verifica se um grupo ou item deve estar visível.
     */
    public function isVisible(array $config, ?User $user = null): bool
    {
        $user = $user ?? Auth::user();
        if (!$user) return false;

        // Super Admin Platform vê quase tudo, excepto se o grupo/item for restrito
        // (No entanto, para super admin mostramos tudo do grupo 'platform')

        // 1. Verificar Roles
        if (isset($config['roles']) && !empty($config['roles'])) {
            if (!in_array($user->role, $config['roles'])) {
                return false;
            }
        }

        // 2. Verificar Módulos (Plan-based)
        if (isset($config['module']) && $config['module']) {
            if (!plan_has_module($user->company, $config['module'])) {
                return false;
            }
        }

        // 3. Verificar Perfil Operacional (Filtro de Inclusão/Exclusão)
        $profileSlug = $user->operationalProfileSlug();
        if ($profileSlug) {
            $profileConfig = config("sidebar.profile_visibility.{$profileSlug}");
            
            // Se o perfil tem grupos restritos
            if (isset($profileConfig['groups']) && isset($config['group_key'])) {
                if (!in_array($config['group_key'], $profileConfig['groups'])) {
                    return false;
                }
            }

            // Se o item específico está na lista de exclusão do perfil
            if (isset($profileConfig['exclude_items']) && isset($config['item_key'])) {
                if (in_array($config['item_key'], $profileConfig['exclude_items'])) {
                    return false;
                }
            }
        }

        return true;
    }
}
