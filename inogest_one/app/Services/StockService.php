<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Movement;
use App\Models\Lot;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class StockService
{
    /**
     * Adicionar stock a partir de uma invoice
     * 
     * @param string $companyId
     * @param Invoice $invoice
     * @param InvoiceItem $item
     * @return Lot
     */
    public function addFromInvoice(string $companyId, Invoice $invoice, InvoiceItem $item): Lot
    {
        return DB::transaction(function () use ($companyId, $invoice, $item) {
            // Encontrar ou criar produto
            $product = Product::where('company_id', $companyId)
                ->where('name', $item->product_name)
                ->first();

            if (!$product) {
                $product = Product::create([
                    'company_id' => $companyId,
                    'name' => $item->product_name,
                    'category' => $item->category ?? 'Outros',
                    'unit' => $item->unit ?? 'Un',
                    'unit_price' => $item->unit_price ?? 0,
                    'min_stock' => $item->minimum_stock ?? 10,
                    'is_active' => true,
                ]);
            }

            // Criar lote
            $lot = Lot::create([
                'company_id' => $companyId,
                'invoice_id' => $invoice->id,
                'product_id' => $product->id,
                'internal_code' => $this->generateLotCode($companyId),
                'initial_quantity' => $item->quantity,
                'current_quantity' => $item->quantity,
                'unit_cost' => $item->unit_price ?? 0,
                'expiration_date' => $item->expiration_date ?? null,
            ]);

            // Registrar movimento de entrada
            $currentStock = $product->lots()->sum('current_quantity');

            Movement::create([
                'company_id' => $companyId,
                'product_id' => $product->id,
                'lot_id' => $lot->id,
                'type' => Movement::TYPE_ENTRY,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price ?? 0,
                'total' => ($item->quantity * ($item->unit_price ?? 0)),
                'balance_after' => $currentStock,
                'reference' => "Fatura: {$invoice->invoice_number}",
                'user_id' => Auth::id(),
            ]);

            Log::info('Stock added from invoice', [
                'company_id' => $companyId,
                'invoice_id' => $invoice->id,
                'product_id' => $product->id,
                'lot_id' => $lot->id,
                'quantity' => $item->quantity,
            ]);

            return $lot;
        });
    }

    /**
     * Remover stock para despacho/saída
     * 
     * @param string $companyId
     * @param int $productId
     * @param float $quantity
     * @param string|null $area
     * @param string|null $reference
     * @param string|null $approvedBy
     * @return array Lotes afetados
     */
    public function removeForDispatch(
        string $companyId,
        int $productId,
        float $quantity,
        ?string $area = null,
        ?string $reference = null,
        ?string $approvedBy = null
    ): array {
        return DB::transaction(function () use ($companyId, $productId, $quantity, $area, $reference, $approvedBy) {
            $product = Product::findOrFail($productId);
            
            if ($product->stock < $quantity) {
                throw new Exception("Stock insuficiente para o produto: {$product->name}. Disponível: {$product->stock}, Solicitado: {$quantity}");
            }

            $remainingToRemove = $quantity;
            $lots = $product->lots()->available()->get();
            $affectedLots = [];

            foreach ($lots as $lot) {
                if ($remainingToRemove <= 0) break;

                $takeFromThisLot = min($lot->current_quantity, $remainingToRemove);
                $lot->decrement('current_quantity', $takeFromThisLot);

                // Registrar movimento
                Movement::create([
                    'company_id' => $companyId,
                    'product_id' => $productId,
                    'lot_id' => $lot->id,
                    'type' => Movement::TYPE_EXIT,
                    'quantity' => $takeFromThisLot,
                    'unit_price' => $lot->unit_cost,
                    'total' => ($takeFromThisLot * $lot->unit_cost),
                    'balance_after' => $product->fresh()->stock,
                    'area_id' => null, // area parameter is now area_id (FK)
                    'reference' => $reference,
                    'approved_by' => $approvedBy,
                    'user_id' => Auth::id(),
                ]);

                $affectedLots[] = [
                    'lot_id' => $lot->id,
                    'lot_code' => $lot->internal_code,
                    'quantity_removed' => $takeFromThisLot,
                    'remaining' => $lot->current_quantity,
                ];

                $remainingToRemove -= $takeFromThisLot;
            }

            Log::info('Stock removed for dispatch', [
                'company_id' => $companyId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'area' => $area,
                'affected_lots' => count($affectedLots),
            ]);

            return $affectedLots;
        });
    }

    /**
     * Remove stock de um produto respeitando a ordem de validade (FEFO).
     * 
     * @deprecated Use removeForDispatch() instead
     */
    public function removeStock(int $productId, float $quantity, string $reference, string $userId)
    {
        return DB::transaction(function () use ($productId, $quantity, $reference, $userId) {
            $product = Product::findOrFail($productId);
            
            if ($product->stock < $quantity) {
                throw new Exception("Stock insuficiente para o produto: {$product->name}");
            }

            $remainingToRemove = $quantity;
            $lots = $product->lots()->available()->get();

            foreach ($lots as $lot) {
                if ($remainingToRemove <= 0) break;

                $takeFromThisLot = min($lot->current_quantity, $remainingToRemove);
                $lot->decrement('current_quantity', $takeFromThisLot);

                Movement::create([
                    'company_id' => $product->company_id,
                    'product_id' => $productId,
                    'lot_id' => $lot->id,
                    'type' => Movement::TYPE_EXIT,
                    'quantity' => $takeFromThisLot,
                    'unit_price' => $lot->unit_cost,
                    'total' => $takeFromThisLot * $lot->unit_cost,
                    'balance_after' => $product->stock,
                    'reference' => $reference,
                    'user_id' => $userId,
                ]);

                $remainingToRemove -= $takeFromThisLot;
            }

            return true;
        });
    }

    /**
     * Gerar código único de lote
     * 
     * @param string $companyId
     * @return string
     */
    private function generateLotCode(string $companyId): string
    {
        return 'LOTE-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    /**
     * Ajustar stock manualmente
     * 
     * @param string $companyId
     * @param int $productId
     * @param int $lotId
     * @param float $newQuantity
     * @param string $reason
     * @return Movement
     */
    public function adjustStock(
        string $companyId,
        int $productId,
        int $lotId,
        float $newQuantity,
        string $reason
    ): Movement {
        return DB::transaction(function () use ($companyId, $productId, $lotId, $newQuantity, $reason) {
            $lot = Lot::findOrFail($lotId);
            $oldQuantity = $lot->current_quantity;
            $difference = $newQuantity - $oldQuantity;

            $lot->current_quantity = $newQuantity;
            $lot->save();

            $product = Product::findOrFail($productId);
            $currentStock = $product->lots()->sum('current_quantity');

            $movement = Movement::create([
                'company_id' => $companyId,
                'product_id' => $productId,
                'lot_id' => $lotId,
                'type' => Movement::TYPE_ADJUSTMENT,
                'quantity' => abs($difference),
                'balance_after' => $currentStock,
                'reference' => $reason,
                'user_id' => Auth::id(),
                'notes' => "Ajuste manual: {$oldQuantity} -> {$newQuantity}",
            ]);

            Log::info('Stock adjusted', [
                'company_id' => $companyId,
                'product_id' => $productId,
                'lot_id' => $lotId,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'difference' => $difference,
            ]);

            return $movement;
        });
    }
}
