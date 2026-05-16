<?php

namespace App\Services\Production;

use App\Models\DosedStock;
use App\Models\ProductionMap;
use App\Models\ProductYield;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductionPlanningService
{
    public function __construct(
        protected DosingService $dosingService
    ) {}

    /**
     * Cria ou actualiza o Mapa de Produção para um dado dia e turno.
     *
     * Calcula automaticamente:
     *  - stock_available_units: doses prontas já existentes
     *  - units_to_dose: doses que ainda precisam ser produzidas
     *  - raw_kg_to_request: kg de matéria-prima a requisitar ao economato
     *
     * @param  string $companyId
     * @param  array{
     *   production_date: string,
     *   shift: string,
     *   product_yield_id: string,
     *   planned_units: int,
     *   operational_area_id?: string,
     *   observations?: string
     * } $data
     */
    public function createOrUpdatePlan(string $companyId, array $data): ProductionMap
    {
        return DB::transaction(function () use ($companyId, $data) {
            $yield = ProductYield::where('company_id', $companyId)
                ->where('id', $data['product_yield_id'])
                ->firstOrFail();

            // Verificar stock actual de doses prontas
            $stockAvailable = $this->dosingService->getDosedStockUnits(
                $yield->id,
                $companyId,
                $data['operational_area_id'] ?? null
            );

            $plannedUnits  = (int) $data['planned_units'];
            $unitsToDose   = max(0, $plannedUnits - $stockAvailable);
            $rawKgToRequest = $yield->calculateRawKgNeeded($unitsToDose);

            return ProductionMap::updateOrCreate(
                [
                    'company_id'      => $companyId,
                    'production_date' => $data['production_date'],
                    'shift'           => $data['shift'],
                    'product_yield_id'=> $yield->id,
                ],
                [
                    'id'                    => (string) Str::uuid(),
                    'planned_units'         => $plannedUnits,
                    'stock_available_units' => $stockAvailable,
                    'units_to_dose'         => $unitsToDose,
                    'raw_kg_to_request'     => round($rawKgToRequest, 3),
                    'status'                => 'planned',
                    'planned_by'            => Auth::id(),
                    'observations'          => $data['observations'] ?? null,
                ]
            );
        });
    }

    /**
     * Regista a execução do turno (após o serviço):
     *  - actual_units: doses realmente produzidas/utilizadas
     *  - waste_units: doses desperdiçadas
     *  - waste_kg: peso das perdas
     *  - waste_reason: motivo do desperdício
     *
     * Actualiza o status do mapa para 'completed'.
     */
    public function closeShift(string $mapId, string $companyId, array $data): ProductionMap
    {
        return DB::transaction(function () use ($mapId, $companyId, $data) {
            $map = ProductionMap::where('id', $mapId)
                ->where('company_id', $companyId)
                ->firstOrFail();

            $map->update([
                'actual_units'  => (int) $data['actual_units'],
                'waste_units'   => (int) ($data['waste_units'] ?? 0),
                'waste_kg'      => (float) ($data['waste_kg'] ?? 0),
                'waste_reason'  => $data['waste_reason'] ?? null,
                'observations'  => $data['observations'] ?? $map->observations,
                'status'        => 'completed',
                'executed_by'   => Auth::id(),
            ]);

            return $map->fresh();
        });
    }

    /**
     * Retorna o mapa de produção de um dia/turno específico.
     *
     * @param  string  $companyId
     * @param  string  $date       Formato: YYYY-MM-DD
     * @param  string  $shift      morning | afternoon | night
     */
    public function getMapForShift(string $companyId, string $date, string $shift)
    {
        return ProductionMap::with(['productYield', 'plannedBy', 'executedBy'])
            ->where('company_id', $companyId)
            ->where('production_date', $date)
            ->where('shift', $shift)
            ->get();
    }

    /**
     * Retorna os mapas de produção dos últimos N dias.
     */
    public function getRecentMaps(string $companyId, int $days = 7)
    {
        return ProductionMap::with(['productYield'])
            ->where('company_id', $companyId)
            ->where('production_date', '>=', now()->subDays($days)->toDateString())
            ->orderByDesc('production_date')
            ->orderBy('shift')
            ->get();
    }

    /**
     * Calcula o custo total de desperdício de um período.
     */
    public function calculateWasteCost(string $companyId, string $startDate, string $endDate): array
    {
        $maps = ProductionMap::with('productYield')
            ->where('company_id', $companyId)
            ->whereBetween('production_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        $totalWasteUnits = 0;
        $totalWasteCost  = 0;

        foreach ($maps as $map) {
            $totalWasteUnits += $map->waste_units;
            $totalWasteCost  += $map->waste_units * (float) ($map->productYield?->cost_per_unit ?? 0);
        }

        return [
            'total_waste_units' => $totalWasteUnits,
            'total_waste_cost'  => round($totalWasteCost, 2),
            'period_days'       => now()->parse($startDate)->diffInDays(now()->parse($endDate)) + 1,
        ];
    }
}
