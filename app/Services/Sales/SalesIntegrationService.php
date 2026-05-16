<?php

namespace App\Services\Sales;

use App\Models\SalesMirror;
use App\Models\ProductYield;
use App\Models\DosedStock;
use App\Models\ProductionCost;
use App\Models\RecipeIngredient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesIntegrationService
{
    /**
     * Processa uma venda e integra com os módulos existentes
     */
    public function processSale(SalesMirror $sale): array
    {
        return DB::transaction(function () use ($sale) {
            $result = [
                'success' => true,
                'stock_deducted' => false,
                'cost_calculated' => false,
                'errors' => [],
            ];
            
            // 1. Buscar Ficha Técnica do produto
            $recipe = $this->findRecipe($sale);
            
            if (!$recipe) {
                $result['errors'][] = "Ficha técnica não encontrada para: " . ($sale->product_name_raw ?? 'Produto sem nome');
                $this->logError($sale, 'recipe_not_found', $sale->product_name_raw);
                return $result;
            }
            
            // 2. Atualizar venda com referência à ficha técnica
            $sale->product_yield_id = $recipe->id;
            
            // Se a venda ainda não tem área operacional, tenta buscar a do usuário ou a área padrão
            if (!$sale->operational_area_id) {
                $sale->operational_area_id = $this->resolveOperationalArea($sale);
            }
            $sale->save();
            
            // 3. Verificar e dar baixa no estoque por área
            $stockResult = $this->deductStock($sale, $recipe);
            
            if (!$stockResult['success']) {
                $result['success'] = false;
                $result['errors'] = array_merge($result['errors'], $stockResult['errors']);
                $sale->deduction_errors = json_encode($stockResult['errors']);
                $sale->save();
                return $result;
            }
            
            $result['stock_deducted'] = true;
            $sale->stock_deducted = true;
            $sale->deducted_at = now();
            $sale->ingredients_consumed = $stockResult['ingredients'];
            $sale->deduction_errors = null;
            $sale->save();
            
            // 4. Calcular custo real da venda
            $realCost = $this->calculateRealCost($stockResult['ingredients']);
            $sale->real_cost = $realCost;
            $sale->save();
            
            $result['cost_calculated'] = true;
            $result['real_cost'] = $realCost;
            
            // 5. Atualizar Apuração de Custos do dia
            $this->updateProductionCosts($sale, $recipe, $realCost);
            
            return $result;
        });
    }
    
    /**
     * Busca a ficha técnica do produto vendido
     */
    protected function findRecipe(SalesMirror $sale): ?ProductYield
    {
        $name = $sale->product_name_raw;
        if (!$name) return null;

        // Tentativa 1: Por nome exato no product_name_dosed
        $recipe = ProductYield::where('company_id', $sale->company_id)
            ->where('product_name_dosed', $name)
            ->first();
        
        if ($recipe) return $recipe;
        
        // Tentativa 2: Por nome do produto base
        $recipe = ProductYield::where('company_id', $sale->company_id)
            ->where('product_name', $name)
            ->first();

        if ($recipe) return $recipe;
        
        // Tentativa 3: Por aproximação (removendo prefixos comuns)
        $cleanName = preg_replace('/^(Bife de |Prato de |Sopa de |Caldo de |Dose de )/i', '', $name);
        $recipe = ProductYield::where('company_id', $sale->company_id)
            ->where('product_name_dosed', 'like', "%{$cleanName}%")
            ->first();
        
        return $recipe;
    }
    
    /**
     * Resolve qual a área operacional deve ser usada para a baixa
     */
    protected function resolveOperationalArea(SalesMirror $sale): ?string
    {
        // Se o usuário tem uma área ativa
        if ($sale->user && method_exists($sale->user, 'getCurrentOperationalArea')) {
            $area = $sale->user->getCurrentOperationalArea();
            if ($area) return $area->id;
        }

        // Fallback: primeira área operacional da empresa
        return DB::table('operational_areas')
            ->where('company_id', $sale->company_id)
            ->value('id');
    }

    /**
     * Dá baixa no estoque por área
     */
    protected function deductStock(SalesMirror $sale, ProductYield $recipe): array
    {
        $errors = [];
        $ingredients = [];
        
        // Buscar ingredientes da ficha técnica
        $ingredientsList = $recipe->ingredients;
        
        if ($ingredientsList->isEmpty()) {
            // Se não tem ingredientes detalhados, tenta abater a própria dose do produto
            return $this->deductDoseStock($sale, $recipe);
        }
        
        foreach ($ingredientsList as $item) {
            $totalQuantity = $item->quantity_units * $sale->quantity_sold;
            
            // Buscar estoque do ingrediente na área operacional
            $stock = DosedStock::where('company_id', $sale->company_id)
                ->where('product_yield_id', $item->ingredient_product_yield_id)
                ->where('operational_area_id', $sale->operational_area_id)
                ->where('is_active', true)
                ->first();
            
            if (!$stock || $stock->quantity_units < $totalQuantity) {
                $errors[] = "Stock insuficiente de: " . ($item->ingredient->product_name_dosed ?? 'Ingrediente');
                continue;
            }
            
            // Dar baixa
            $stock->decrement('quantity_units', $totalQuantity);
            // Recalcular valor total do stock
            $stock->total_value = $stock->quantity_units * $stock->cost_per_unit;
            $stock->save();
            
            $ingredients[] = [
                'product_yield_id' => $item->ingredient_product_yield_id,
                'product_name' => $item->ingredient->product_name_dosed ?? 'Ingrediente',
                'quantity' => $totalQuantity,
                'unit' => $item->unit,
                'cost_per_unit' => $stock->cost_per_unit,
                'total_cost' => $totalQuantity * $stock->cost_per_unit,
            ];
        }
        
        return [
            'success' => empty($errors),
            'errors' => $errors,
            'ingredients' => $ingredients,
        ];
    }
    
    /**
     * Dá baixa no estoque de doses (caso simples)
     */
    protected function deductDoseStock(SalesMirror $sale, ProductYield $recipe): array
    {
        $stock = DosedStock::where('company_id', $sale->company_id)
            ->where('product_yield_id', $recipe->id)
            ->where('operational_area_id', $sale->operational_area_id)
            ->where('is_active', true)
            ->first();
        
        if (!$stock || $stock->quantity_units < $sale->quantity_sold) {
            return [
                'success' => false,
                'errors' => ["Stock de doses insuficiente para: {$recipe->product_name_dosed}"],
                'ingredients' => [],
            ];
        }
        
        $stock->decrement('quantity_units', $sale->quantity_sold);
        $stock->total_value = $stock->quantity_units * $stock->cost_per_unit;
        $stock->save();
        
        return [
            'success' => true,
            'errors' => [],
            'ingredients' => [
                [
                    'product_yield_id' => $recipe->id,
                    'product_name' => $recipe->product_name_dosed,
                    'quantity' => $sale->quantity_sold,
                    'unit' => 'un',
                    'cost_per_unit' => $stock->cost_per_unit,
                    'total_cost' => $sale->quantity_sold * $stock->cost_per_unit,
                ]
            ],
        ];
    }
    
    /**
     * Calcula o custo real da venda baseado nos ingredientes consumidos
     */
    protected function calculateRealCost(array $ingredients): float
    {
        return array_sum(array_column($ingredients, 'total_cost'));
    }
    
    /**
     * Atualiza a apuração de custos do dia
     */
    protected function updateProductionCosts(SalesMirror $sale, ProductYield $recipe, float $realCost): void
    {
        $productionCost = ProductionCost::firstOrNew([
            'company_id' => $sale->company_id,
            'production_date' => $sale->sale_date->format('Y-m-d'),
            'product_yield_id' => $recipe->id,
        ]);
        
        $productionCost->units_sold = ($productionCost->units_sold ?? 0) + $sale->quantity_sold;
        $productionCost->total_cost = ($productionCost->total_cost ?? 0) + $realCost;
        
        if ($productionCost->units_sold > 0) {
            $productionCost->cost_per_unit = $productionCost->total_cost / $productionCost->units_sold;
        }
        
        // Marcar como produzido se for um registro novo (caso a produção não tenha sido lançada mas a venda sim)
        if (!$productionCost->exists) {
            $productionCost->units_produced = $sale->quantity_sold;
            $productionCost->units_wasted = 0;
            $productionCost->total_waste_cost = 0;
        }

        $productionCost->save();
    }
    
    /**
     * Regista erro no log de integração
     */
    protected function logError(SalesMirror $sale, string $type, ?string $message): void
    {
        Log::channel('single')->error("[SalesIntegration] {$type}: " . ($message ?? 'Erro desconhecido'), [
            'sale_id' => $sale->id,
            'company_id' => $sale->company_id,
            'product_name' => $sale->product_name_raw,
        ]);
    }
    
    /**
     * Processa TODAS as vendas pendentes de integração de uma empresa
     */
    public function processPendingSales(?string $companyId = null): array
    {
        $companyId = $companyId ?? auth()->user()->company_id;
        
        $sales = SalesMirror::where('company_id', $companyId)
            ->where('stock_deducted', false)
            ->whereNull('deleted_at')
            ->limit(200)
            ->get();
        
        $results = [
            'success' => 0,
            'failed' => 0,
            'details' => []
        ];
        
        foreach ($sales as $sale) {
            $res = $this->processSale($sale);
            if ($res['success']) {
                $results['success']++;
            } else {
                $results['failed']++;
            }
            $results['details'][$sale->id] = $res;
        }
        
        return $results;
    }
}
