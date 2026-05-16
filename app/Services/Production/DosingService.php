<?php

namespace App\Services\Production;

use App\Models\DosingBatch;
use App\Models\DosedStock;
use App\Models\Product;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\ProductYield;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DosingService
{
    /**
     * Executa a dosagem de um produto (transforma KG brutos em doses prontas).
     *
     * Operações atómicas (DB::transaction):
     *  1. Cria lote de dosagem com cálculos de rendimento e custo
     *  2. Dá baixa no estoque de matéria-prima (KG) em economato_estoque
     *  3. Adiciona ao estoque de doses prontas (UN) em dosed_stock
     *
     * @param  array{
     *   product_yield_id: string,
     *   raw_quantity_kg: float,
     *   dosed_quantity_units?: int,
     *   dosed_quantity_kg?: float,
     *   operational_area_id?: string,
     *   notes?: string
     * } $data
     */
    public function processDosing(array $data): DosingBatch
    {
        return DB::transaction(function () use ($data) {
            $companyId = app()->bound('current_company_id') 
                ? app('current_company_id') 
                : (session('selected_company_id') ?? Auth::user()->company_id);

            // Buscar rendimento do produto (isolamento multi-tenant)
            $yield = ProductYield::where('company_id', $companyId)
                ->where('id', $data['product_yield_id'])
                ->firstOrFail();

            // ----- Cálculos -----
            $expectedNetKg = $data['raw_quantity_kg'] * ($yield->yield_percentage / 100);
            $expectedUnits = $yield->portion_grams > 0
                ? (int) floor(($expectedNetKg * 1000) / $yield->portion_grams)
                : 0;

            // Usar valores reais se fornecidos, caso contrário usar os calculados
            $actualNetKg  = isset($data['dosed_quantity_kg'])    && $data['dosed_quantity_kg'] > 0
                ? (float) $data['dosed_quantity_kg']
                : $expectedNetKg;
            $actualUnits  = isset($data['dosed_quantity_units']) && $data['dosed_quantity_units'] > 0
                ? (int) $data['dosed_quantity_units']
                : $expectedUnits;

            $wasteKg      = max(0, $data['raw_quantity_kg'] - $actualNetKg);
            $actualYield  = $data['raw_quantity_kg'] > 0
                ? ($actualNetKg / $data['raw_quantity_kg']) * 100
                : 0;

            // Custo baseado no estoque de matéria-prima
            $costPerKg  = $this->getRawMaterialCost($yield->product_name, $companyId);
            $totalCost  = $data['raw_quantity_kg'] * $costPerKg;
            $costPerUnit = $actualUnits > 0 ? $totalCost / $actualUnits : 0;

            // 1. Criar lote de dosagem
            $batch = DosingBatch::create([
                'id'                   => (string) Str::uuid(),
                'company_id'           => $companyId,
                'product_yield_id'     => $yield->id,
                'batch_number'         => $this->generateBatchNumber($companyId),
                'raw_quantity_kg'      => $data['raw_quantity_kg'],
                'dosed_quantity_units' => $actualUnits,
                'dosed_quantity_kg'    => $actualNetKg,
                'waste_kg'             => $wasteKg,
                'actual_yield'         => round($actualYield, 2),
                'cost_per_unit'        => round($costPerUnit, 2),
                'total_cost'           => round($totalCost, 2),
                'notes'                => $data['notes'] ?? null,
                'status'               => 'completed',
                'processed_by'         => Auth::id(),
                'processed_at'         => now(),
            ]);

            // 2. Dar baixa no estoque de matéria-prima (KG)
            $this->deductRawStock($yield->product_name, $data['raw_quantity_kg'], $companyId);

            // 3. Adicionar ao estoque de doses prontas (UN)
            DosedStock::create([
                'id'                  => (string) Str::uuid(),
                'company_id'          => $companyId,
                'product_yield_id'    => $yield->id,
                'dosing_batch_id'     => $batch->id,
                'operational_area_id' => $data['operational_area_id'] ?? null,
                'quantity_units'      => $actualUnits,
                'quantity_kg'         => $actualNetKg,
                'cost_per_unit'       => round($costPerUnit, 2),
                'total_value'         => round($totalCost, 2),
                'is_active'           => true,
            ]);

            return $batch;
        });
    }

    /**
     * Gera um número de lote único e sequencial por dia/empresa.
     * Formato: DOS-YYYYMMDD-NNN  (ex: DOS-20260515-007)
     */
    protected function generateBatchNumber(string $companyId): string
    {
        $today  = now()->format('Ymd');
        $prefix = "DOS-{$today}-";

        $last = DosingBatch::withTrashed()
            ->where('company_id', $companyId)
            ->where('batch_number', 'like', "{$prefix}%")
            ->orderByDesc('batch_number')
            ->value('batch_number');

        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Devolve o custo por kg da matéria-prima a partir do economato.
     * Prioridade: preço_medio → ultimo_preco_compra → 0
     */
    protected function getRawMaterialCost(string $productName, string $companyId): float
    {
        $product = Product::where('company_id', $companyId)
            ->where('name', $productName)
            ->first();

        if (!$product) return 0;

        // Tentar obter custo médio dos lotes disponíveis
        $averageCost = $product->lots()
            ->where('current_quantity', '>', 0)
            ->avg('unit_cost');

        return (float) ($averageCost ?? $product->unit_price ?? 0);
    }

    /**
     * Dá baixa no saldo do economato_estoque.
     * Não levanta exceção se o produto não existir (registo opcional).
     */
    protected function deductRawStock(string $productName, float $quantity, string $companyId): void
    {
        $product = Product::where('company_id', $companyId)
            ->where('name', $productName)
            ->first();

        if (!$product) return;

        $remainingToDeduct = $quantity;
        $lots = $product->lots()->available()->get();

        foreach ($lots as $lot) {
            if ($remainingToDeduct <= 0) break;

            $deduction = min($lot->current_quantity, $remainingToDeduct);
            
            // Registar movimento
            Movement::create([
                'id' => (string) Str::uuid(),
                'company_id' => $companyId,
                'product_id' => $product->id,
                'lot_id' => $lot->id,
                'type' => Movement::TYPE_EXIT,
                'quantity' => $deduction,
                'unit_price' => $lot->unit_cost,
                'total' => $deduction * $lot->unit_cost,
                'balance_after' => $lot->current_quantity - $deduction,
                'reference' => 'DOSAGEM',
                'user_id' => Auth::id(),
                'notes' => 'Saída automática por processo de dosagem.',
            ]);

            $lot->decrement('current_quantity', $deduction);
            $remainingToDeduct -= $deduction;
        }
    }

    /**
     * Retorna o total de doses prontas em stock para um produto.
     *
     * @param  string      $productYieldId
     * @param  string      $companyId
     * @param  string|null $areaId         Filtrar por área operacional (opcional)
     */
    public function getDosedStockUnits(string $productYieldId, string $companyId, ?string $areaId = null): int
    {
        $query = DosedStock::where('company_id', $companyId)
            ->where('product_yield_id', $productYieldId)
            ->where('is_active', true);

        if ($areaId) {
            $query->where('operational_area_id', $areaId);
        }

        return (int) $query->sum('quantity_units');
    }

    /**
     * Retorna o histórico de lotes de dosagem de uma empresa.
     */
    public function getRecentBatches(string $companyId, int $limit = 20)
    {
        return DosingBatch::with(['productYield', 'processedBy'])
            ->where('company_id', $companyId)
            ->latest()
            ->limit($limit)
            ->get();
    }
}
