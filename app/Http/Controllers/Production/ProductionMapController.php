<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\OperationalArea;
use App\Models\ProductionMap;
use App\Models\ProductYield;
use App\Services\Production\ProductionPlanningService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductionMapController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct(
        protected ProductionPlanningService $planningService
    ) {}

    public function index(Request $request): View
    {
        $companyId = $this->resolveCompanyId($request);
        $date      = $request->get('date', today()->toDateString());
        $shift     = $request->get('shift', 'morning');

        $maps = $this->planningService->getMapForShift($companyId, $date, $shift);

        $products = ProductYield::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('category')
            ->get();

        $areas = OperationalArea::where('company_id', $companyId)
            ->where('is_active', true)
            ->get();

        $recentMaps = $this->planningService->getRecentMaps($companyId, 7);

        $shifts = [
            'morning'   => 'Manhã',
            'afternoon' => 'Tarde',
            'night'     => 'Noite',
        ];

        return view('production.production-map.index', compact(
            'maps', 'products', 'areas', 'date', 'shift', 'shifts', 'recentMaps'
        ));
    }

    /**
     * Planeia a produção para um produto/turno/dia.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'production_date'     => 'required|date',
            'shift'               => 'required|in:morning,afternoon,night',
            'product_yield_id'    => 'required|uuid',
            'planned_units'       => 'required|integer|min:1',
            'operational_area_id' => 'nullable|uuid',
            'observations'        => 'nullable|string|max:500',
        ]);

        try {
            $companyId = $this->resolveCompanyId($request);
            $this->planningService->createOrUpdatePlan($companyId, $validated);

            return redirect()->route('production.map.index', [
                'date'  => $validated['production_date'],
                'shift' => $validated['shift'],
            ])->with('success', '✅ Mapa de Produção actualizado com sucesso!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', '❌ Erro ao criar plano: ' . $e->getMessage());
        }
    }

    /**
     * Encerra o turno com os resultados reais e desperdício.
     */
    public function closeShift(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'actual_units' => 'required|integer|min:0',
            'waste_units'  => 'nullable|integer|min:0',
            'waste_kg'     => 'nullable|numeric|min:0',
            'waste_reason' => 'nullable|string|max:500',
            'observations' => 'nullable|string|max:500',
        ]);

        try {
            $companyId = $this->resolveCompanyId($request);
            $this->planningService->closeShift($id, $companyId, $validated);

            return back()->with('success', '✅ Turno encerrado e desperdício registado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Erro ao encerrar turno: ' . $e->getMessage());
        }
    }
}
