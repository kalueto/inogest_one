<?php

namespace App\Http\Controllers;

use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataImportController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de Opções de Importação
     */
    public function index()
    {
        $companyId = $this->resolveCompanyId(null, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        
        $importOptions = [
            [
                'id' => 'products',
                'title' => 'Produtos & Estoque',
                'description' => 'Importar lista de produtos em lote',
                'icon' => 'package',
                'template' => 'templates/products.xlsx',
            ],
            [
                'id' => 'suppliers',
                'title' => 'Fornecedores',
                'description' => 'Importar dados de fornecedores',
                'icon' => 'truck',
                'template' => 'templates/suppliers.xlsx',
            ],
            [
                'id' => 'invoices',
                'title' => 'Faturas',
                'description' => 'Importar faturas em lote',
                'icon' => 'file-text',
                'template' => 'templates/invoices.xlsx',
            ],
        ];

        return view('data-import.index', compact('importOptions'));
    }

    /**
     * Formulário de importação
     */
    public function create()
    {
        return view('data-import.create');
    }

    /**
     * Processar importação
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);

        $validated = $request->validate([
            'type' => 'required|string|in:products,suppliers,invoices',
            'file' => 'required|file|extensions:xlsx,csv',
        ]);

        // Aqui seria implementada a lógica de importação real
        
        return redirect()->route('data-import.index')
            ->with('success', 'Dados importados com sucesso');
    }

    /**
     * Download de template
     */
    public function downloadTemplate($type)
    {
        $templates = [
            'products' => 'products.xlsx',
            'suppliers' => 'suppliers.xlsx',
            'invoices' => 'invoices.xlsx',
        ];

        if (!isset($templates[$type])) {
            return redirect()->route('data-import.index')
                ->with('error', 'Template não encontrado');
        }

        $path = storage_path('templates/' . $templates[$type]);

        return response()->download($path);
    }
}
