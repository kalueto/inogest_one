<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\PurchaseOrder;

class PendingPurchasesDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $pending = PurchaseOrder::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->with('supplier', 'items')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $orders = $pending->map(fn($order) => [
            'id' => $order->id,
            'supplier' => $order->supplier?->name,
            'items_count' => $order->items?->count() ?? 0,
            'total_value' => $this->formatCurrency($order->total_value ?? 0),
            'created_at' => $order->created_at->format('d/m/Y'),
        ])->toArray();

        return [
            'total_pending' => PurchaseOrder::where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->count(),
            'orders' => $orders,
        ];
    }
}
