<?php

namespace App\Services;

use App\Models\InvoiceItem;
use App\Models\Movement;
use App\Models\Balance;
use App\Models\BalanceTransaction;
use App\Models\CashBox;
use App\Models\Lot;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdvancedReportService
{
    /**
     * Gera o Relatório de Compras - Mercado Formal
     */
    public function getFormalPurchaseReport(string $companyId, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // 1. Obter itens de fatura com relações
        $items = InvoiceItem::where('company_id', $companyId)
            ->whereHas('invoice', function ($q) use ($start, $end) {
                $q->whereBetween('purchase_date', [$start, $end]);
            })
            ->with(['invoice.supplier'])
            ->get();

        // 2. Agrupar por categoria
        $grouped = $items->groupBy(function ($item) {
            return strtoupper($item->category ?? 'OUTROS');
        })->map(function ($categoryItems) {
            $mappedItems = $categoryItems->map(function ($item) {
                return [
                    'designation' => $item->product_name,
                    'quantity_weight' => $item->unit === 'KG' ? $item->quantity : null,
                    'quantity_unit' => $item->unit !== 'KG' ? $item->quantity : null,
                    'unit' => $item->unit,
                    'unit_price' => (float) $item->unit_price,
                    'total_price' => (float) $item->total_price,
                    'supplier' => $item->invoice->supplier->company_name ?? '—',
                ];
            });

            return [
                'items' => $mappedItems,
                'subtotal' => $mappedItems->sum('total_price'),
            ];
        });

        // 3. Obter dados financeiros do Balance
        $balanceData = $this->getFormalBalanceFinancials($companyId, $start, $end);

        return [
            'title' => 'RELATÓRIO DE COMPRAS - MERCADO FORMAL',
            'period' => [
                'start' => $start->format('d/m/Y'),
                'end' => $end->format('d/m/Y'),
            ],
            'categories' => $grouped,
            'total_value' => $grouped->sum('subtotal'),
            'financials' => $balanceData,
        ];
    }

    /**
     * Gera o Relatório do Mercado Informal
     * BUSCA DADOS REAIS DAS TABELAS EXISTENTES
     */
    public function getInformalPurchaseReport(string $companyId, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $results = collect();

        // ============================================================
        // FONTE 1: Compras Informais (informal_purchases)
        // ============================================================
        $informalPurchases = \App\Models\InformalPurchase::where('company_id', $companyId)
            ->whereBetween('created_at', [$start, $end])
            ->with(['transaction', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($informalPurchases as $purchase) {
            $date = $purchase->purchase_date ?? $purchase->created_at;
            
            $results->push([
                'id' => $purchase->id,
                'date' => $date,
                'type' => 'produto',
                'category' => strtoupper($purchase->category ?? 'OUTROS'),
                'designation' => $purchase->product_name,
                'description' => $purchase->product_name,
                'quantity' => $purchase->quantity,
                'unit' => $purchase->unit,
                'quantity_weight' => $purchase->unit === 'kg' ? $purchase->quantity : null,
                'quantity_unit' => $purchase->unit !== 'kg' ? $purchase->quantity : null,
                'unit_price' => (float) $purchase->unit_price,
                'total_price' => (float) $purchase->total_price,
                'amount' => (float) $purchase->total_price,
                'supplier' => $purchase->supplier ?? '—',
                'responsible' => $this->getUserName($purchase->created_by),
                'source' => 'informal_purchases',
            ]);
        }

        // ============================================================
        // FONTE 2: Despesas Operacionais (cash_box_transactions)
        // Buscar transações que não têm informal_purchase associado
        // ============================================================
        $expenses = \App\Models\CashBoxTransaction::where('company_id', $companyId)
            ->where('type', 'compra')
            ->whereBetween('created_at', [$start, $end])
            ->whereDoesntHave('informalPurchase')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($expenses as $expense) {
            $description = str_replace('Compra: ', '', $expense->description);
            
            $results->push([
                'id' => $expense->id,
                'date' => $expense->created_at,
                'type' => 'despesa',
                'category' => $this->detectExpenseCategory($expense->description),
                'designation' => $description,
                'description' => $description,
                'quantity' => null,
                'unit' => null,
                'quantity_weight' => null,
                'quantity_unit' => null,
                'unit_price' => null,
                'total_price' => abs((float) $expense->amount),
                'amount' => abs((float) $expense->amount),
                'supplier' => null,
                'responsible' => $this->getUserName($expense->created_by),
                'source' => 'cash_box_transactions',
            ]);
        }

        // ============================================================
        // BUSCAR DADOS DO CASH BOX (para totais corretos)
        // ============================================================
        $cashBox = \App\Models\CashBox::where('company_id', $companyId)->first();
        
        $totalReceived = 0;
        $totalSpent = 0;
        $currentBalance = 0;
        
        if ($cashBox) {
            $totalReceived = $cashBox->total_received ?? 0;
            $totalSpent = $cashBox->total_spent ?? 0;
            $currentBalance = $cashBox->balance ?? 0;
        } else {
            // Se não houver cash_box, calcular a partir das transações
            $transactions = \App\Models\CashBoxTransaction::where('company_id', $companyId)->get();
            $totalReceived = $transactions->where('type', 'reforco')->sum('amount');
            $totalSpent = abs($transactions->where('type', 'compra')->sum('amount'));
            $currentBalance = $totalReceived - $totalSpent;
        }
        
        // Calcular troco a devolver (se aplicável - valor não gasto)
        $changeToReturn = $totalReceived - $totalSpent;

        // Ordenar por data (mais recente primeiro)
        $sorted = $results->sortByDesc(function ($item) {
            return $item['date'];
        })->values();

        // Agrupar por categoria
        $groupedByCategory = $sorted->groupBy('category')->map(function ($items) {
            return [
                'items' => $items,
                'subtotal' => $items->sum('total_price'),
            ];
        });

        // Separar serviços (despesas)
        $services = $sorted->where('type', 'despesa')->map(function ($item) {
            return [
                'description' => $item['description'],
                'total' => $item['amount'],
                'date' => Carbon::parse($item['date'])->format('d/m/Y'),
            ];
        });

        $totalPurchases = $sorted->where('type', 'produto')->sum('total_price');
        $totalServices = $sorted->where('type', 'despesa')->sum('total_price');

        return [
            'title' => 'RELATÓRIO DO MERCADO INFORMAL',
            'period' => [
                'start' => $start->format('d/m/Y'),
                'end' => $end->format('d/m/Y'),
            ],
            'categories' => $groupedByCategory,
            'services' => $services,
            'items' => $sorted,
            'total_purchases' => $totalPurchases,
            'total_services' => $totalServices,
            'total_value' => $totalPurchases + $totalServices,
            'total_items' => $sorted->count(),
            'total_products' => $sorted->where('type', 'produto')->count(),
            'total_expenses' => $sorted->where('type', 'despesa')->count(),
            'total_quantity' => $sorted->where('type', 'produto')->sum('quantity'),
            // DADOS CORRETOS DO CAIXA
            'cash_box' => [
                'total_received' => $totalReceived,
                'total_spent' => $totalSpent,
                'current_balance' => $currentBalance,
                'change_to_return' => $changeToReturn,
            ],
            'financials' => [
                'total_received' => $totalReceived,
                'total_purchases' => $totalSpent,
                'change' => $changeToReturn,
            ]
        ];
    }

    /**
     * Get user name safely
     */
    protected function getUserName($userId)
    {
        if (!$userId) return 'Sistema';
        
        $user = \App\Models\User::find($userId);
        return $user ? $user->name : 'Utilizador #' . $userId;
    }

    /**
     * Detect expense category from description
     */
    protected function detectExpenseCategory($description)
    {
        $description = strtolower($description);
        
        $keywords = [
            'TRANSPORTE - TÁXI' => ['táxi', 'taxi', 'uber', 'motorista'],
            'TRANSPORTE - FRETE' => ['frete', 'entrega', 'delivery'],
            'INFRAESTRUTURA - ALUGUER' => ['aluguer', 'aluguel', 'renda'],
            'UTILIDADES - ÁGUA' => ['água', 'agua'],
            'UTILIDADES - ENERGIA' => ['luz', 'energia', 'electricidade'],
            'UTILIDADES - INTERNET' => ['internet', 'net', 'fibra'],
            'MANUTENÇÃO' => ['manutenção', 'reparação', 'conserto'],
            'ESCRITÓRIO' => ['papel', 'caneta', 'impressão', 'tinta'],
        ];
        
        foreach ($keywords as $category => $words) {
            foreach ($words as $word) {
                if (str_contains($description, $word)) {
                    return $category;
                }
            }
        }
        
        return 'OUTRAS DESPESAS';
    }

    /**
     * Gera o Relatório de Atualização de Preços
     */
    public function getPriceUpdateReport(string $companyId): array
    {
        // Pega os últimos 2 lotes de cada produto para comparar preços
        $products = Product::where('company_id', $companyId)
            ->with(['lots' => function ($q) {
                $q->orderBy('created_at', 'desc')->take(5);
            }])
            ->get();

        $priceUpdates = $products->map(function ($p) {
            $lots = $p->lots;
            if ($lots->count() < 2) return null;

            $latest = $lots->first();
            $previous = $lots->get(1);

            $diff = $latest->unit_cost - $previous->unit_cost;
            $percent = $previous->unit_cost > 0 ? ($diff / $previous->unit_cost) * 100 : 0;

            return [
                'product_name' => $p->name,
                'category' => $p->category,
                'latest_price' => (float) $latest->unit_cost,
                'previous_price' => (float) $previous->unit_cost,
                'difference' => (float) $diff,
                'percent' => (float) $percent,
                'last_updated' => $latest->created_at->format('d/m/Y'),
                'is_informal' => str_contains($latest->internal_code, 'INF-'),
            ];
        })->filter()->values();

        return [
            'title' => 'RELATÓRIO DE ATUALIZAÇÃO DE PREÇOS',
            'updates' => $priceUpdates,
        ];
    }

    /**
     * Auxiliar para obter dados financeiros do Balance
     */
    private function getFormalBalanceFinancials(string $companyId, Carbon $start, Carbon $end): array
    {
        // Buscar todos os balances no período
        $balances = Balance::where('company_id', $companyId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date', 'asc')
            ->get();

        // Se não houver balances no período, buscar o último anterior
        if ($balances->isEmpty()) {
            $lastBalance = Balance::where('company_id', $companyId)
                ->where('date', '<', $start->toDateString())
                ->orderBy('date', 'desc')
                ->first();
            
            return [
                'initial_balance' => $lastBalance ? (float) $lastBalance->final_balance : 0,
                'transfers' => collect(),
                'total_purchases' => 0,
                'final_balance' => $lastBalance ? (float) $lastBalance->final_balance : 0,
            ];
        }

        // Pegar o saldo inicial do primeiro balance do período
        $firstBalance = $balances->first();
        $lastBalance = $balances->last();
        
        // Buscar transferências (créditos) no período
        $transfers = BalanceTransaction::where('company_id', $companyId)
            ->where('type', 'credit')
            ->whereIn('category', ['DEPOSIT', 'REFILL', 'TRANSFER'])
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->map(fn($t, $index) => [
                'label' => 'VALOR TRANSFERIDO ' . ($index + 1),
                'amount' => (float) $t->amount
            ]);

        // Se não houver transferências nas transactions, buscar nos balances
        if ($transfers->isEmpty()) {
            $totalTransferred = $balances->sum(function($b) {
                return ($b->total_received ?? 0) - ($b->initial_balance ?? 0);
            });
            
            if ($totalTransferred > 0) {
                $transfers = collect([[
                    'label' => 'VALOR TRANSFERIDO',
                    'amount' => $totalTransferred
                ]]);
            }
        }

        // Calcular total de compras do período
        $totalPurchases = $balances->sum('total_purchases');

        return [
            'initial_balance' => (float) $firstBalance->initial_balance,
            'transfers' => $transfers,
            'total_purchases' => $totalPurchases,
            'final_balance' => (float) $lastBalance->final_balance,
        ];
    }
}
