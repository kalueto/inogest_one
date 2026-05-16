<?php

namespace App\Helpers;

use App\Models\Company;

class PlanHelper
{
    public static function hasModule(Company $company, string $module): bool
    {
        $plan = strtolower($company->plan ?? $company->plan_name ?? 'free');

        // Enterprise tem acesso a absolutamente tudo
        if ($plan === 'enterprise') {
            return true;
        }

        // Mapa de aliases: suporta nomes SaaS e nomes angolares em simultâneo
        $aliases = [
            'free'    => 'cobre',
            'basic'   => 'prata',
            'premium' => 'ouro',
            // platina é mapeado para si mesmo
        ];

        $normalizedPlan = $aliases[$plan] ?? $plan;

        // Planos e seus módulos (usando nomes canónicos)
        $planModules = [
            'cobre'   => ['stock', 'invoices', 'suppliers', 'movements'],
            'prata'   => ['stock', 'invoices', 'suppliers', 'movements', 'purchase_plans', 'area_inventory'],
            'ouro'    => ['stock', 'invoices', 'suppliers', 'movements', 'purchase_plans', 'area_inventory', 'production_control', 'vitrine_inventory', 'automation'],
            'platina' => ['stock', 'invoices', 'suppliers', 'movements', 'purchase_plans', 'area_inventory', 'production_control', 'vitrine_inventory', 'sales_mirror', 'advanced_reports', 'backup_recovery', 'automation'],
        ];

        return in_array($module, $planModules[$normalizedPlan] ?? []);
    }
}
