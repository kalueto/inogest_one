<?php

namespace App\Services;

use App\Models\InternalRequest;
use App\Models\AreaInventory;
use App\Models\Movement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AreaTransferService
{
    public function __construct(
        protected StockService $stockService,
        protected AuditService $auditService
    ) {}

    /**
     * Transfere produtos do economato para área de destino.
     * 
     * NOTA: Este método é hoje integrado ao InternalRequestController::approve()
     * com o fluxo completo de transação. Mantém-se aqui para referência de
     * reutilização em outros contextos.
     * 
     * Executa em transação atômica.
     */
    public function transferFromEconomato(InternalRequest $request): void
    {
        if ($request->status !== 'approved') {
            throw new \Exception('Apenas requisições aprovadas podem ser transferidas');
        }

        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item->product_id);
                
                // 1. Subtrai do estoque central (economato) usando removeForDispatch
                $this->stockService->removeForDispatch(
                    $request->company_id,
                    $item->product_id,
                    $item->quantity_approved,
                    area: null,
                    reference: "REQ-{$request->id}",
                    approvedBy: $request->approved_by
                );
                
                // 2. Adiciona no inventário da área destino
                $areaInventory = AreaInventory::firstOrCreate(
                    [
                        'company_id' => $request->company_id,
                        'area_id' => $request->area_id,
                        'product_id' => $item->product_id,
                    ],
                    [
                        'quantity' => 0,
                        'unit' => $product->unit,
                        'average_cost' => $product->unit_price ?? 0,
                    ]
                );
                
                $areaInventory->addStock(
                    $item->quantity_approved,
                    $product->unit_price ?? 0
                );
                
                // 3. Registra movimento de transferência
                Movement::create([
                    'company_id' => $request->company_id,
                    'type' => Movement::TYPE_TRANSFER,
                    'area_id' => $request->area_id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity_approved,
                    'unit_price' => $product->unit_price ?? 0,
                    'total' => $item->quantity_approved * ($product->unit_price ?? 0),
                    'reference' => "REQ-{$request->id}",
                    'notes' => "Transferência de economato para {$request->area->name}",
                ]);
                
                Log::info("Transferido {$item->quantity_approved} {$product->unit} de {$product->name} para área {$request->area->name}");
            }
            
            // 4. Atualiza status da requisição
            $request->update(['status' => 'entregue']);
            
            // 5. Auditoria
            Log::info('internal_request_transferred', [
                'request_id' => $request->id,
                'before'     => ['status' => 'approved'],
                'after'      => ['status' => 'entregue'],
            ]);
        });
    }

    /**
     * Transfere produtos entre duas áreas.
     * 
     * Fluxo completo:
     * 1. Remove de área origem (com lock)
     * 2. Adiciona em área destino
     * 3. Registra movimentos de saída e entrada
     * 4. Auditoria
     */
    public function transferBetweenAreas(
        string $companyId,
        string $fromAreaId,
        string $toAreaId,
        string $productId,
        float $quantity,
        string $notes = null
    ): void {
        DB::transaction(function () use ($companyId, $fromAreaId, $toAreaId, $productId, $quantity, $notes) {
            $product = Product::findOrFail($productId);
            
            // 1. Remove da área origem
            $fromInventory = AreaInventory::where('area_id', $fromAreaId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();
            
            $fromInventory->removeStock($quantity);
            
            // 2. Adiciona na área destino
            $toInventory = AreaInventory::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'area_id' => $toAreaId,
                    'product_id' => $productId,
                ],
                [
                    'quantity' => 0,
                    'unit' => $product->unit,
                    'average_cost' => $fromInventory->average_cost,
                ]
            );
            
            $toInventory->addStock($quantity, $fromInventory->average_cost);
            
            // 3. Registra movimentos
            Movement::create([
                'company_id' => $companyId,
                'type' => Movement::TYPE_TRANSFER,
                'area_id' => $fromAreaId,
                'product_id' => $productId,
                'quantity' => -$quantity,
                'unit_price' => $fromInventory->average_cost,
                'total' => -($quantity * $fromInventory->average_cost),
                'reference' => "TRANSFER-AREA",
                'notes' => $notes ?? "Transferência entre áreas (saída)",
            ]);
            
            Movement::create([
                'company_id' => $companyId,
                'type' => Movement::TYPE_TRANSFER,
                'area_id' => $toAreaId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $fromInventory->average_cost,
                'total' => $quantity * $fromInventory->average_cost,
                'reference' => "TRANSFER-AREA",
                'notes' => $notes ?? "Transferência entre áreas (entrada)",
            ]);
        });
    }

    /**
     * Retorna resumo de estoque por área.
     */
    public function getAreaStockSummary(string $areaId): array
    {
        $inventories = AreaInventory::with('product')
            ->byArea($areaId)
            ->withValue()
            ->get();
        
        return [
            'total_items' => $inventories->count(),
            'total_value' => $inventories->sum('total_value'),
            'low_stock_items' => $inventories->filter->isLowStock()->count(),
            'items' => $inventories->map(fn($inv) => [
                'product_name' => $inv->product->name,
                'quantity' => $inv->quantity,
                'unit' => $inv->unit,
                'average_cost' => $inv->average_cost,
                'total_value' => $inv->total_value,
                'is_low_stock' => $inv->isLowStock(),
            ]),
        ];
    }
}
