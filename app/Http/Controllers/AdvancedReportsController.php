<?php

namespace App\Http\Controllers;

use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdvancedReportsController extends Controller
{
    use ResolvesCompanyContext;

    protected $reportService;

    public function __construct(\App\Services\AdvancedReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Listagem de Relatórios Avançados
     */
    public function index(Request $request)
    {
        $reports = [
            [
                'id' => 'formal',
                'title' => 'Compras - Mercado Formal',
                'description' => 'Relatório detalhado de compras agrupado por categorias e fornecedores.',
                'icon' => 'shopping-cart',
                'route' => 'advanced-reports.formal',
            ],
            [
                'id' => 'informal',
                'title' => 'Compras - Mercado Informal',
                'description' => 'Relatório de compras efetuadas via caixa informal (mercados locais).',
                'icon' => 'map-pin',
                'route' => 'advanced-reports.informal',
            ],
            [
                'id' => 'price-updates',
                'title' => 'Atualização de Preços',
                'description' => 'Histórico e variação de preços de produtos ao longo do tempo.',
                'icon' => 'trending-up',
                'route' => 'advanced-reports.price-updates',
            ],
        ];

        return view('advanced-reports.index', compact('reports'));
    }

    /**
     * Relatório de Compras Mercado Formal
     */
    public function formalPurchases(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $report = $this->reportService->getFormalPurchaseReport($companyId, $startDate, $endDate);

        return view('advanced-reports.formal', compact('report', 'startDate', 'endDate'));
    }

    /**
     * Generate PDF for formal report
     */
    public function formalPurchasesPdf(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        
        if (!$companyId) {
            return redirect()->back()->with('error', 'Nenhuma empresa selecionada.');
        }
        
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $report = $this->reportService->getFormalPurchaseReport($companyId, $startDate, $endDate);
        
        $company = \App\Models\Company::find($companyId);
        $companyName = $company ? $company->name : 'Empresa';
        
        return view('advanced-reports.formal-pdf', [
            'report' => $report,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'companyName' => $companyName,
            'generatedAt' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Relatório de Compras Mercado Informal
     */
    public function informalPurchases(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $report = $this->reportService->getInformalPurchaseReport($companyId, $startDate, $endDate);

        return view('advanced-reports.informal', compact('report', 'startDate', 'endDate'));
    }

    /**
     * Generate PDF for informal report
     */
    public function informalPurchasesPdf(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        
        if (!$companyId) {
            return redirect()->back()->with('error', 'Nenhuma empresa selecionada.');
        }
        
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $report = $this->reportService->getInformalPurchaseReport($companyId, $startDate, $endDate);
        
        $company = \App\Models\Company::find($companyId);
        $companyName = $company ? $company->name : 'Empresa';
        
        return view('advanced-reports.informal-pdf', [
            'report' => $report,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'companyName' => $companyName,
            'generatedAt' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Relatório de Atualização de Preços
     */
    public function priceUpdates(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $report = $this->reportService->getPriceUpdateReport($companyId);

        return view('advanced-reports.price-updates', compact('report'));
    }

    /**
     * Exibir um relatório específico (Legacy/Fallback)
     */
    public function show($id)
    {
        if (in_array($id, ['formal', 'informal', 'price-updates'])) {
            return redirect()->route('advanced-reports.' . $id);
        }
        
        $companyId = $this->resolveCompanyId(null, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        return view('advanced-reports.show', compact('id', 'companyId'));
    }

    /**
     * Exportar relatório
     */
    public function export(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        
        $format = $request->get('format', 'pdf');
        $reportId = $request->get('report_id');

        return response()->json([
            'message' => 'Relatório exportado com sucesso',
            'format' => $format,
            'report_id' => $reportId,
        ]);
    }
}
