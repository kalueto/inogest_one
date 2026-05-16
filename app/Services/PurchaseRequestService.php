<?php

namespace App\Services;

use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Product;
use App\Models\CashBox;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PurchaseRequestService
{
    /**
     * Capturar último preço de um produto
     * Busca na tabela cash_boxes (compras informais) o preço mais recente
     * 
     * @param string $productId
     * @return float
     */
    public function getLastPrice(string $productId): float
    {
        // Buscar último preço na tabela cash_boxes (compras informais)
        $lastPurchase = CashBox::query()->where('product_id', $productId)
            ->where('type', 'saida') // Compras são registradas como saída de caixa
            ->whereNotNull('unit_price')
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastPurchase && $lastPurchase->unit_price > 0) {
            return (float) $lastPurchase->unit_price;
        }

        // Fallback: buscar no cadastro do produto
        $product = Product::query()->find($productId);
        if ($product && $product->unit_price > 0) {
            return (float) $product->unit_price;
        }

        // Se não encontrar, retornar 0
        return 0.00;
    }

    /**
     * Criar nova requisição de compra
     * 
     * @param array $data ['area_id', 'observacoes', 'items' => [['product_id', 'quantity', 'notes']]]
     * @return PurchaseRequest
     * @throws \Exception
     */
    public function createRequest(array $data): PurchaseRequest
    {
        return DB::transaction(function () use ($data) {
            // Criar requisição
            $request = PurchaseRequest::create([
                'area_id' => $data['area_id'],
                'user_id' => Auth::id(),
                'status' => PurchaseRequest::STATUS_PENDENTE,
                'observacoes' => $data['observacoes'] ?? null,
                'total_estimado' => 0, // Será calculado pelos itens
            ]);

            // Processar itens
            $itemsGrouped = $this->groupItemsByProduct($data['items']);

            foreach ($itemsGrouped as $productId => $itemData) {
                // Capturar último preço
                $lastPrice = $this->getLastPrice($productId);

                // Criar item
                PurchaseRequestItem::create([
                    'purchase_request_id' => $request->id,
                    'product_id' => $productId,
                    'quantity' => $itemData['quantity'],
                    'last_price' => $lastPrice,
                    'notes' => $itemData['notes'] ?? null,
                    // subtotal_estimado será calculado automaticamente pelo model
                ]);
            }

            // Recalcular total (já é feito automaticamente pelos eventos do model)
            $request->refresh();

            Log::info('Requisição de compra criada', [
                'request_id' => $request->id,
                'area' => $request->area->name,
                'user' => Auth::user()->name,
                'total' => $request->total_estimado,
                'items_count' => $request->items()->count(),
            ]);

            return $request;
        });
    }

    /**
     * Agrupar itens pelo product_id, somando quantidades duplicadas
     * Previne duplicidade: se o mesmo produto for adicionado 2x, soma as quantidades
     * 
     * @param array $items
     * @return array
     */
    private function groupItemsByProduct(array $items): array
    {
        $grouped = [];

        foreach ($items as $item) {
            $productId = $item['product_id'];

            if (!isset($grouped[$productId])) {
                $grouped[$productId] = [
                    'quantity' => 0,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            // Somar quantidade
            $grouped[$productId]['quantity'] += (float) $item['quantity'];

            // Concatenar notas se houver múltiplas
            if (!empty($item['notes']) && $grouped[$productId]['notes'] !== $item['notes']) {
                $grouped[$productId]['notes'] = trim($grouped[$productId]['notes'] . ' | ' . $item['notes'], ' |');
            }
        }

        return $grouped;
    }

    /**
     * Validar requisição (Gestor de Estoque)
     * 
     * @param PurchaseRequest $request
     * @return bool
     */
    public function validateRequest(PurchaseRequest $request): bool
    {
        if (!$request->isPendente()) {
            throw new \Exception('Apenas requisições pendentes podem ser validadas.');
        }

        $request->update(['status' => PurchaseRequest::STATUS_VALIDADO]);

        Log::info('Requisição validada', [
            'request_id' => $request->id,
            'validated_by' => Auth::user()->name,
        ]);

        return true;
    }

    /**
     * Rejeitar requisição
     * 
     * @param PurchaseRequest $request
     * @param string $motivo
     * @return bool
     */
    public function rejectRequest(PurchaseRequest $request, string $motivo): bool
    {
        if (!$request->isPendente()) {
            throw new \Exception('Apenas requisições pendentes podem ser rejeitadas.');
        }

        $request->update([
            'status' => PurchaseRequest::STATUS_REJEITADO,
            'observacoes' => $request->observacoes . "\n\n[REJEITADO] " . $motivo,
        ]);

        Log::info('Requisição rejeitada', [
            'request_id' => $request->id,
            'rejected_by' => Auth::user()->name,
            'motivo' => $motivo,
        ]);

        return true;
    }

    /**
     * Ajustar quantidade de um item
     * 
     * @param PurchaseRequestItem $item
     * @param float $newQuantity
     * @return bool
     */
    public function adjustItemQuantity(PurchaseRequestItem $item, float $newQuantity): bool
    {
        if ($newQuantity <= 0) {
            throw new \Exception('Quantidade deve ser maior que zero.');
        }

        $item->update(['quantity' => $newQuantity]);
        // subtotal será recalculado automaticamente

        Log::info('Quantidade ajustada', [
            'item_id' => $item->id,
            'product' => $item->product->name,
            'old_quantity' => $item->getOriginal('quantity'),
            'new_quantity' => $newQuantity,
            'adjusted_by' => Auth::user()->name,
        ]);

        return true;
    }

    /**
     * Obter estatísticas de requisições
     * 
     * @return array
     */
    public function getStatistics(): array
    {
        return [
            'pending' => PurchaseRequest::where('status', PurchaseRequest::STATUS_PENDENTE)->count(),
            'validated' => PurchaseRequest::where('status', PurchaseRequest::STATUS_VALIDADO)->count(),
            'rejected' => PurchaseRequest::where('status', PurchaseRequest::STATUS_REJEITADO)->count(),
            'in_plan' => PurchaseRequest::where('status', PurchaseRequest::STATUS_EM_PLANO)->count(),
            'total_pending' => PurchaseRequest::where('status', PurchaseRequest::STATUS_PENDENTE)->sum('total_estimado'),
            'total_month' => PurchaseRequest::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_estimado'),
        ];
    }
}
