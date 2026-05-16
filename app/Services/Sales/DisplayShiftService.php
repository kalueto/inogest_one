<?php

namespace App\Services\Sales;

use App\Models\DisplayShiftInventory;
use App\Models\SalesMirror;
use App\Services\Production\DisplayStockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DisplayShiftService
{
    protected $displayStockService;
    
    public function __construct(DisplayStockService $displayStockService)
    {
        $this->displayStockService = $displayStockService;
    }
    
    /**
     * Abre um novo turno na vitrine
     */
    public function openShift(array $data): DisplayShiftInventory
    {
        $companyId = app('current_company_id');
        
        // Verificar se já existe turno aberto
        $existing = DisplayShiftInventory::where('company_id', $companyId)
            ->where('shift_date', $data['shift_date'])
            ->where('shift_type', $data['shift_type'])
            ->where('area', $data['area'])
            ->where('status', 'open')
            ->first();
            
        if ($existing) {
            throw new \Exception('Já existe um turno aberto para esta área e período.');
        }
        
        // Buscar stock actual da vitrine para usar como "encontrados"
        $currentStock = $this->displayStockService->getDisplayStockByArea($companyId, $data['area']);
        
        $foundProducts = [];
        $totalFoundCost = 0;
        
        foreach ($currentStock as $item) {
            $productYieldId = $this->getProductYieldIdByName($companyId, $item['product_name']);
            $foundProducts[] = [
                'display_stock_id' => $item['id'],
                'product_yield_id' => $productYieldId,
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_value' => $item['quantity'] * $item['unit_price'],
            ];
            $totalFoundCost += $item['quantity'] * $item['unit_price'];
        }
        
        $shift = DisplayShiftInventory::create([
            'id' => (string) Str::uuid(),
            'company_id' => $companyId,
            'shift_date' => $data['shift_date'],
            'shift_type' => $data['shift_type'],
            'area' => $data['area'],
            'operator_id' => $data['operator_id'] ?? Auth::id(),
            'found_products' => $foundProducts,
            'total_found_cost' => $totalFoundCost,
            'status' => 'open',
        ]);
        
        return $shift;
    }
    
    /**
     * Fecha o turno da vitrine e calcula divergência
     */
    public function closeShift(string $shiftId, array $data): DisplayShiftInventory
    {
        return DB::transaction(function () use ($shiftId, $data) {
            $shift = DisplayShiftInventory::findOrFail($shiftId);
            
            if ($shift->status !== 'open') {
                throw new \Exception('Este turno já está fechado.');
            }
            
            // Atualizar com dados do fechamento
            $shift->left_products = $data['left_products'] ?? null;
            $shift->waste_products = $data['waste_products'] ?? null;
            $shift->total_left_cost = $this->calculateTotalValue($data['left_products'] ?? []);
            $shift->total_waste_cost = $this->calculateTotalValue($data['waste_products'] ?? []);
            $shift->notes = $data['notes'] ?? null;
            $shift->closed_by = Auth::id();
            $shift->closed_at = now();
            
            // Calcular reposições (transferências do turno)
            $this->calculateRestockedProducts($shift);
            
            // Calcular vendas registadas (do POS/SalesMirror)
            $this->calculateRegisteredSales($shift);
            
            // Calcular vendas esperadas
            $shift->expected_sales = $shift->calculateExpectedSales();
            
            // Calcular divergência
            $shift->divergence = $shift->calculateDivergence();
            
            $shift->status = 'closed';
            $shift->save();
            
            return $shift;
        });
    }
    
    /**
     * Calcula as reposições do turno (transferências da Camada 2)
     */
    protected function calculateRestockedProducts(DisplayShiftInventory $shift): void
    {
        $companyId = $shift->company_id;
        $startOfDay = $shift->shift_date->startOfDay();
        $endOfDay = $shift->shift_date->endOfDay();
        
        // Buscar transferências do período
        $transfers = \App\Models\DisplayTransfer::where('company_id', $companyId)
            ->whereBetween('created_at', [$startOfDay, $endOfDay])
            ->get();
        
        $restockedProducts = [];
        $totalRestockedCost = 0;
        
        foreach ($transfers as $transfer) {
            $restockedProducts[] = [
                'display_stock_id' => $transfer->display_stock_id,
                'quantity' => $transfer->quantity,
                'unit_cost' => $transfer->unit_cost,
                'total_cost' => $transfer->total_cost,
                'transferred_at' => $transfer->created_at->toIso8601String(),
            ];
            $totalRestockedCost += $transfer->total_cost;
        }
        
        $shift->restocked_products = $restockedProducts;
        $shift->total_restocked_cost = $totalRestockedCost;
    }
    
    /**
     * Calcula as vendas registadas no período (POS/SalesMirror)
     */
    protected function calculateRegisteredSales(DisplayShiftInventory $shift): void
    {
        $companyId = $shift->company_id;
        $startOfDay = $shift->shift_date->startOfDay();
        $endOfDay = $shift->shift_date->endOfDay();
        
        // Buscar vendas do período (apenas da área da vitrine)
        $sales = SalesMirror::where('company_id', $companyId)
            ->whereBetween('sale_date', [$startOfDay, $endOfDay])
            ->get();
        
        $totalSales = $sales->sum('total_amount');
        
        // Filtrar vendas por área (baseado no produto)
        $areaProducts = $this->getAreaProductNames($shift->area);
        $filteredSales = $sales->filter(function ($sale) use ($areaProducts) {
            return in_array($sale->product_name, $areaProducts);
        });
        
        $shift->registered_sales = $filteredSales->sum('total_amount');
        $shift->sold_products = $filteredSales->map(function ($sale) {
            return [
                'product_name' => $sale->product_name,
                'quantity' => $sale->quantity,
                'total_amount' => $sale->total_amount,
            ];
        })->values()->toArray();
        $shift->total_sold_value = $filteredSales->sum('total_amount');
    }
    
    /**
     * Calcula o valor total de um array de produtos
     */
    protected function calculateTotalValue(array $products): float
    {
        return array_sum(array_column($products, 'total_value'));
    }
    
    /**
     * Obtém product_yield_id pelo nome do produto
     */
    protected function getProductYieldIdByName(string $companyId, string $productName): ?string
    {
        $yield = \App\Models\ProductYield::where('company_id', $companyId)
            ->where('product_name_dosed', $productName)
            ->first();
            
        return $yield?->id;
    }
    
    /**
     * Obtém nomes de produtos por área
     */
    protected function getAreaProductNames(string $area): array
    {
        // Mapeamento base (pode ser expandido via configuração)
        $areaProducts = [
            'pastelaria' => ['Pastel de Nata', 'Bolo', 'Croissant', 'Salgado', 'Empada'],
            'bar' => ['Coca-Cola', 'Sprite', 'Fanta', 'Cerveja', 'Água'],
            'padaria' => ['Pão', 'Bolo Seco', 'Broa', 'Pão de Deus'],
        ];
        
        return $areaProducts[$area] ?? [];
    }
    
    /**
     * Obtém o turno aberto atual
     */
    public function getCurrentOpenShift(string $companyId, string $shiftDate, string $shiftType, string $area): ?DisplayShiftInventory
    {
        return DisplayShiftInventory::where('company_id', $companyId)
            ->where('shift_date', $shiftDate)
            ->where('shift_type', $shiftType)
            ->where('area', $area)
            ->where('status', 'open')
            ->first();
    }
}
