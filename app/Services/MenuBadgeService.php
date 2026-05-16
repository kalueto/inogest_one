<?php

namespace App\Services;

use App\Models\PurchaseRequest;
use App\Models\PurchasePlan;
use App\Models\InternalRequest;
use Illuminate\Support\Facades\Cache;

class MenuBadgeService
{
    public static function getBadges(string $companyId): array
    {
        return Cache::remember("menu_badges:{$companyId}", 60, function () use ($companyId) {
            return [
                'purchase_requests_pending' => PurchaseRequest::where('company_id', $companyId)
                    ->where('status', 'pendente')
                    ->count(),
                'purchase_plans_pending' => PurchasePlan::where('company_id', $companyId)
                    ->where('status', 'pendente')
                    ->count(),
                'internal_requests_pending' => InternalRequest::where('company_id', $companyId)
                    ->where('status', 'pendente')
                    ->count(),
            ];
        });
    }

    public static function invalidateCache(string $companyId): void
    {
        Cache::forget("menu_badges:{$companyId}");
    }
}
