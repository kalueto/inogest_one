<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashBoxController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
        $this->middleware(function ($request, $next) {
            if (!in_array(auth()->user()?->role, ['admin', 'gestor', 'super_admin'])) {
                abort(403, 'Acesso restrito a administradores e gestores.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);

        $cashBox = CashBox::where('company_id', $companyId)
            ->where('is_active', true)
            ->first();

        if (!$cashBox) {
            $cashBox = CashBox::create([
                'company_id' => $companyId,
                'name' => 'Caixa Principal',
                'balance' => 0,
                'total_received' => 0,
                'total_spent' => 0,
                'is_active' => true,
            ]);
        }

        $transactions = $cashBox->transactions()
            ->with('createdBy', 'informalPurchase')
            ->latest()
            ->get();

        $companies = auth()->user()->isSuperAdmin() ? \App\Models\Company::all() : [];

        return view('cash-boxes.index', compact(
            'cashBox',
            'transactions',
            'companies'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'observation' => 'nullable|string',
        ]);

        $companyId = $this->resolveCompanyId($request);
        $this->setCompanyContext($companyId);

        try {
            DB::transaction(function () use ($validated, $companyId) {
                $cashBox = CashBox::where('company_id', $companyId)
                    ->where('is_active', true)
                    ->first();

                if (!$cashBox) {
                    $cashBox = CashBox::create([
                        'company_id' => $companyId,
                        'name' => 'Caixa Principal',
                        'balance' => 0,
                        'total_received' => 0,
                        'total_spent' => 0,
                        'is_active' => true,
                    ]);
                }

                $cashBox->addFunds(
                    (float) $validated['amount'],
                    $validated['description'],
                    $validated['observation'] ?? null
                );
            });

            return redirect()->route('cash-boxes.index')
                ->with('success', 'Fundos adicionados com sucesso!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy(CashBox $cashBox)
    {
        $cashBox->delete();
        return redirect()->route('cash-boxes.index')
            ->with('success', 'Transacção eliminada.');
    }

    public function getBalance(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $cashBox = CashBox::where('company_id', $companyId)->where('is_active', true)->first();
        
        return response()->json([
            'balance' => $cashBox?->balance ?? 0,
        ]);
    }
}
