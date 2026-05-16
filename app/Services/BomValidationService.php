<?php

namespace App\Services;

use App\Models\BillOfMaterials;
use Illuminate\Support\Collection;

class BomValidationService
{
    /**
     * Valida uma ficha técnica após importação.
     */
    public function validate(BillOfMaterials $bom): array
    {
        $errors = [];
        
        $errors = array_merge($errors, $this->validateIngredients($bom));
        $errors = array_merge($errors, $this->validateUnits($bom));
        $errors = array_merge($errors, $this->validateCosts($bom));
        $errors = array_merge($errors, $this->validatePricing($bom));
        
        return $errors;
    }

    /**
     * Valida se todos ingredientes existem no estoque.
     */
    protected function validateIngredients(BillOfMaterials $bom): array
    {
        $errors = [];
        
        foreach ($bom->items as $item) {
            if (!$item->product_id) {
                $errors[] = [
                    'type' => 'missing_product',
                    'severity' => 'warning',
                    'message' => "Ingrediente '{$item->product_name}' não encontrado no estoque",
                    'suggestion' => "Cadastre o produto ou corrija o nome",
                ];
            }
        }
        
        return $errors;
    }

    /**
     * Valida se unidades são compatíveis.
     */
    protected function validateUnits(BillOfMaterials $bom): array
    {
        $errors = [];
        
        foreach ($bom->items as $item) {
            if ($item->product && $item->unit !== $item->product->unit) {
                $errors[] = [
                    'type' => 'unit_mismatch',
                    'severity' => 'error',
                    'message' => "Unidade '{$item->unit}' incompatível com produto '{$item->product->name}' ({$item->product->unit})",
                    'suggestion' => "Converta para {$item->product->unit} ou atualize o cadastro do produto",
                ];
            }
        }
        
        return $errors;
    }

    /**
     * Valida se custo total está correto.
     */
    protected function validateCosts(BillOfMaterials $bom): array
    {
        $errors = [];
        
        $calculatedCost = $bom->items->sum('total_cost');
        $difference = abs($bom->total_cost - $calculatedCost);
        
        if ($difference > 0.01) {
            $errors[] = [
                'type' => 'cost_mismatch',
                'severity' => 'error',
                'message' => "Custo total divergente: esperado {$calculatedCost}, encontrado {$bom->total_cost}",
                'suggestion' => "Recalcule o custo total",
            ];
        }
        
        return $errors;
    }

    /**
     * Valida precificação e margem.
     */
    protected function validatePricing(BillOfMaterials $bom): array
    {
        $errors = [];
        
        if ($bom->selling_price <= 0) {
            $errors[] = [
                'type' => 'no_selling_price',
                'severity' => 'warning',
                'message' => "Preço de venda não definido",
                'suggestion' => "Defina um preço de venda para calcular margem",
            ];
            return $errors;
        }
        
        $margin = $bom->profit_margin;
        
        if ($margin < 0) {
            $errors[] = [
                'type' => 'negative_margin',
                'severity' => 'critical',
                'message' => "Margem negativa: {$margin}% (prejuízo)",
                'suggestion' => "Aumente o preço de venda ou reduza custos",
            ];
        } elseif ($margin < 20) {
            $errors[] = [
                'type' => 'low_margin',
                'severity' => 'warning',
                'message' => "Margem baixa: {$margin}% (recomendado: mínimo 30%)",
                'suggestion' => "Considere aumentar o preço de venda",
            ];
        }
        
        return $errors;
    }

    /**
     * Valida múltiplas BOMs de uma vez.
     */
    public function validateBatch(Collection $boms): array
    {
        $results = [];
        
        foreach ($boms as $bom) {
            $errors = $this->validate($bom);
            
            if (!empty($errors)) {
                $results[$bom->id] = [
                    'bom_name' => $bom->name,
                    'errors' => $errors,
                    'error_count' => count($errors),
                    'has_critical' => collect($errors)->where('severity', 'critical')->isNotEmpty(),
                ];
            }
        }
        
        return $results;
    }

    /**
     * Gera relatório de validação.
     */
    public function generateReport(array $validationResults): array
    {
        $total = count($validationResults);
        $critical = collect($validationResults)->where('has_critical', true)->count();
        $warnings = collect($validationResults)->sum('error_count') - $critical;
        
        return [
            'total_boms_with_issues' => $total,
            'critical_issues' => $critical,
            'warnings' => $warnings,
            'details' => $validationResults,
        ];
    }
}
