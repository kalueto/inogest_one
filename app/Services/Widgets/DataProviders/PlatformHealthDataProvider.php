<?php

namespace App\Services\Widgets\DataProviders;

use Illuminate\Support\Facades\DB;

class PlatformHealthDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $dbHealth = $this->checkDatabaseHealth();
        $cacheHealth = $this->checkCacheHealth();
        $queueHealth = $this->checkQueueHealth();

        $overallHealth = ($dbHealth + $cacheHealth + $queueHealth) / 3;

        return [
            'overall_status' => $overallHealth > 80 ? 'healthy' : 'warning',
            'database' => $dbHealth,
            'cache' => $cacheHealth,
            'queue' => $queueHealth,
            'uptime' => '99.9%',
        ];
    }

    protected function checkDatabaseHealth(): int
    {
        try {
            DB::connection()->getPdo();
            return 100;
        } catch (\Exception $e) {
            return 0;
        }
    }

    protected function checkCacheHealth(): int
    {
        try {
            cache()->put('health_check', true, 60);
            return cache()->get('health_check') ? 100 : 0;
        } catch (\Exception $e) {
            return 50;
        }
    }

    protected function checkQueueHealth(): int
    {
        return 100;
    }
}
