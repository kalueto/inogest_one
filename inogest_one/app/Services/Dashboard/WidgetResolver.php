<?php

namespace App\Services\Dashboard;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * WIDGET RESOLVER — Inogest-One
 * 
 * Responsável por validar se um widget pode ser exibido.
 * Verifica módulos activos e permissões.
 */
class WidgetResolver
{
    /**
     * Verifica se o utilizador pode visualizar o widget.
     */
    public function canView(string $widget, ?User $user = null): bool
    {
        $user = $user ?? Auth::user();
        if (!$user) return false;

        // Super Admin Platform tem acesso a tudo
        if ($user->role === 'super_admin') return true;

        // 1. Verificar Gating de Módulo
        $requiredModule = config("dashboards.widget_modules.{$widget}");
        if ($requiredModule && !plan_has_module($user->company, $requiredModule)) {
            return false;
        }

        // 2. Verificar Permissões (Opcional, se houver mapeamento específico)
        // Aqui poderíamos adicionar lógica para verificar $user->hasPermissionTo(...)

        return true;
    }

    /**
     * Filtra uma lista de widgets removendo os que não são permitidos.
     */
    public function filterAllowed(array $widgets, ?User $user = null): array
    {
        return array_filter($widgets, fn($w) => $this->canView($w, $user));
    }
}
