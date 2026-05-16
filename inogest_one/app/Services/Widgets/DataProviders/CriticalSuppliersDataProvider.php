<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Supplier;

class CriticalSuppliersDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $critical = Supplier::where('tenant_id', $tenantId)
            ->where(function ($query) {
                $query->where('status', 'delayed')
                    ->orWhere('status', 'problematic')
                    ->orWhere('rating', '<', 3);
            })
            ->limit(5)
            ->get();

        $suppliers = $critical->map(fn($supplier) => [
            'name' => $supplier->name,
            'status' => $supplier->status,
            'rating' => $supplier->rating ?? 0,
            'last_delivery' => $supplier->last_delivery_date?->format('d/m/Y'),
        ])->toArray();

        return [
            'total_critical' => count($suppliers),
            'suppliers' => $suppliers,
        ];
    }
}
