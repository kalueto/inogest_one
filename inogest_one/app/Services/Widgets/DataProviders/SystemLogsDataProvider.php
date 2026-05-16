<?php

namespace App\Services\Widgets\DataProviders;

use Illuminate\Support\Facades\Log;

class SystemLogsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $logFile = storage_path('logs/laravel.log');
        $logs = [];

        if (file_exists($logFile)) {
            $lines = array_slice(file($logFile), -10);
            $logs = array_map(fn($line) => trim($line), $lines);
        }

        return [
            'total_logs' => count($logs),
            'recent_logs' => array_slice($logs, 0, 5),
            'status' => 'monitoring',
        ];
    }
}
