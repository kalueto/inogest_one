<?php

namespace App\Http\Controllers;

use App\Models\Balance;
use App\Services\AuditService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    use ResolvesCompanyContext;

    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date',   now()->endOfMonth()->toDateString());

        $balances = Balance::byPeriod($startDate, $endDate)
            ->orderBy('date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        // Saldo Inicial do Período: initial_balance do primeiro registo
        $periodInitialBalance = $balances->first()->initial_balance ?? 0;
        
        // Saldo Final do Período: final_balance do último registo
        $periodFinalBalance = $balances->last()->final_balance ?? 0;

        $totals = [
            'total_initial'     => $periodInitialBalance,
            'total_transferred' => $balances->sum('transferred_amount'),
            'total_purchases'   => $balances->sum('total_purchases'),
            'total_final'       => $periodFinalBalance,
            'difference'        => $balances->sum('transferred_amount') - $balances->sum('total_purchases'),
        ];

        // Manter currentBalance para outros fins se necessário, mas o principal para o dashboard será o do período
        $currentBalance = Balance::getLatestFinalBalance($companyId);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $companies = ($user && $user->isSuperAdmin()) ? \App\Models\Company::all() : [];

        // Inverter para exibição na tabela (mais recentes primeiro)
        $balances = $balances->reverse();

        return view('balances.index', compact('balances', 'currentBalance', 'totals', 'startDate', 'endDate', 'companies', 'companyId', 'periodInitialBalance', 'periodFinalBalance'));
    }

    public function create()
    {
        $this->authorizeRole();
        $companyId = $this->resolveCompanyId(null, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);

        $previousBalance = Balance::getLatestFinalBalance($companyId);
        $todayPurchases  = Balance::calculatePurchasesForDate($companyId, now()->toDateString());

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $companies = ($user && $user->isSuperAdmin()) ? \App\Models\Company::all() : [];

        return view('balances.create', compact('previousBalance', 'todayPurchases', 'companies', 'companyId'));
    }

    public function store(Request $request)
    {
        $this->authorizeRole();

        $validated = $request->validate([
            'company_id'         => 'nullable|exists:companies,id',
            'date'               => 'required|date',
            'transferred_amount' => 'required|numeric|min:0',
            'voucher_number'     => 'nullable|string|max:100',
            'voucher_file'       => 'nullable|file|extensions:jpg,jpeg,png,pdf|max:5120',
            'approved_by'        => 'nullable|string|max:100',
            'description'        => 'nullable|string|max:500',
        ]);

        // Resolução de company_id usando o Trait padronizado
        $companyId = $this->resolveCompanyId($request);
        $this->setCompanyContext($companyId);

        $voucherPath = null;
        if ($request->hasFile('voucher_file')) {
            $voucherPath = $request->file('voucher_file')->store('vouchers', 'public');
        }

        DB::transaction(function () use ($validated, $companyId, $voucherPath) {
            // Tentar encontrar registo para o mesmo dia
            $balance = Balance::query()
                ->where('company_id', (string) $companyId)
                ->whereDate('date', $validated['date'])
                ->first();

            $transferredAmount = (float) $validated['transferred_amount'];
            $totalPurchases = Balance::calculatePurchasesForDate($companyId, $validated['date']);

            if ($balance) {
                // Se já existe, somamos o valor transferido ao existente
                $newTransferred = $balance->transferred_amount + $transferredAmount;
                
                $balance->update([
                    'transferred_amount' => $newTransferred,
                    'total_purchases'    => $totalPurchases,
                    'voucher_number'     => $validated['voucher_number'] ?? $balance->voucher_number,
                    'voucher_file'       => $voucherPath ?? $balance->voucher_file,
                    'approved_by'        => $validated['approved_by'] ?? $balance->approved_by,
                    'description'        => $validated['description'] ?? $balance->description,
                ]);
                $balance->recalculateFinal()->save();

                AuditService::recordUpdated($balance, [], "Saldo atualizado via novo registo (vários registos no mesmo dia mesclados)");
            } else {
                // Se não existe, criar novo com encadeamento
                $previousFinalBalance = Balance::getLatestFinalBalance($companyId);
                $initialBalance = $previousFinalBalance;

                $finalBalance = Balance::computeFinalBalance(
                    $initialBalance,
                    $transferredAmount,
                    $totalPurchases
                );

                $balance = Balance::create([
                    'company_id'         => $companyId,
                    'created_by'         => (string) Auth::id(),
                    'date'               => $validated['date'],
                    'initial_balance'    => $initialBalance,
                    'transferred_amount' => $transferredAmount,
                    'total_purchases'    => $totalPurchases,
                    'final_balance'      => $finalBalance,
                    'voucher_number'     => $validated['voucher_number'],
                    'voucher_file'       => $voucherPath,
                    'approved_by'        => $validated['approved_by'],
                    'description'        => $validated['description'],
                ]);

                AuditService::recordRegistered($balance, "Saldo registrado: Inicial {$initialBalance} KZ, Transferido {$transferredAmount} KZ, Compras {$totalPurchases} KZ, Final {$finalBalance} KZ");
            }
        });

        return redirect()->route('balances.index')->with('success', 'Registo de saldo criado com sucesso!');
    }

    public function edit(Balance $balance)
    {
        $this->authorizeRole();
        
        if (!app()->bound('current_company_id')) {
            $this->setCompanyContext($balance->company_id);
        }

        $companyId = $balance->company_id;
        $totalPurchases = Balance::calculatePurchasesForDate($companyId, $balance->date->toDateString());

        $balance->total_purchases = $totalPurchases;
        $balance->final_balance   = Balance::computeFinalBalance(
            $balance->initial_balance,
            $balance->transferred_amount,
            $totalPurchases
        );

        return view('balances.edit', compact('balance'));
    }

    public function update(Request $request, Balance $balance)
    {
        $this->authorizeRole();

        if (!app()->bound('current_company_id')) {
            $this->setCompanyContext($balance->company_id);
        }

        $validated = $request->validate([
            'date'               => 'required|date',
            'initial_balance'    => 'required|numeric|min:0',
            'transferred_amount' => 'required|numeric|min:0',
            'voucher_number'     => 'nullable|string|max:100',
            'voucher_file'       => 'nullable|file|extensions:jpg,jpeg,png,pdf|max:5120',
            'approved_by'        => 'nullable|string|max:100',
            'description'        => 'nullable|string|max:500',
        ]);

        $companyId = $balance->company_id;

        $voucherPath = $balance->voucher_file;
        if ($request->hasFile('voucher_file')) {
            if ($voucherPath) {
                Storage::disk('public')->delete($voucherPath);
            }
            $voucherPath = $request->file('voucher_file')->store('vouchers', 'public');
        }

        DB::transaction(function () use ($validated, $balance, $companyId, $voucherPath) {
            $before = $balance->getAttributes();
            
            $totalPurchases = Balance::calculatePurchasesForDate($companyId, $validated['date']);
            $finalBalance   = Balance::computeFinalBalance(
                (float) $validated['initial_balance'],
                (float) $validated['transferred_amount'],
                $totalPurchases
            );

            $balance->update([
                'date'               => $validated['date'],
                'initial_balance'    => $validated['initial_balance'],
                'transferred_amount' => $validated['transferred_amount'],
                'total_purchases'    => $totalPurchases,
                'final_balance'      => $finalBalance,
                'voucher_number'     => $validated['voucher_number'],
                'voucher_file'       => $voucherPath,
                'approved_by'        => $validated['approved_by'],
                'description'        => $validated['description'],
            ]);

            // AUDITORIA: Balance atualizado
            AuditService::recordUpdated($balance, $before, "Saldo atualizado");
        });

        return redirect()->route('balances.index')->with('success', 'Registo actualizado com sucesso!');
    }

    public function destroy(Balance $balance)
    {
        $this->authorizeRole();
        if ($balance->voucher_file) {
            Storage::disk('public')->delete($balance->voucher_file);
        }
        Balance::destroy($balance->id);
        return redirect()->route('balances.index')->with('success', 'Registo eliminado.');
    }

    public function getPurchasesForDate(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $date      = $request->get('date', now()->toDateString());

        $total           = Balance::calculatePurchasesForDate($companyId, $date);
        $previousBalance = Balance::getLatestFinalBalance($companyId);

        return response()->json([
            'total_purchases'  => $total,
            'previous_balance' => $previousBalance,
            'final_balance'    => Balance::computeFinalBalance($previousBalance, 0, $total),
        ]);
    }

    public function exportPdf(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date',   now()->endOfMonth()->toDateString());

        $balances = Balance::byPeriod($startDate, $endDate)->orderByDesc('date')->get();

        $totals = [
            'total_initial'     => $balances->sum('initial_balance'),
            'total_transferred' => $balances->sum('transferred_amount'),
            'total_purchases'   => $balances->sum('total_purchases'),
            'total_final'       => $balances->sum('final_balance'),
            'difference'        => $balances->sum('transferred_amount') - $balances->sum('total_purchases'),
        ];

        $company = \App\Models\Company::query()->find($companyId);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'balances.exports.pdf',
            compact('balances', 'totals', 'startDate', 'endDate', 'company')
        );

        return $pdf->download('saldos_' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date',   now()->endOfMonth()->toDateString());

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BalanceExport($startDate, $endDate),
            'saldos_' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function authorizeRole(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'gestor', 'super_admin'])) {
            abort(403, 'Sem permissão para esta acção.');
        }
    }
}
