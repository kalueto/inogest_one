<?php

namespace App\Services;

use App\Models\Area;
use App\Models\AreaInventory;
use App\Models\Product;
use App\Models\PurchaseRequest;
use App\Models\VitrineInventory;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\InternalRequest;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    public function getOverviewMetrics(?string $companyId, ?string $areaId = null): array
    {
        $query = fn($model) => $model::when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId));

        return [
            'inventory' => [
                'economato_value' => $this->getEconomatoValue($companyId),
                'area_value' => $this->getAreaInventoryValue($companyId, $areaId),
                'vitrine_value' => $this->getVitrineInventoryValue($companyId, $areaId),
                'total_value' => $this->getTotalInventoryValue($companyId, $areaId),
                'low_stock_items' => $this->getLowStockCount($companyId, $areaId),
            ],
            'sales' => [
                'today' => $this->getSalesToday($companyId, $areaId),
                'week' => $this->getSalesWeek($companyId, $areaId),
                'month' => $this->getSalesMonth($companyId, $areaId),
                'top_products' => $this->getTopSellingProducts($companyId, $areaId, 5),
            ],
            'movements' => [
                'today_count' => $this->getMovementsToday($companyId),
                'pending_requests' => $this->getPendingRequestsCount($companyId),
            ],
        ];
    }

    private function getEconomatoValue(?string $companyId): float
    {
        return (float) Lot::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->selectRaw('SUM(current_quantity * unit_cost) as total')
            ->value('total') ?? 0;
    }

    private function getAreaInventoryValue(?string $companyId, ?string $areaId): float
    {
        return (float) AreaInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->selectRaw('SUM(quantity * average_cost) as total')
            ->value('total') ?? 0;
    }

    private function getVitrineInventoryValue(?string $companyId, ?string $areaId): float
    {
        return (float) VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->selectRaw('SUM(quantity * average_cost) as total')
            ->value('total') ?? 0;
    }

    public function getTotalInventoryValue(?string $companyId, ?string $areaId = null): float
    {
        return $this->getEconomatoValue($companyId) +
               $this->getAreaInventoryValue($companyId, $areaId) +
               $this->getVitrineInventoryValue($companyId, $areaId);
    }

    public function getTotalProducts(?string $companyId): int
    {
        return Product::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))->count();
    }

    public function getStockValueByCategory(?string $companyId): array
    {
        $categories = collect();

        $categories = $categories->concat(
            Lot::query()->when($companyId, fn($q) => $q->where('lots.company_id', $companyId))
                ->where('lots.current_quantity', '>', 0)
                ->join('products', 'lots.product_id', '=', 'products.id')
                ->selectRaw("COALESCE(products.category, 'Outros') as category, SUM(lots.current_quantity * lots.unit_cost) as total_value")
                ->groupBy('category')
                ->get()
                ->toArray()
        );

        $categories = $categories->concat(
            AreaInventory::query()->when($companyId, fn($q) => $q->where('area_inventories.company_id', $companyId))
                ->join('products', 'area_inventories.product_id', '=', 'products.id')
                ->selectRaw("COALESCE(products.category, 'Outros') as category, SUM(area_inventories.quantity * area_inventories.average_cost) as total_value")
                ->groupBy('category')
                ->get()
                ->toArray()
        );

        $categories = $categories->concat(
            VitrineInventory::query()->when($companyId, fn($q) => $q->where('vitrine_inventories.company_id', $companyId))
                ->join('products', 'vitrine_inventories.product_id', '=', 'products.id')
                ->selectRaw("COALESCE(products.category, 'Outros') as category, SUM(vitrine_inventories.quantity * vitrine_inventories.average_cost) as total_value")
                ->groupBy('category')
                ->get()
                ->toArray()
        );

        return $categories
            ->groupBy('category')
            ->map(fn($items, $category) => [
                'category' => $category,
                'total_value' => $items->sum('total_value'),
            ])
            ->sortByDesc('total_value')
            ->values()
            ->toArray();
    }

    public function getExitQuantitiesByArea(?string $companyId, int $limit = 4): array
    {
        return Movement::query()->when($companyId, fn($q) => $q->where('movements.company_id', $companyId))
            ->where('movements.type', Movement::TYPE_EXIT)
            ->leftJoin('areas', 'movements.area_id', '=', 'areas.id')
            ->selectRaw("COALESCE(areas.name, movements.area, 'Sem área') as area_name, SUM(movements.quantity) as total_quantity")
            ->groupBy('area_name')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get()
            ->map(fn($row) => [
                'area_name' => $row->area_name,
                'quantity' => (int) $row->total_quantity,
            ])
            ->toArray();
    }

    public function getExpiryAlerts(?string $companyId, int $limit = 5): array
    {
        return Lot::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->whereNotNull('expiration_date')
            ->with('product:id,name')
            ->orderBy('expiration_date')
            ->limit($limit)
            ->get()
            ->map(fn($lot) => [
                'product_name' => $lot->product->name,
                'expiration_date' => $lot->expiration_date?->format('d/m/Y'),
                'days_difference' => now()->diffInDays($lot->expiration_date, false),
                'status' => $lot->expiration_date->isPast() ? 'Expirado' : 'Vence em ' . $lot->expiration_date->diffForHumans(),
            ])
            ->toArray();
    }

    public function getNearestExpiryCount(?string $companyId, int $days = 7): int
    {
        return Lot::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->whereBetween('expiration_date', [now(), now()->addDays($days)])
            ->count();
    }

    public function getRecentMovements(?string $companyId, int $limit = 6): array
    {
        return Movement::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->with(['product:id,name', 'area:id,name'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn($movement) => [
                'product_name' => $movement->product?->name ?? 'Produto',
                'area' => $movement->area?->name ?? $movement->area ?? 'Sem área',
                'date' => $movement->created_at->format('d/m/Y'),
                'description' => $movement->reference ?? $movement->type,
                'type' => $movement->type,
                'quantity' => (float) $movement->quantity,
                'total' => (float) $movement->total,
            ])
            ->toArray();
    }

    public function getAreaOverview(?string $companyId): array
    {
        return Area::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray();
    }

    public function getPendingPurchaseRequestsCount(?string $companyId): int
    {
        return PurchaseRequest::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->pendente()
            ->count();
    }

    public function getPendingPurchaseRequests(?string $companyId, int $limit = 5): array
    {
        return PurchaseRequest::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->pendente()
            ->with(['area:id,name', 'user:id,name'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn($request) => [
                'id' => $request->id,
                'area' => $request->area?->name ?? 'Sem área',
                'created_by' => $request->user?->name ?? 'Sistema',
                'date' => $request->created_at->format('d/m/Y'),
                'total_items' => $request->items()->count(),
            ])
            ->toArray();
    }

    private function getLowStockCount(?string $companyId, ?string $areaId): int
    {
        $economato = Lot::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->where('current_quantity', '<=', 10)
            ->count();

        $areas = AreaInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->where('quantity', '<=', 10)
            ->count();

        $vitrine = VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->where('quantity', '<=', 5)
            ->count();

        return $economato + $areas + $vitrine;
    }

    private function getSalesToday(?string $companyId, ?string $areaId): array
    {
        $today = Carbon::today();

        $data = VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->whereDate('last_sale_at', $today)
            ->selectRaw('SUM(total_sales_amount) as amount, SUM(sales_count) as count')
            ->first();

        return [
            'amount' => (float) ($data->amount ?? 0),
            'count' => (int) ($data->count ?? 0),
        ];
    }

    private function getSalesWeek(?string $companyId, ?string $areaId): array
    {
        $weekStart = Carbon::now()->startOfWeek();

        $data = VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->where('last_sale_at', '>=', $weekStart)
            ->selectRaw('SUM(total_sales_amount) as amount, SUM(sales_count) as count')
            ->first();

        return [
            'amount' => (float) ($data->amount ?? 0),
            'count' => (int) ($data->count ?? 0),
        ];
    }

    private function getSalesMonth(?string $companyId, ?string $areaId): array
    {
        $monthStart = Carbon::now()->startOfMonth();

        $data = VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->where('last_sale_at', '>=', $monthStart)
            ->selectRaw('SUM(total_sales_amount) as amount, SUM(sales_count) as count')
            ->first();

        return [
            'amount' => (float) ($data->amount ?? 0),
            'count' => (int) ($data->count ?? 0),
        ];
    }

    private function getTopSellingProducts(?string $companyId, ?string $areaId, int $limit): array
    {
        return VitrineInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->when($areaId, fn($q) => $q->where('area_id', $areaId))
            ->with('product:id,name')
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get()
            ->map(fn($item) => [
                'product_name' => $item->product->name,
                'sales_count' => $item->sales_count,
                'total_amount' => $item->total_sales_amount,
            ])
            ->toArray();
    }

    public function getMovementsToday(?string $companyId): int
    {
        return Movement::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->whereDate('created_at', Carbon::today())
            ->count();
    }

    private function getPendingRequestsCount(?string $companyId): int
    {
        return InternalRequest::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->where('status', 'pending')
            ->count();
    }

    public function getInventoryByArea(?string $companyId): array
    {
        return AreaInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->with('area:id,name')
            ->selectRaw('area_id, SUM(quantity * average_cost) as total_value, COUNT(*) as items_count')
            ->groupBy('area_id')
            ->get()
            ->map(fn($item) => [
                'area_name' => $item->area->name,
                'total_value' => (float) $item->total_value,
                'items_count' => $item->items_count,
            ])
            ->toArray();
    }

    public function getMovementsTrend(?string $companyId, int $days = 7): array
    {
        $startDate = Carbon::now()->subDays($days);

        return Movement::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, type, COUNT(*) as count')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(fn($items, $date) => [
                'date' => $date,
                'entries' => $items->where('type', 'entry')->sum('count'),
                'exits' => $items->where('type', 'exit')->sum('count'),
            ])
            ->values()
            ->toArray();
    }

    public function getStockAlerts(?string $companyId): array
    {
        $economato = Lot::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->with('product:id,name')
            ->where('current_quantity', '<=', 10)
            ->get()
            ->map(fn($lot) => [
                'location' => 'Economato',
                'product_name' => $lot->product->name,
                'quantity' => $lot->current_quantity,
                'unit' => $lot->product->unit,
                'severity' => $lot->current_quantity <= 5 ? 'critical' : 'warning',
            ]);

        $areas = AreaInventory::query()->when($companyId, fn($q) => $q->where('company_id', $companyId))
            ->with(['product:id,name', 'area:id,name'])
            ->where('quantity', '<=', 10)
            ->get()
            ->map(fn($item) => [
                'location' => $item->area->name,
                'product_name' => $item->product->name,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'severity' => $item->quantity <= 5 ? 'critical' : 'warning',
            ]);

        return $economato->concat($areas)->toArray();
    }
}
