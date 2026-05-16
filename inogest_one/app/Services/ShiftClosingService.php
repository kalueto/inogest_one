<?php

namespace App\Services;

use App\Models\ShiftInventory;
use App\Models\ShiftInventoryItem;
use App\Models\SalesMirror;
use App\Models\BillOfMaterials;
use App\Models\AreaInventory;
use App\Models\Product;
use App\Models\Movement;
use App\Models\LossControl;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ShiftClosingService
{
    public function __construct(
        protected AuditService $auditService,
        protected AIService $aiService
    ) {}

    /**
     * Fecha o turno e processa o consumo automático de stock.
     * 
     * FLUXO COMPLETO:
     * 1. Busca vendas do dia/área
     * 2. Processa consumo automático por BOM
     * 3. Calcula desvios de inventário
     * 4. Registra perdas
     * 5. Marca turno como fechado
     * 6. Gera eventos para IA e dashboards
     */
    public function closeShift(ShiftInventory $shift): void
    {
        if ($shift->status !== 'aberto') {
            throw new \Exception('Apenas turnos abertos podem ser fechados');
        }

        DB::transaction(function () use ($shift) {
            // Idempotency: abort if this shift already has a finalized execution
            $existing = DB::table('idempotency_executions')
                ->where('company_id', $shift->company_id)
                ->where('operation', 'shift_close')
                ->where('shift_inventory_id', $shift->id)
                ->whereNotNull('finalized_at')
                ->first();

            if ($existing) {
                Log::info('Shift close already finalized, aborting to ensure idempotency', ['shift_id' => $shift->id]);
                return; // safe to return; nothing to do
            }

            // Create execution record to reserve this operation
            $executionUuid = (string) \Illuminate\Support\Str::uuid();
            DB::table('idempotency_executions')->insert([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'company_id' => $shift->company_id,
                'shift_inventory_id' => $shift->id,
                'operation' => 'shift_close',
                'execution_uuid' => $executionUuid,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ── PASSO 1: Buscar as vendas desse dia/empresa filtradas pela ÁREA do turno ──
            // Lock SalesMirror rows to prevent double processing. Only process inventory_processed = false
            $sales = SalesMirror::where('company_id', $shift->company_id)
                ->whereDate('sale_date', $shift->shift_date)
                ->where('area_id', $shift->area_id)
                ->lockForUpdate()
                ->get();

            // Filter out already processed sales to prevent double consumption
            $sales = $sales->filter(fn($s) => !$s->inventory_processed);

            $totalSalesAmount = 0;
            $totalConsumedItems = 0;
            $itemsWithDeviations = [];

            foreach ($sales as $sale) {
                // Double-consumption protection: skip if already marked processed (concurrent safe)
                if ($sale->inventory_processed) {
                    Log::info('Skipping sale already processed (concurrent)', ['sale_id' => $sale->id]);
                    continue;
                }
                $totalSalesAmount += $sale->amount;
                
                // ── PASSO 2: Tentar encontrar a Ficha Técnica (BOM) vinculada ao produto vendido NESTA ÁREA ──
                $bom = BillOfMaterials::where('company_id', $shift->company_id)
                    ->where('product_id', $sale->product_id)
                    ->where('area_id', $shift->area_id)
                    ->where('is_active', true)
                    ->first();

                if ($bom) {
                    // ── PASSO 3: Processar ingredientes da Ficha Técnica ──
                    $ingredients = $bom->getIngredientsForStockDeduction();
                    
                    foreach ($ingredients as $ingredient) {
                        $quantityToSubtract = $ingredient['quantity_used'] * $sale->quantity_sold;
                        
                        $areaInv = AreaInventory::where('company_id', $shift->company_id)
                            ->where('area_id', $shift->area_id)
                            ->where('product_id', $ingredient['product_id'])
                            ->lockForUpdate()
                            ->first();

                        if ($areaInv) {
                            // Store expected quantity for deviation tracking
                            $expectedQty = $areaInv->quantity;
                            
                            $areaInv->removeStock($quantityToSubtract);
                            $totalConsumedItems++;
                            
                            // Register movement
                            Movement::create([
                                'company_id' => $shift->company_id,
                                'product_id' => $ingredient['product_id'],
                                'type' => Movement::TYPE_EXIT,
                                'quantity' => $quantityToSubtract,
                                'unit_price' => $areaInv->average_cost,
                                'total' => $quantityToSubtract * $areaInv->average_cost,
                                'area_id' => $shift->area_id,
                                'reference' => "TURNO-{$shift->shift_name}",
                                'notes' => "Consumo automático: Venda de {$sale->product->name} ({$sale->quantity_sold} un.)",
                                'user_id' => $shift->user_id,
                            ]);

                            $itemsWithDeviations[] = [
                                'product_id' => $ingredient['product_id'],
                                'expected_qty' => $expectedQty,
                                'consumed_qty' => $quantityToSubtract,
                            ];

                            // mark sale as processed (for this ingredient batch, overall flag later)
                            // we'll mark the sale processed after all ingredients are applied
                        ;
                        } else {
                            Log::warning("Ingrediente em falta no inventário da área para consumo automático", [
                                'area_id' => $shift->area_id,
                                'product_id' => $ingredient['product_id'],
                                'sale_id' => $sale->id
                            ]);
                        }
                    }
                } else {
                    // ── PASSO 4: Se não tem BOM, tenta abater o próprio produto do stock da área ──
                    // (Ex: refrigerantes, produtos de revenda direta)
                    $areaInv = AreaInventory::where('company_id', $shift->company_id)
                        ->where('area_id', $shift->area_id)
                        ->where('product_id', $sale->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($areaInv) {
                        $expectedQty = $areaInv->quantity;
                        
                        $areaInv->removeStock($sale->quantity_sold);
                        $totalConsumedItems++;
                        
                        // Register movement
                        Movement::create([
                            'company_id' => $shift->company_id,
                            'product_id' => $sale->product_id,
                            'type' => Movement::TYPE_EXIT,
                            'quantity' => $sale->quantity_sold,
                            'unit_price' => $areaInv->average_cost,
                            'total' => $sale->quantity_sold * $areaInv->average_cost,
                            'area_id' => $shift->area_id,
                            'reference' => "TURNO-{$shift->shift_name}",
                            'notes' => "Consumo automático (sem BOM): {$sale->product->name}",
                            'user_id' => $shift->user_id,
                        ]);

                        $itemsWithDeviations[] = [
                            'product_id' => $sale->product_id,
                            'expected_qty' => $expectedQty,
                            'consumed_qty' => $sale->quantity_sold,
                        ];
                    }
                }
            }

            // ── PASSO 5: Calcular desvios de inventário ──
            // Para todos os produtos da área, criar ShiftInventoryItem com desvios
            $areaInventories = AreaInventory::where('company_id', $shift->company_id)
                ->where('area_id', $shift->area_id)
                ->get();

            foreach ($areaInventories as $areaInv) {
                $item = ShiftInventoryItem::create([
                    'company_id' => $shift->company_id,
                    'shift_inventory_id' => $shift->id,
                    'product_id' => $areaInv->product_id,
                    'expected_quantity' => $areaInv->quantity,
                    'physical_quantity' => 0,
                    'deviation_quantity' => null,
                    'deviation_value' => null,
                    'notes' => 'Aguardando contagem física',
                ]);
            }

            // After processing all sales, mark them as processed and set processed_at/hash/operator
            foreach ($sales as $sale) {
                if ($sale->inventory_processed) continue;

                $processingHash = sha1($sale->id . '|' . $shift->id . '|' . $sale->amount);
                DB::table('sales_mirrors')->where('id', $sale->id)->update([
                    'inventory_processed' => true,
                    'processed_at' => now(),
                    'processing_hash' => $processingHash,
                    'processing_operator' => Auth::id(),
                    'processing_origin' => 'shift_close',
                ]);
            }

            // ── PASSO 6: Atualizar o turno ──
            $shift->update([
                'status' => 'fechado',
                'total_sales_amount' => $totalSalesAmount,
                'notes' => ($shift->notes ?? '') . "\n[SISTEMA] Turno fechado - Consumo automático processado: {$totalConsumedItems} itens de stock afetados. Aguardando validação e contagem física."
            ]);

            // ── PASSO 7: Auditoria ──
            $this->auditService->record(
                $shift,
                'fechado',
                null,
                ['status' => 'aberto'],
                ['status' => 'fechado', 'total_sales_amount' => $totalSalesAmount],
                "Turno fechado com consumo automático: {$totalSalesAmount} venda(s), {$totalConsumedItems} itens consumidos"
            );

            Log::info('shift_closed_successfully', [
                'shift_id' => $shift->id,
                'area_id' => $shift->area_id,
                'shift_date' => $shift->shift_date,
                'total_sales' => $totalSalesAmount,
                'consumed_items' => $totalConsumedItems,
                'timestamp' => now()->toDateTimeString(),
            ]);

            // finalize idempotency execution
            DB::table('idempotency_executions')
                ->where('execution_uuid', $executionUuid)
                ->update(['finalized_at' => now(), 'updated_at' => now(), 'processed_hash' => sha1($shift->id . '|' . $totalConsumedItems)]);
        });
    }

    /**
     * Registra contagem física de inventário e calcula desvios.
     * 
     * Deve ser chamado após o fecho do turno para:
     * 1. Registrar quantidades físicas contadas
     * 2. Calcular desvios (physical - expected)
     * 3. Gerar perdas/ganhos
     * 4. Validar turno
     */
    public function recordPhysicalCount(ShiftInventory $shift, array $physicalCounts): void
    {
        if ($shift->status !== 'fechado') {
            throw new \Exception('Apenas turnos fechados podem ter contagem física registrada');
        }

        DB::transaction(function () use ($shift, $physicalCounts) {
            $totalDeviationAmount = 0;
            $lossItems = [];

            foreach ($physicalCounts as $productId => $physicalQuantity) {
                $item = ShiftInventoryItem::where('shift_inventory_id', $shift->id)
                    ->where('product_id', $productId)
                    ->first();

                if (!$item) {
                    Log::warning('Product not found in shift inventory for physical count', [
                        'shift_id' => $shift->id,
                        'product_id' => $productId,
                    ]);
                    continue;
                }

                $item->update(['physical_quantity' => $physicalQuantity]);
                $item->calculateDeviation();

                if ($item->isLoss()) {
                    $totalDeviationAmount += abs($item->deviation_value);
                    $lossItems[] = $item;

                    // ── Registrar perda no LossControl ──
                    $product = $item->product;
                    LossControl::create([
                        'company_id' => $shift->company_id,
                        'user_id' => $shift->user_id,
                        'product_id' => $productId,
                        'quantity' => abs($item->deviation_quantity),
                        'unit_cost' => $product->unit_price ?? 0,
                        'total_loss_value' => abs($item->deviation_value),
                        'reason' => 'Desvio de inventário em turno',
                        'notes' => "Turno: {$shift->shift_name}, Data: {$shift->shift_date}, Esperado: {$item->expected_quantity}, Contado: {$item->physical_quantity}",
                        'date_occurrence' => $shift->shift_date,
                        'area_id' => $shift->area_id,
                    ]);
                }
            }

            // ── Atualizar total de desvios no turno ──
            $shift->update(['total_deviation_amount' => $totalDeviationAmount]);

            // ── Log das perdas detectadas ──
            if (!empty($lossItems)) {
                Log::warning('Inventory deviations detected during shift close', [
                    'shift_id' => $shift->id,
                    'area_id' => $shift->area_id,
                    'loss_count' => count($lossItems),
                    'total_loss_value' => $totalDeviationAmount,
                ]);
            }
        });
    }

    /**
     * Valida o turno (geralmente feito por um gerente após conferência física).
     */
    public function validateShift(ShiftInventory $shift, string $validatorId, ?string $notes = null): void
    {
        if ($shift->status !== 'fechado') {
            throw new \Exception('Apenas turnos fechados podem ser validados');
        }

        $shift->update([
            'status' => 'validado',
            'validated_by' => $validatorId,
            'validated_at' => now(),
            'notes' => ($shift->notes ?? '') . "\n[VALIDAÇÃO] " . ($notes ?? "Turno validado")
        ]);

        Log::info('shift_validated', [
            'shift_id' => $shift->id,
            'validated_by' => $validatorId,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Analisa o turno com IA para detectar anomalias operacionais.
     * 
     * Detecções:
     * - Desperdício elevado
     * - Food cost anormal
     * - Perdas excessivas
     * - Ruptura de stock
     * - Divergências de inventário
     * - Áreas problemáticas
     * - Consumo suspeito
     */
    public function analyzeWithAI(ShiftInventory $shift): string
    {
        $shiftData = $this->collectShiftAnalyticsData($shift);
        
        $prompt = $this->buildAIAnalysisPrompt($shiftData);
        
        try {
            $analysis = $this->aiService->ask($prompt);
            
            // Log analysis for operational tracking
            Log::info('shift_ai_analysis_completed', [
                'shift_id' => $shift->id,
                'area_id' => $shift->area_id,
                'analysis_length' => strlen($analysis),
            ]);
            
            // Store analysis in shift notes
            $shift->update([
                'notes' => ($shift->notes ?? '') . "\n\n[IA ANALYSIS]\n" . $analysis
            ]);
            
            return $analysis;
        } catch (\Exception $e) {
            Log::error('AI analysis failed for shift', [
                'shift_id' => $shift->id,
                'error' => $e->getMessage(),
            ]);
            
            return "Análise de IA não disponível no momento.";
        }
    }

    /**
     * Coleta dados do turno para análise de IA.
     */
    private function collectShiftAnalyticsData(ShiftInventory $shift): array
    {
        $items = ShiftInventoryItem::where('shift_inventory_id', $shift->id)->get();
        
        $totalLosses = 0;
        $lossCount = 0;
        $deviations = [];
        
        foreach ($items as $item) {
            if ($item->isLoss()) {
                $totalLosses += abs($item->deviation_value);
                $lossCount++;
                
                $deviations[] = [
                    'product' => $item->product->name,
                    'expected' => $item->expected_quantity,
                    'counted' => $item->physical_quantity,
                    'loss_value' => abs($item->deviation_value),
                ];
            }
        }
        
        $area = $shift->area;
        $foodCost = $shift->total_sales_amount > 0 
            ? ($totalLosses / $shift->total_sales_amount) * 100 
            : 0;
        
        return [
            'shift_name' => $shift->shift_name,
            'shift_date' => $shift->shift_date->format('Y-m-d'),
            'area' => $area?->name ?? 'N/A',
            'total_sales' => $shift->total_sales_amount,
            'total_losses' => $totalLosses,
            'loss_count' => $lossCount,
            'food_cost_percentage' => number_format($foodCost, 2),
            'deviations' => $deviations,
        ];
    }

    /**
     * Cria prompt para análise de IA.
     */
    private function buildAIAnalysisPrompt(array $data): string
    {
        $deviationDetails = '';
        foreach ($data['deviations'] as $deviation) {
            $deviationDetails .= "\n  - {$deviation['product']}: Esperado {$deviation['expected']}, Contado {$deviation['counted']}, Perda €{$deviation['loss_value']}";
        }
        
        return <<<PROMPT
Analisa o seguinte relatório de turno operacional e identifica potenciais anomalias ou riscos:

TURNO: {$data['shift_name']}
DATA: {$data['shift_date']}
ÁREA: {$data['area']}
VENDAS TOTAIS: €{$data['total_sales']}
PERDAS TOTAIS: €{$data['total_losses']}
ITENS COM DESVIO: {$data['loss_count']}
FOOD COST %: {$data['food_cost_percentage']}%

DESVIOS DETECTADOS:
{$deviationDetails}

Baseado nesses dados, identifica:
1. Se há desperdício elevado (food cost > 30%)
2. Se há perdas excessivas em áreas específicas
3. Se há padrões de consumo suspeitos
4. Recomendações para evitar futuras perdas
5. Alertas para gerência imediata

Responde de forma concisa e operacional, focando em ações imediatas.
PROMPT;
    }
}
