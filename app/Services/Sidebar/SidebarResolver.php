<?php

namespace App\Services\Sidebar;

use App\Models\User;
use App\Models\Tenant;

/**
 * SIDEBAR RESOLVER
 * 
 * Resolve contexto operacional:
 * - Badges dinâmicos
 * - Contadores
 * - Alertas
 * - Status operacional
 */
class SidebarResolver
{
    protected User $user;
    protected Tenant $tenant;

    public function __construct(User $user, Tenant $tenant)
    {
        $this->user = $user;
        $this->tenant = $tenant;
    }

    /**
     * Resolver badges para sidebar
     */
    public function resolveBadges(): array
    {
        $badges = [];

        // Requisições pendentes
        $badges['requisitions'] = $this->getPendingRequisitions();

        // Facturas não processadas
        $badges['invoices'] = $this->getUnprocessedInvoices();

        // Perdas não registadas
        $badges['losses'] = $this->getUnregisteredLosses();

        // Alertas de stock
        $badges['stock_alerts'] = $this->getStockAlerts();

        // Requisições de compra pendentes
        $badges['purchase_requests'] = $this->getPendingPurchaseRequests();

        return array_filter($badges);
    }

    /**
     * Contar requisições pendentes
     */
    protected function getPendingRequisitions(): ?array
    {
        if (!$this->user->can('view_requisitions')) {
            return null;
        }

        $count = $this->tenant->internalRequests()
            ->where('status', 'PENDENTE')
            ->count();

        if ($count === 0) {
            return null;
        }

        return [
            'key' => 'requisitions',
            'count' => $count,
            'type' => 'warning',
            'label' => "Requisições pendentes",
        ];
    }

    /**
     * Contar facturas não processadas
     */
    protected function getUnprocessedInvoices(): ?array
    {
        if (!$this->user->can('view_invoices')) {
            return null;
        }

        $count = $this->tenant->invoices()
            ->where('status', 'received')
            ->count();

        if ($count === 0) {
            return null;
        }

        return [
            'key' => 'invoices',
            'count' => $count,
            'type' => 'info',
            'label' => "Facturas a processar",
        ];
    }

    /**
     * Contar perdas não registadas
     */
    protected function getUnregisteredLosses(): ?array
    {
        if (!$this->user->can('view_losses')) {
            return null;
        }

        $count = $this->tenant->lossControls()
            ->where('status', 'pending')
            ->count();

        if ($count === 0) {
            return null;
        }

        return [
            'key' => 'losses',
            'count' => $count,
            'type' => 'danger',
            'label' => "Perdas pendentes",
        ];
    }

    /**
     * Contar alertas de stock
     */
    protected function getStockAlerts(): ?array
    {
        if (!$this->user->can('view_stock')) {
            return null;
        }

        $count = $this->tenant->products()
            ->whereRaw('(SELECT SUM(quantity) FROM stock_levels WHERE product_id = products.id) < stock_min')
            ->count();

        if ($count === 0) {
            return null;
        }

        return [
            'key' => 'stock_alerts',
            'count' => $count,
            'type' => 'danger',
            'label' => "Produtos com stock baixo",
        ];
    }

    /**
     * Contar requisições de compra pendentes
     */
    protected function getPendingPurchaseRequests(): ?array
    {
        if (!$this->user->can('view_purchase_requests')) {
            return null;
        }

        $count = $this->tenant->purchaseRequests()
            ->where('status', 'pending')
            ->count();

        if ($count === 0) {
            return null;
        }

        return [
            'key' => 'purchase_requests',
            'count' => $count,
            'type' => 'warning',
            'label' => "Requisições de compra pendentes",
        ];
    }

    /**
     * Resolver contexto operacional
     */
    public function resolveContext(): array
    {
        return [
            'tenant' => [
                'id' => $this->tenant->id,
                'name' => $this->tenant->name,
                'plan' => $this->tenant->plan,
            ],
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'role' => $this->user->role?->name,
                'profile' => $this->user->operationalProfile?->name,
            ],
            'enabled_modules' => $this->tenant->enabled_modules ?? [],
            'badges' => $this->resolveBadges(),
        ];
    }
}
