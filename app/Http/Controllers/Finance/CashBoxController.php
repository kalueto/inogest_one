<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CashBox;
use App\Models\CashBoxTransaction;
use App\Models\InformalPurchase;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashBoxController extends Controller
{
    /**
     * Middleware para validar company_id (super admin deve ter selecionado uma empresa).
     */
    private function validateCompanyContext()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin() && empty(session('selected_company_id'))) {
            return redirect()->route('admin.company.select.form')
                ->with('warning', 'Selecione uma empresa para continuar.');
        }
    }

    /**
     * Obter company_id do contexto (sessão para super admin, usuário para funcionário).
     */
    private function getCompanyId()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin()) {
            return session('selected_company_id');
        }
        
        return $user->company_id;
    }

    /**
     * Dashboard da caixa única da empresa.
     */
    public function index()
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $companyId = $this->getCompanyId();

        // Buscar ou criar UMA caixa por empresa
        $cashBox = CashBox::firstOrCreate(
            ['company_id' => $companyId],
            [
                'name' => 'Caixa Principal',
                'area' => 'Geral',
                'balance' => 0,
                'total_received' => 0,
                'total_spent' => 0,
                'is_active' => true,
            ]
        );

        // Carregar transações recentes
        $transactions = $cashBox->transactions()
            ->with('createdBy')
            ->latest()
            ->take(50)
            ->get();

        // Carregar compras informais recentes
        $recentPurchases = InformalPurchase::where('company_id', $companyId)
            ->with(['transaction', 'createdBy'])
            ->latest()
            ->take(20)
            ->get();

        return view('finance.cash-boxes.index', compact('cashBox', 'transactions', 'recentPurchases'));
    }

    /**
     * Mostrar formulário de criação.
     */
    public function create()
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $user = Auth::user();
        $companyId = $this->getCompanyId();
        $company = Company::find($companyId);

        return view('finance.cash-boxes.create', compact('company'));
    }

    /**
     * Criar nova caixa.
     */
    public function store(Request $request)
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'area' => 'nullable|string|max:100',
            'initial_balance' => 'nullable|numeric|min:0',
        ]);

        $companyId = $this->getCompanyId();
        $initialBalance = (float) ($validated['initial_balance'] ?? 0);

        $cashBox = CashBox::create([
            'company_id' => $companyId,
            'name' => $validated['name'],
            'area' => $validated['area'],
            'balance' => $initialBalance,
            'total_received' => $initialBalance > 0 ? $initialBalance : 0,
            'total_spent' => 0,
            'is_active' => true,
        ]);

        if ($initialBalance > 0) {
            $cashBox->addFunds(
                $initialBalance,
                'Saldo inicial da caixa',
                'Criação da caixa com saldo inicial'
            );
        }

        return redirect()->route('cash-boxes.index')
            ->with('success', "Caixa '{$cashBox->name}' criada com sucesso!");
    }

    /**
     * Adicionar fundos (reforço).
     */
    public function addFunds(CashBox $cashBox, Request $request)
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:500',
            'observation' => 'nullable|string',
        ]);

        try {
            $cashBox->addFunds(
                (float) $validated['amount'],
                $validated['description'] ?? 'Reforço de caixa',
                $validated['observation'] ?? null
            );

            return redirect()->back()
                ->with('success', 'Fundos adicionados com sucesso! +' . number_format($validated['amount'], 2) . ' KZ');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro: ' . $e->getMessage());
        }
    }

    /**
     * Registar compra de produto informal.
     */
    public function purchaseProduct(CashBox $cashBox, Request $request)
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0.01',
            'supplier' => 'nullable|string|max:255',
            'purchase_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:purchase_date',
            'minimum_stock' => 'nullable|numeric|min:0',
            'batch_code' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'observation' => 'nullable|string',
        ]);

        try {
            $totalPrice = (float) $validated['quantity'] * (float) $validated['unit_price'];

            $transaction = $cashBox->purchaseProduct([
                'product_name' => $validated['product_name'],
                'category' => $validated['category'],
                'quantity' => (float) $validated['quantity'],
                'unit' => $validated['unit'],
                'unit_price' => (float) $validated['unit_price'],
                'total_price' => $totalPrice,
                'supplier' => $validated['supplier'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'expiry_date' => $validated['expiry_date'] ?? null,
                'minimum_stock' => $validated['minimum_stock'] ?? null,
                'batch_code' => $validated['batch_code'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ], $validated['observation'] ?? null);

            return redirect()->back()
                ->with('success', "Produto '{$validated['product_name']}' registado com sucesso! -" . number_format($totalPrice, 2) . ' KZ');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro: ' . $e->getMessage());
        }
    }

    /**
     * Destruir caixa.
     */
    public function destroy(CashBox $cashBox)
    {
        $validation = $this->validateCompanyContext();
        if ($validation) return $validation;

        $cashBox->delete();

        return redirect()->route('cash-boxes.index')
            ->with('success', "Caixa '{$cashBox->name}' eliminada com sucesso!");
    }

    /**
     * API: Obter saldo atual.
     */
    public function getBalance(Request $request)
    {
        $companyId = $this->getCompanyId();
        $cashBoxId = $request->query('cash_box_id');

        if ($cashBoxId) {
            $cashBox = CashBox::where('company_id', $companyId)
                ->where('id', $cashBoxId)
                ->first();

            if (!$cashBox) {
                return response()->json(['error' => 'Caixa não encontrada'], 404);
            }

            return response()->json([
                'balance' => $cashBox->balance,
                'formatted' => number_format($cashBox->balance, 2, ',', '.'),
            ]);
        }

        $totalBalance = CashBox::where('company_id', $companyId)
            ->sum('balance');

        return response()->json([
            'balance' => $totalBalance,
            'formatted' => number_format($totalBalance, 2, ',', '.'),
        ]);
    }
}
