<?php

namespace App\Http\Controllers;

use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataExportController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de Opções de Exportação
     */
    public function index()
    {
        $companyId = $this->resolveCompanyId(null, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        
        $exportOptions = [
            [
                'id' => 'products',
                'title' => 'Produtos & Estoque',
                'description' => 'Exportar lista completa de produtos',
                'icon' => 'package',
            ],
            [
                'id' => 'movements',
                'title' => 'Movimentos',
                'description' => 'Exportar histórico de movimentações',
                'icon' => 'arrow-right-left',
            ],
            [
                'id' => 'suppliers',
                'title' => 'Fornecedores',
                'description' => 'Exportar dados de fornecedores',
                'icon' => 'truck',
            ],
            [
                'id' => 'invoices',
                'title' => 'Faturas',
                'description' => 'Exportar faturas de entrada',
                'icon' => 'file-text',
            ],
        ];

        return view('data-export.index', compact('exportOptions'));
    }

    /**
     * Exportar dados
     */
    public function export(Request $request)
    {
        $type = $request->get('type');
        $format = $request->get('format', 'excel');
        $filename = "export_{$type}_" . now()->format('Ymd_His');

        switch ($type) {
            case 'movements':
                if ($format === 'excel') {
                    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MovementExport([]), $filename . '.xlsx');
                }
                break;
            case 'products':
                if ($format === 'excel') {
                    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\StockExport(), $filename . '.xlsx');
                }
                break;
            case 'suppliers':
                if ($format === 'excel') {
                    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SupplierExport(), $filename . '.xlsx');
                }
                break;
            case 'invoices':
                if ($format === 'excel') {
                    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\InvoiceExport(), $filename . '.xlsx');
                }
                break;
        }

        return redirect()->back()->with('error', 'Lógica de exportação para este tipo/formato ainda não implementada.');
    }
}
