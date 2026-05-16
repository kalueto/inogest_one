<?php

namespace App\Services;

use App\Models\Movement;
use App\Models\VitrineInventory;
use App\Models\AreaInventory;
use App\Models\Lot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function generateInventoryReport(string $companyId, ?string $areaId = null): array
    {
        $economato = $this->getEconomatoInventory($companyId);
        $areas = $this->getAreaInventories($companyId, $areaId);
        $vitrine = $this->getVitrineInventories($companyId, $areaId);

        return [
            'generated_at' => now()->toIso8601String(),
            'company_id' => $companyId,
            'area_id' => $areaId,
            'summary' => [
                'economato_items' => $economato->count(),
                'economato_value' => $economato->sum('total_value'),
                'area_items' => $areas->count(),
                'area_value' => $areas->sum('total_value'),
                'vitrine_items' => $vitrine->count(),
                'vitrine_value' => $vitrine->sum('total_value'),
                'total_value' => $economato->sum('total_value') +
                                $areas->sum('total_value') +
                                $vitrine->sum('total_value'),
            ],
            'economato' => $economato->toArray(),
            'areas' => $areas->toArray(),
            'vitrine' => $vitrine->toArray(),
        ];
    }

    private function getEconomatoInventory(string $companyId): Collection
    {
        return Lot::where('company_id', $companyId)
            ->with(['product:id,name,unit'])
            ->get()
            ->map(fn($lot) => [
                'product_name' => $lot->product->name ?? 'N/A',
                'quantity' => $lot->current_quantity,
                'unit' => $lot->product->unit ?? 'un',
                'unit_cost' => $lot->unit_cost,
                'total_value' => $lot->current_quantity * $lot->unit_cost,
                'expiry_date' => $lot->expiration_date?->format('Y-m-d'),
            ]);
    }

    private function getAreaInventories(string $companyId, ?string $areaId): Collection
    {
        return AreaInventory::where('company_id', $companyId)
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->with(['product:id,name', 'area:id,name'])
            ->get()
            ->map(fn($item) => [
                'area_name' => $item->area->name ?? 'N/A',
                'product_name' => $item->product->name ?? 'N/A',
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'average_cost' => $item->average_cost,
                'total_value' => $item->quantity * $item->average_cost,
            ]);
    }

    private function getVitrineInventories(string $companyId, ?string $areaId): Collection
    {
        return VitrineInventory::where('company_id', $companyId)
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->with(['product:id,name', 'area:id,name'])
            ->get()
            ->map(fn($item) => [
                'area_name' => $item->area->name ?? 'N/A',
                'product_name' => $item->product->name ?? 'N/A',
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'average_cost' => $item->average_cost,
                'sale_price' => $item->sale_price,
                'total_value' => $item->quantity * $item->average_cost,
                'sales_count' => $item->sales_count,
            ]);
    }

    public function generateMovementsReport(
        string $companyId,
        Carbon $startDate,
        Carbon $endDate,
        ?string $type = null
    ): array {
        $movements = Movement::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($type, fn($q) => $q->where('type', $type))
            ->with(['product:id,name', 'user:id,name'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($movement) => [
                'date' => $movement->created_at->format('Y-m-d H:i:s'),
                'type' => $movement->type,
                'product_name' => $movement->product->name ?? 'N/A',
                'quantity' => $movement->quantity,
                'unit' => $movement->unit,
                'reference' => $movement->reference,
                'user_name' => $movement->user->name ?? 'N/A',
            ]);

        return [
            'generated_at' => now()->toIso8601String(),
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'summary' => [
                'total_movements' => $movements->count(),
                'entries' => $movements->where('type', 'entry')->count(),
                'exits' => $movements->where('type', 'exit')->count(),
                'adjustments' => $movements->where('type', 'adjustment')->count(),
            ],
            'movements' => $movements->toArray(),
        ];
    }

    public function generateSalesReport(
        string $companyId,
        Carbon $startDate,
        Carbon $endDate,
        ?string $areaId = null
    ): array {
        $sales = VitrineInventory::where('company_id', $companyId)
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->where('sales_count', '>', 0)
            ->whereBetween('last_sale_at', [$startDate, $endDate])
            ->with(['product:id,name', 'area:id,name'])
            ->get();

        $totalRevenue = $sales->sum('total_sales_amount');
        $totalCost = $sales->sum(fn($item) => $item->sales_count * $item->average_cost);
        $grossProfit = $totalRevenue - $totalCost;

        return [
            'generated_at' => now()->toIso8601String(),
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'summary' => [
                'total_sales' => $sales->sum('sales_count'),
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProfit,
                'profit_margin' => $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0,
            ],
            'by_product' => $sales->map(fn($item) => [
                'area_name' => $item->area->name ?? 'N/A',
                'product_name' => $item->product->name ?? 'N/A',
                'sales_count' => $item->sales_count,
                'sale_price' => $item->sale_price,
                'average_cost' => $item->average_cost,
                'revenue' => $item->total_sales_amount,
                'cost' => $item->sales_count * $item->average_cost,
                'profit' => $item->total_sales_amount - ($item->sales_count * $item->average_cost),
            ])->toArray(),
        ];
    }

    public function generateLowStockReport(string $companyId, float $threshold = 10): array
    {
        $economato = Lot::where('company_id', $companyId)
            ->where('current_quantity', '<=', $threshold)
            ->with(['product:id,name,unit'])
            ->get()
            ->map(fn($lot) => [
                'location' => 'Economato',
                'product_name' => $lot->product->name ?? 'N/A',
                'quantity' => $lot->current_quantity,
                'unit' => $lot->product->unit ?? 'un',
                'status' => $lot->current_quantity <= 5 ? 'critical' : 'low',
            ]);

        $areas = AreaInventory::where('company_id', $companyId)
            ->where('quantity', '<=', $threshold)
            ->with(['product:id,name', 'area:id,name'])
            ->get()
            ->map(fn($item) => [
                'location' => $item->area->name ?? 'N/A',
                'product_name' => $item->product->name ?? 'N/A',
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'status' => $item->quantity <= 5 ? 'critical' : 'low',
            ]);

        $vitrine = VitrineInventory::where('company_id', $companyId)
            ->where('quantity', '<=', 5)
            ->with(['product:id,name', 'area:id,name'])
            ->get()
            ->map(fn($item) => [
                'location' => 'Vitrine - ' . ($item->area->name ?? 'N/A'),
                'product_name' => $item->product->name ?? 'N/A',
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'status' => $item->quantity <= 2 ? 'critical' : 'low',
            ]);

        $allItems = $economato->concat($areas)->concat($vitrine);

        return [
            'generated_at' => now()->toIso8601String(),
            'threshold' => $threshold,
            'summary' => [
                'total_items' => $allItems->count(),
                'critical' => $allItems->where('status', 'critical')->count(),
                'low' => $allItems->where('status', 'low')->count(),
            ],
            'items' => $allItems->toArray(),
        ];
    }
}
