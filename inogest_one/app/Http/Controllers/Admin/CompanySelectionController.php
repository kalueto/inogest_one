<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanySelectionController extends Controller
{
    /**
     * Mostrar o formulário de seleção de empresa (GET)
     */
    public function showForm(Request $request)
    {
        if (!$request->user()->isSuperAdmin()) {
            abort(403, 'Acesso restrito a Super Administradores.');
        }

        $companies = Company::where('status', 'active')
            ->orderBy('name')
            ->get();

        $selectedCompanyId = session('selected_company_id');

        return view('admin.company-selection', compact('companies', 'selectedCompanyId'));
    }

    /**
     * Processar a seleção de empresa (POST)
     */
    public function select(Request $request)
    {
        if (!$request->user()->isSuperAdmin()) {
            abort(403, 'Acesso restrito a Super Administradores.');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
        ]);

        $company = Company::findOrFail($validated['company_id']);

        // Gravar na sessão
        session(['selected_company_id' => $company->id]);

        // Injetar no container para uso imediato
        app()->instance('current_company_id', (string) $company->id);

        \Log::info('Super Admin selecionou empresa', [
            'user_id' => $request->user()->id,
            'company_id' => $company->id,
            'company_name' => $company->name,
        ]);

        // Redirecionar para cash-boxes ou página anterior
        $redirectTo = $request->input('redirect_to', route('cash-boxes.index'));

        return redirect($redirectTo)->with('success', "Empresa '{$company->name}' selecionada com sucesso!");
    }

    /**
     * Limpar seleção de empresa
     */
    public function clear(Request $request)
    {
        if (!$request->user()->isSuperAdmin()) {
            abort(403);
        }

        session()->forget('selected_company_id');

        return redirect()->back()->with('success', 'Seleção de empresa limpa.');
    }
}
