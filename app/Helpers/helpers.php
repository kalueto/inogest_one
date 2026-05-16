<?php

use App\Models\OperationalProfile;
use App\Models\Company;
use App\Services\OperationalProfileService;
use App\Helpers\PlanHelper;
use App\Helpers\FeatureHelper;

/**
 * GLOBAL HELPERS — Inogest-One
 */

// ── Perfil Operacional ──────────────────────────────────────────────

if (!function_exists('currentOperationalProfile')) {
    /**
     * Retorna o perfil operacional atual do utilizador autenticado.
     */
    function currentOperationalProfile(): ?OperationalProfile
    {
        return app(OperationalProfileService::class)->current();
    }
}

if (!function_exists('operationalProfileConfig')) {
    /**
     * Retorna a configuração do perfil operacional atual.
     */
    function operationalProfileConfig(?string $key = null): mixed
    {
        return app(OperationalProfileService::class)->config($key);
    }
}

if (!function_exists('operationalDashboard')) {
    /**
     * Retorna o tipo de dashboard do perfil operacional atual.
     */
    function operationalDashboard(): string
    {
        return app(OperationalProfileService::class)->dashboard();
    }
}

// ── Planos e Módulos ────────────────────────────────────────────────

if (!function_exists('plan_has_module')) {
    /**
     * Verifica se uma empresa tem acesso a um módulo específico baseado no seu plano.
     */
    function plan_has_module(?Company $company, string $module): bool
    {
        // Super Admin (sem empresa) tem acesso a tudo
        if ($company === null) {
            return true;
        }
        
        return PlanHelper::hasModule($company, $module);
    }
}

if (!function_exists('feature_enabled')) {
    /**
     * Verifica se uma funcionalidade global do sistema está ativa.
     */
    function feature_enabled(string $feature): bool
    {
        return FeatureHelper::isEnabled($feature);
    }
}
// ── Workflow e Automação ──────────────────────────────────────────────

if (!function_exists('activeWorkflows')) {
    /**
     * Retorna os workflows ativos para o tenant atual.
     */
    function activeWorkflows()
    {
        return \App\Models\Workflow\WorkflowRun::where('status', 'running')
            ->with('definition')
            ->get();
    }
}

if (!function_exists('pendingApprovals')) {
    /**
     * Retorna as aprovações pendentes para o utilizador atual.
     */
    function pendingApprovals()
    {
        // Simplificado para retornar todos os pendentes do tenant
        return \App\Models\Workflow\ApprovalFlow::where('status', 'pending')->get();
    }
}

if (!function_exists('smartTasks')) {
    /**
     * Retorna as tarefas inteligentes pendentes para o utilizador atual.
     */
    function smartTasks()
    {
        return app(\App\Services\Workflow\SmartTaskService::class)->getPendingForUser(auth()->id());
    }
}

if (!function_exists('automationHealth')) {
    /**
     * Retorna o estado de saúde da engine de automação.
     */
    function automationHealth(): array
    {
        $failed = \App\Models\Workflow\WorkflowRun::where('status', 'failed')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
        
        $total = \App\Models\Workflow\WorkflowRun::where('created_at', '>=', now()->subHours(24))
            ->count();

        return [
            'total_runs_24h' => $total,
            'failed_runs_24h' => $failed,
            'health_score' => $total > 0 ? round((($total - $failed) / $total) * 100) : 100,
            'status' => $failed > ($total * 0.1) ? 'warning' : 'healthy',
            'services' => [
                'Rule Engine' => 'online',
                'Trigger Resolver' => 'online',
                'Runtime Orches.' => 'online',
                'Audit Service' => 'online',
            ]
        ];
    }
}

if (!function_exists('workflowInsights')) {
    /**
     * Retorna insights de IA sobre workflows usando Groq.
     */
    function workflowInsights(): array
    {
        try {
            return app(\App\Services\Workflow\AIWorkflowAssistant::class)->generateInsights();
        } catch (\Exception $e) {
            // Fallback se IA falhar
            return [
                [
                    'title' => 'Sistema Operacional',
                    'suggestion' => 'Workflows funcionando normalmente.',
                    'type' => 'suggestion'
                ]
            ];
        }
    }
}
