<?php

namespace App\Services\AI\Copilot;

class AIContextResolver
{
    /**
     * Resolve o contexto operacional completo do utilizador para a IA.
     */
    public function getOperationalProfileContext($user): array
    {
        $profile = $user->getPrimaryOperationalProfile();
        $area = $user->getCurrentOperationalArea();
        
        if (!$profile) {
            return [];
        }
        
        return [
            'profile' => [
                'slug' => $profile->slug,
                'name' => $profile->name,
                'icon' => $profile->icon,
                'color' => $profile->color,
            ],
            'area' => $area ? [
                'slug' => $area->slug,
                'name' => $area->name,
                'type' => $area->type,
            ] : null,
            'dashboard_kpis' => $user->getKPIs(),
            'menu_items' => $user->getMenuItems(),
        ];
    }
}
