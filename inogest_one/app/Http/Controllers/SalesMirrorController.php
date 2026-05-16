<?php

namespace App\Http\Controllers;

use App\Models\BillOfMaterials;
use App\Models\Product;
use App\Models\SalesMirror;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesMirrorController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de relatórios de vendas importados.
     */
    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $mirrors = SalesMirror::where('company_id', $companyId)
            ->with(['product', 'area'])
            ->orderBy('sale_date', 'desc')
            ->paginate(30);

        // Estatísticas rápidas para os KPI cards
        $todayTotal    = SalesMirror::where('company_id', $companyId)->whereDate('sale_date', today())->sum('amount');
        $todayCount    = SalesMirror::where('company_id', $companyId)->whereDate('sale_date', today())->count();
        $noBoMCount    = SalesMirror::where('company_id', $companyId)->where('bom_matched', false)->whereDate('sale_date', today())->count();

        return view('sales-mirror.index', compact('mirrors', 'todayTotal', 'todayCount', 'noBoMCount'));
    }

    /**
     * Formulário de importação do relatório de vendas (CSV/Excel do software de faturação).
     */
    public function create(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $areas = \App\Models\Area::where('company_id', $companyId)->get();
        return view('sales-mirror.create', compact('areas', 'companyId'));
    }

    /**
     * Processa o ficheiro CSV importado.
     *
     * Formato esperado (colunas, case-insensitive):
     *   data | produto | quantidade | valor_total
     *   ou
     *   date | description | qty | total
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $request->validate([
            'sale_date' => 'required|date',
            'area_id'   => 'required|exists:areas,id',
            'file'      => 'required|file|extensions:csv,txt|max:5120',
        ]);

        $file     = $request->file('file');
        $date     = $request->input('sale_date');
        $areaId   = $request->input('area_id');
        $filename = $file->getClientOriginalName();

        try {
            $service = app(\App\Services\Sales\SalesImportService::class);
            $result = $service->import($file, $companyId, Auth::id(), ['sale_date' => $date, 'area_id' => $areaId]);

            if ($result['success']) {
                return redirect()->route('sales-mirror.index')
                    ->with('success', $result['message']);
            }

            return redirect()->back()->with('error', $result['message'] ?? 'Erro na importação.');

        } catch (\Exception $e) {
            Log::error('SalesMirror import error', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Erro ao processar ficheiro: ' . $e->getMessage());
        }
    }

    /**
     * Remove um registo importado.
     */
    public function destroy(SalesMirror $salesMirror)
    {
        $salesMirror->delete();

        return redirect()->route('sales-mirror.index')
            ->with('success', 'Registo removido.');
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    /**
     * Tenta extrair o valor de uma coluna usando uma lista de possíveis nomes.
     */
    private function extractColumn(array $data, array $candidates): ?string
    {
        foreach ($candidates as $key) {
            if (isset($data[$key]) && $data[$key] !== '') {
                return $data[$key];
            }
        }
        return null;
    }
}
