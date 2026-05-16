<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Listagem de Fornecedores
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $suppliers = Supplier::query()
            ->search($search)
            ->orderBy('company_name', 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    /**
     * Formulário de Criação
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Armazenar novo fornecedor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'nif' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'bank_name' => 'nullable|string|max:255',
            'agency' => 'nullable|string|max:50',
            'account' => 'nullable|string|max:50',
            'account_digit' => 'nullable|string|max:10',
            'notes' => 'nullable|string',
            'company_id' => 'nullable|uuid',
        ]);

        // Determine company id: prefer explicit selection (for Super Admin), otherwise bound container or user's company
        $requestedCompanyId = $request->input('company_id');
        $containerCompanyId = app()->bound('current_company_id') ? app('current_company_id') : null;
        $userCompanyId = auth()->user()->company_id ?? null;

        $companyId = null;
        if ($requestedCompanyId && auth()->user() && auth()->user()->role === 'super_admin') {
            $companyId = $requestedCompanyId;
        } elseif ($containerCompanyId) {
            $companyId = $containerCompanyId;
        } elseif ($userCompanyId) {
            $companyId = $userCompanyId;
        }

        if (!$companyId) {
            return back()->withErrors(['error' => 'Não foi possível determinar a empresa. Super Admin deve selecionar uma empresa primeiro.'])->withInput();
        }

        // Garantir que o company_id está no container para o BelongsToCompany trait
        app()->instance('current_company_id', (string) $companyId);

        DB::transaction(function () use ($validated, $companyId) {
            // Criar fornecedor
            $supplier = Supplier::create([
                ...$validated,
                'company_id' => $companyId,
                'is_active' => true,
            ]);

            // Registrar histórico (company_id é injectado automaticamente pelo BelongsToCompany trait)
            SupplierHistory::create([
                'supplier_id' => $supplier->id,
                'action' => 'Cadastro inicial',
                'details' => 'Fornecedor criado no sistema.',
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('suppliers.index')
            ->with('success', 'Fornecedor cadastrado com sucesso!');
    }

    /**
     * Detalhes do fornecedor
     */
    public function show(Supplier $supplier)
    {
        $supplier->load(['histories' => function($q) {
            $q->latest()->take(10);
        }]);

        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Formulário de Edição
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Atualizar fornecedor
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'nif' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'bank_name' => 'nullable|string|max:255',
            'agency' => 'nullable|string|max:50',
            'account' => 'nullable|string|max:50',
            'account_digit' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // Garantir que o company_id está no container (pode ser necessário para Super Admin)
        if (!app()->bound('current_company_id')) {
            app()->instance('current_company_id', (string) $supplier->company_id);
        }

        DB::transaction(function () use ($validated, $supplier) {
            $supplier->update($validated);

            // Registrar histórico (company_id é injectado automaticamente pelo BelongsToCompany trait)
            SupplierHistory::create([
                'supplier_id' => $supplier->id,
                'action' => 'Atualização de cadastro',
                'details' => 'Dados do fornecedor atualizados.',
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('suppliers.index')
            ->with('success', 'Fornecedor atualizado com sucesso!');
    }

    /**
     * Remover fornecedor
     */
    public function destroy(Supplier $supplier)
    {
        if (!in_array(auth()->user()->role, ['admin', 'manager', 'super_admin'])) {
            abort(403, 'Sem permissão para esta acção.');
        }

        // Garantir que o company_id está no container (pode ser necessário para Super Admin)
        if (!app()->bound('current_company_id')) {
            app()->instance('current_company_id', (string) $supplier->company_id);
        }

        DB::transaction(function () use ($supplier) {
            $supplier->delete();

            // Registrar histórico (company_id é injectado automaticamente pelo BelongsToCompany trait)
            SupplierHistory::create([
                'supplier_id' => $supplier->id,
                'action' => 'Eliminação',
                'details' => 'Fornecedor removido do sistema.',
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->route('suppliers.index')
            ->with('success', 'Fornecedor removido com sucesso!');
    }
}
