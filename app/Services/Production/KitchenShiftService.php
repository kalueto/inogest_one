<?php

namespace App\Services\Production;

use App\Models\KitchenShiftInventory;
use App\Models\DosingBatch;
use App\Models\SalesMirror;
use App\Models\DosedStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KitchenShiftService
{
    /**
     * Abre um novo turno na cozinha
     */
    public function openShift(array $data): KitchenShiftInventory
    {
        $companyId = app('current_company_id');
        
        // Verificar se já existe turno aberto para esta data/turno
        $existing = KitchenShiftInventory::where('company_id', $companyId)
            ->where('shift_date', $data['shift_date'])
            ->where('shift_type', $data['shift_type'])
            ->where('status', 'open')
            ->first();
            
        if ($existing) {
            throw new \Exception('Já existe um turno aberto para este período.');
        }
        
        // Registrar produtos encontrados (stock inicial)
        $foundProducts = $data['found_products'] ?? [];
        $totalFoundCost = $this->calculateTotalCost($foundProducts);
        
        $shift = KitchenShiftInventory::create([
            'id' => (string) Str::uuid(),
            'company_id' => $companyId,
            'shift_date' => $data['shift_date'],
            'shift_type' => $data['shift_type'],
            'chef_id' => $data['chef_id'] ?? Auth::id(),
            'found_products' => $foundProducts,
            'total_found_cost' => $totalFoundCost,
            'status' => 'open',
        ]);
        
        return $shift;
    }
    
    /**
     * Fecha o turno da cozinha e calcula o consumo
     */
    public function closeShift(string $shiftId, array $data): KitchenShiftInventory
    {
        return DB::transaction(function () use ($shiftId, $data) {
            $shift = KitchenShiftInventory::findOrFail($shiftId);
            
            if ($shift->status !== 'open') {
                throw new \Exception('Este turno já está fechado.');
            }
            
            // Atualizar com os dados do fechamento
            $shift->left_products = $data['left_products'] ?? null;
            $shift->waste_products = $data['waste_products'] ?? null;
            $shift->total_left_cost = $this->calculateTotalCost($data['left_products'] ?? []);
            $shift->total_waste_cost = $this->calculateTotalCost($data['waste_products'] ?? []);
            $shift->notes = $data['notes'] ?? null;
            $shift->closed_by = Auth::id();
            $shift->closed_at = now();
            
            // Calcular totais produzidos e servidos (buscar do sistema)
            $this->calculateProducedAndServed($shift);
            
            // Calcular consumo
            $shift->calculated_consumption = $shift->calculateConsumption();
            
            $shift->status = 'closed';
            $shift->save();
            
            return $shift;
        });
    }
    
    /**
     * Calcula os totais produzidos e servidos baseado nos registos do sistema
     */
    protected function calculateProducedAndServed(KitchenShiftInventory $shift): void
    {
        $companyId = $shift->company_id;
        $startOfDay = $shift->shift_date->startOfDay();
        $endOfDay = $shift->shift_date->endOfDay();
        
        // Buscar Produzidos (DosingBatches do dia)
        $producedBatches = DosingBatch::where('company_id', $companyId)
            ->whereBetween('created_at', [$startOfDay, $endOfDay])
            ->get();
            
        $producedProducts = [];
        $totalProducedCost = 0;
        
        foreach ($producedBatches as $batch) {
            $product = $batch->productYield;
            $producedProducts[] = [
                'product_yield_id' => $batch->product_yield_id,
                'product_name' => $product->product_name_dosed ?? $product->product_name,
                'quantity_units' => $batch->dosed_quantity_units,
                'cost_per_unit' => $batch->cost_per_unit,
                'total_cost' => $batch->total_cost,
            ];
            $totalProducedCost += $batch->total_cost;
        }
        
        // Buscar Servidos (SalesMirrors do dia)
        $servedSales = SalesMirror::where('company_id', $companyId)
            ->whereBetween('sale_date', [$startOfDay, $endOfDay])
            ->get();
            
        $servedProducts = [];
        $totalServedCost = 0;
        
        foreach ($servedSales as $sale) {
            // Tentar encontrar o custo real do produto
            $cost = $sale->real_cost ?? ($sale->cost_amount ?? 0);
            $servedProducts[] = [
                'product_name' => $sale->product_name,
                'quantity' => $sale->quantity,
                'cost_per_unit' => $sale->quantity > 0 ? $cost / $sale->quantity : 0,
                'total_cost' => $cost,
            ];
            $totalServedCost += $cost;
        }
        
        $shift->produced_products = $producedProducts;
        $shift->total_produced_cost = $totalProducedCost;
        $shift->served_products = $servedProducts;
        $shift->total_served_cost = $totalServedCost;
    }
    
    /**
     * Calcula o custo total de um array de produtos
     */
    protected function calculateTotalCost(array $products): float
    {
        return array_sum(array_column($products, 'total_cost'));
    }
    
    /**
     * Obtém o turno aberto atual (se existir)
     */
    public function getCurrentOpenShift(string $companyId, string $shiftDate, string $shiftType): ?KitchenShiftInventory
    {
        return KitchenShiftInventory::where('company_id', $companyId)
            ->where('shift_date', $shiftDate)
            ->where('shift_type', $shiftType)
            ->where('status', 'open')
            ->first();
    }
}
