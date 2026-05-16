<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Area;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DepartmentPerformanceDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $departments = Area::where('tenant_id', $tenantId)
            ->select('id', 'name')
            ->get();

        $performance = $departments->map(function ($dept) use ($tenantId) {
            $sales = Sale::where('tenant_id', $tenantId)
                ->where('area_id', $dept->id)
                ->sum('total_amount');

            return [
                'name' => $dept->name,
                'revenue' => $this->formatCurrency($sales),
                'percentage' => 0,
            ];
        })->toArray();

        $totalRevenue = array_sum(array_map(fn($p) => floatval(str_replace(['AOA ', '.', ','], ['', '', '.'], $p['revenue'])), $performance));

        foreach ($performance as &$dept) {
            $deptRevenue = floatval(str_replace(['AOA ', '.', ','], ['', '', '.'], $dept['revenue']));
            $dept['percentage'] = $totalRevenue > 0 ? $this->formatPercentage(($deptRevenue / $totalRevenue) * 100) : '0%';
        }

        return [
            'total_departments' => count($performance),
            'departments' => $performance,
        ];
    }
}
