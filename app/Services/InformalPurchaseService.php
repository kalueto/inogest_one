<?php

namespace App\Services;

use App\Models\CashBox;
use App\Models\InformalPurchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class InformalPurchaseService
{
    /**
     * Registar uma compra informal no caixa.
     */
    public function registerPurchase(CashBox $cashBox, array $data): InformalPurchase
    {
        return DB::transaction(function () use ($cashBox, $data) {
            $totalPrice = (float) $data['quantity'] * (float) $data['unit_price'];

            // Validar saldo
            if ($cashBox->balance < $totalPrice) {
                throw new Exception('Saldo insuficiente no caixa. Disponível: ' . number_format($cashBox->balance, 2) . ' KZ');
            }

            // Registar compra via método do model
            $transaction = $cashBox->purchaseProduct([
                'product_name' => $data['product_name'],
                'quantity' => (float) $data['quantity'],
                'unit' => $data['unit'],
                'unit_price' => (float) $data['unit_price'],
                'total_price' => $totalPrice,
                'supplier' => $data['supplier'] ?? null,
                'notes' => $data['notes'] ?? null,
            ], $data['observation'] ?? null);

            // Retornar o produto comprado
            return $transaction->informalPurchase;
        });
    }

    /**
     * Listar compras informais de uma caixa.
     */
    public function getPurchases(CashBox $cashBox, array $filters = [])
    {
        $query = InformalPurchase::where('cash_box_id', $cashBox->id);

        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (!empty($filters['supplier'])) {
            $query->where('supplier', 'like', '%' . $filters['supplier'] . '%');
        }

        return $query->latest()->get();
    }

    /**
     * Obter resumo de compras.
     */
    public function getSummary(CashBox $cashBox): array
    {
        $purchases = InformalPurchase::where('cash_box_id', $cashBox->id)->get();

        return [
            'total_purchases' => $purchases->count(),
            'total_spent' => $purchases->sum('total_price'),
            'average_purchase' => $purchases->count() > 0 ? $purchases->sum('total_price') / $purchases->count() : 0,
            'suppliers' => $purchases->groupBy('supplier')->count(),
        ];
    }
}
