<?php

namespace App\Services;

use App\Models\Balance;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BalanceService
{
    /**
     * Obter ou criar balance para uma data específica
     * 
     * @param string $companyId
     * @param string $date
     * @param float|null $initialBalance
     * @return Balance
     */
    public function getOrCreateForDate(string $companyId, string $date, ?float $initialBalance = null): Balance
    {
        // Tentar encontrar balance existente
        $balance = Balance::where('company_id', $companyId)
            ->whereDate('date', $date)
            ->first();

        if ($balance) {
            return $balance;
        }

        // Se não existe, criar novo
        // Se initialBalance não fornecido, usar saldo final do dia anterior
        if ($initialBalance === null) {
            $initialBalance = $this->getPreviousDayFinalBalance($companyId, $date);
        }

        // Calcular compras do dia
        $totalPurchases = Balance::calculatePurchasesForDate($companyId, $date);

        $balance = Balance::create([
            'company_id' => $companyId,
            'created_by' => auth()->id(),
            'date' => $date,
            'initial_balance' => $initialBalance,
            'transferred_amount' => 0,
            'total_purchases' => $totalPurchases,
            'final_balance' => Balance::computeFinalBalance($initialBalance, 0, $totalPurchases),
        ]);

        return $balance;
    }

    /**
     * Registrar transferência bancária
     * 
     * @param string $companyId
     * @param string $date
     * @param float $amount
     * @param string|null $voucherNumber
     * @param string|null $approvedBy
     * @return Balance
     */
    public function registerTransfer(
        string $companyId, 
        string $date, 
        float $amount,
        ?string $voucherNumber = null,
        ?string $approvedBy = null
    ): Balance {
        return DB::transaction(function () use ($companyId, $date, $amount, $voucherNumber, $approvedBy) {
            $balance = $this->getOrCreateForDate($companyId, $date);

            $balance->addTransfer($amount);

            if ($voucherNumber) {
                $balance->voucher_number = $voucherNumber;
            }

            if ($approvedBy) {
                $balance->approved_by = $approvedBy;
            }

            $balance->save();

            Log::info('Transfer registered', [
                'company_id' => $companyId,
                'date' => $date,
                'amount' => $amount,
                'balance_id' => $balance->id,
            ]);

            return $balance;
        });
    }

    /**
     * Registrar compra (invoice finalizada)
     * 
     * @param string $companyId
     * @param string $date
     * @param float $amount
     * @param string|null $reference
     * @return Balance
     */
    public function registerPurchase(
        string $companyId, 
        string $date, 
        float $amount,
        ?string $reference = null
    ): Balance {
        return DB::transaction(function () use ($companyId, $date, $amount, $reference) {
            $balance = $this->getOrCreateForDate($companyId, $date);

            // Recalculamos o total real das faturas para esta data para evitar duplicação
            // A fatura já foi salva no DB antes desta chamada, então calculatePurchasesForDate a incluirá.
            $totalPurchases = Balance::calculatePurchasesForDate($companyId, $date);
            $balance->total_purchases = $totalPurchases;
            $balance->recalculateFinal();
            $balance->save();

            Log::info('Purchase registered in balance (recalculated)', [
                'company_id' => $companyId,
                'date' => $date,
                'amount_added' => $amount,
                'new_total' => $totalPurchases,
                'reference' => $reference,
                'balance_id' => $balance->id,
            ]);

            return $balance;
        });
    }

    /**
     * Recalcular todos os balances de um período
     * 
     * @param string $companyId
     * @param string $startDate
     * @param string $endDate
     * @return int Número de balances recalculados
     */
    public function recalculatePeriod(string $companyId, string $startDate, string $endDate): int
    {
        $balances = Balance::where('company_id', $companyId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();

        $count = 0;

        foreach ($balances as $balance) {
            // Recalcular compras do dia
            $totalPurchases = Balance::calculatePurchasesForDate($companyId, $balance->date->toDateString());
            $balance->total_purchases = $totalPurchases;
            
            // Recalcular saldo final
            $balance->recalculateFinal();
            $balance->save();

            $count++;
        }

        Log::info('Period recalculated', [
            'company_id' => $companyId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'count' => $count,
        ]);

        return $count;
    }

    /**
     * Obter saldo final do dia anterior
     * 
     * @param string $companyId
     * @param string $date
     * @return float
     */
    private function getPreviousDayFinalBalance(string $companyId, string $date): float
    {
        $previousBalance = Balance::where('company_id', $companyId)
            ->whereDate('date', '<', $date)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->first();

        return $previousBalance ? (float) $previousBalance->final_balance : 0;
    }

    /**
     * Obter resumo financeiro de um período
     * 
     * @param string $companyId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getPeriodSummary(string $companyId, string $startDate, string $endDate): array
    {
        $balances = Balance::where('company_id', $companyId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();

        return [
            'total_initial' => $balances->sum('initial_balance'),
            'total_transferred' => $balances->sum('transferred_amount'),
            'total_purchases' => $balances->sum('total_purchases'),
            'total_final' => $balances->sum('final_balance'),
            'average_daily_purchases' => $balances->count() > 0 ? $balances->avg('total_purchases') : 0,
            'days_with_negative_balance' => $balances->filter(fn($b) => $b->hasNegativeBalance())->count(),
            'count' => $balances->count(),
        ];
    }
}
