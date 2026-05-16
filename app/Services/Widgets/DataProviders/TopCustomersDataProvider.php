<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class TopCustomersDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $topCustomers = Sale::where('tenant_id', $tenantId)
            ->select('customer_id', DB::raw('SUM(total_amount) as total_spent'))
            ->groupBy('customer_id')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->with('customer')
            ->get();

        $customers = $topCustomers->map(fn($sale) => [
            'name' => $sale->customer?->name,
            'total_spent' => $this->formatCurrency($sale->total_spent),
        ])->toArray();

        return [
            'total_customers' => count($customers),
            'customers' => $customers,
        ];
    }
}
