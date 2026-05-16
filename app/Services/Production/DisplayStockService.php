<?php

namespace App\Services\Production;

use App\Models\DisplayStock;
use App\Models\DisplayTransfer;
use App\Models\DosedStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DisplayStockService
{
    /**
     * Transfere produtos da Camada 2 (DosedStock) para a Camada 3 (DisplayStock)
     */
    public function transferToDisplay(array $data): DisplayTransfer
    {
        return DB::transaction(function () use ($data) {
            $companyId = app('current_company_id');
            
            // Buscar estoque de origem (Camada 2)
            $dosedStock = DosedStock::where('company_id', $companyId)
                ->where('id', $data['dosed_stock_id'])
                ->firstOrFail();
            
            // Verificar se há quantidade suficiente
            if ($dosedStock->quantity_units < $data['quantity']) {
                throw new \Exception("Stock insuficiente na produção. Disponível: {$dosedStock->quantity_units}");
            }
            
            // Buscar ou criar display stock (Camada 3)
            $displayStock = DisplayStock::firstOrCreate(
                [
                    'company_id' => $companyId,
                    'product_yield_id' => $dosedStock->product_yield_id,
                    'area' => $data['area'],
                    'location' => $data['location'] ?? null,
                ],
                [
                    'id' => (string) Str::uuid(),
                    'unit_price' => $data['unit_price'] ?? 0,
                    'min_quantity' => $data['min_quantity'] ?? 5,
                    'quantity' => 0,
                ]
            );
            
            // Calcular custos
            $costPerUnit = $dosedStock->cost_per_unit;
            $totalCost = $data['quantity'] * $costPerUnit;
            
            // 1. DAR BAIXA no estoque da produção (Camada 2)
            $dosedStock->quantity_units -= $data['quantity'];
            $dosedStock->total_value = $dosedStock->quantity_units * $dosedStock->cost_per_unit;
            $dosedStock->save();
            
            // 2. ADICIONAR ao estoque da vitrine (Camada 3)
            $displayStock->addQuantity($data['quantity']);
            
            // 3. REGISTAR transferência
            $transfer = DisplayTransfer::create([
                'id' => (string) Str::uuid(),
                'company_id' => $companyId,
                'dosed_stock_id' => $dosedStock->id,
                'display_stock_id' => $displayStock->id,
                'quantity' => $data['quantity'],
                'unit_cost' => $costPerUnit,
                'total_cost' => $totalCost,
                'transferred_by' => Auth::id(),
                'reason' => $data['reason'] ?? 'Transferência para vitrine',
            ]);
            
            return $transfer;
        });
    }
    
    /**
     * Registra venda da vitrine (baixa no estoque)
     */
    public function sellFromDisplay(string $displayStockId, float $quantity, float $saleValue): void
    {
        DB::transaction(function () use ($displayStockId, $quantity, $saleValue) {
            $displayStock = DisplayStock::findOrFail($displayStockId);
            $displayStock->removeQuantity($quantity);
            
            // Futuro: registar em pos_transactions
        });
    }
    
    /**
     * Obtém stock da vitrine por área
     */
    public function getDisplayStockByArea(string $companyId, string $area): array
    {
        return DisplayStock::where('company_id', $companyId)
            ->where('area', $area)
            ->where('is_active', true)
            ->with('productYield')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_name' => $item->productYield->product_name_dosed ?? 'Produto',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'min_quantity' => $item->min_quantity,
                    'is_below_minimum' => $item->isBelowMinimum(),
                    'expiry_date' => $item->expiry_date?->format('d/m/Y'),
                ];
            })
            ->toArray();
    }
}
