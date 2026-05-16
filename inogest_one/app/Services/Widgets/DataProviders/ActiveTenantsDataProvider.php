<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Tenant;

class ActiveTenantsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $active = Tenant::where('status', 'active')->count();
        $inactive = Tenant::where('status', 'inactive')->count();
        $trial = Tenant::where('plan', 'trial')->count();

        return [
            'total_active' => $active,
            'total_inactive' => $inactive,
            'trial_tenants' => $trial,
            'total_tenants' => $active + $inactive,
        ];
    }
}
