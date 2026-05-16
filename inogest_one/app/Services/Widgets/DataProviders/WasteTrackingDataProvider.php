<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Loss;
use Illuminate\Support\Facades\DB;

class WasteTrackingDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);
        $today = now()->toDateString();

        $waste = Loss::where('tenant_id', $tenantId)
            ->whereDate('created_at', $today)
            ->select(
                DB::raw('COUNT(*) as total_losses'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(estimated_value) as total_value')
            )
            ->first();

        $byReason = Loss::where('tenant_id', $tenantId)
            ->whereDate('created_at', $today)
            ->select('reason', DB::raw('COUNT(*) as count'))
            ->groupBy('reason')
            ->limit(3)
            ->get()
            ->toArray();

        return [
            'total_losses' => $waste?->total_losses ?? 0,
            'total_quantity' => $waste?->total_quantity ?? 0,
            'total_value' => $this->formatCurrency($waste?->total_value ?? 0),
            'by_reason' => $byReason,
        ];
    }
}
