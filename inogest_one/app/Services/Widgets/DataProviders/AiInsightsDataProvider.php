<?php

namespace App\Services\Widgets\DataProviders;

class AiInsightsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        return [
            'insights' => [
                [
                    'title' => 'Stock Optimization',
                    'description' => 'Consider increasing stock levels for high-demand items',
                    'confidence' => '92%',
                    'action' => 'Review stock levels',
                ],
                [
                    'title' => 'Supplier Performance',
                    'description' => 'Supplier ABC has improved delivery times by 15%',
                    'confidence' => '87%',
                    'action' => 'View details',
                ],
                [
                    'title' => 'Sales Trend',
                    'description' => 'Weekend sales trending up 23% compared to last month',
                    'confidence' => '95%',
                    'action' => 'View analytics',
                ],
            ],
            'total_insights' => 3,
        ];
    }
}
