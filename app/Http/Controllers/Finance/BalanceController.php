<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Services\FinancialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    protected FinancialService $financialService;

    public function __construct(FinancialService $financialService)
    {
        $this->financialService = $financialService;
    }

    /**
     * Listar saldos (períodos).
     */
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $balances = Balance::where('company_id', $companyId)
            ->with(['creator', 'approver'])
            ->latestPeriod()
            ->paginate(20);

        $currentBalance = $this->financialService->getCurrentBalance($companyId);

        return view('finance.balances.index', compact('balances', 'currentBalance'));
    }

    /**
     * Depositar fundos no saldo.
     */
    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|max:100',
        ]);

        try {
            $companyId = Auth::user()->company_id;

            $voucherPath = null;
            if ($request->hasFile('voucher')) {
                $voucherPath = $request->file('voucher')->store('vouchers', 'public');
            }

            $transaction = $this->financialService->depositToBalance(
                $companyId,
                (float) $validated['amount'],
                $validated['description'] ?? 'Depósito no saldo principal',
                $voucherPath,
                $validated['payment_method'] ?? null
            );

            return redirect()->back()
                ->with('success', 'Depósito realizado com sucesso! +' . number_format($transaction->amount, 2) . ' KZ');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao realizar depósito: ' . $e->getMessage());
        }
    }

    /**
     * Bloquear um período.
     */
    public function lock(Balance $balance)
    {
        if (!$balance->canBeEdited()) {
            return redirect()->back()->with('error', 'Este saldo já está bloqueado.');
        }

        $balance->lock();

        return redirect()->back()
            ->with('success', 'Período ' . $balance->period . ' bloqueado com sucesso!');
    }
}
