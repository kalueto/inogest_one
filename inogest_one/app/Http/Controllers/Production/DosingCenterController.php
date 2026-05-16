<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\DosingBatch;
use App\Models\DosedStock;
use App\Models\Product;
use App\Models\Lot;
use App\Models\OperationalArea;
use App\Models\ProductYield;
use App\Services\Production\DosingService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DosingCenterController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct(
        protected DosingService $dosingService
    ) {}

    public function index(Request $request): View
    {
        $companyId = $this->resolveCompanyId($request);

        $products = ProductYield::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('product_name')
            ->get()
            ->map(function ($product) use ($companyId) {
                // Enriquecer com stock disponível (matéria-prima)
                $rawProduct = Product::where('company_id', $companyId)
                    ->where('name', $product->product_name)
                    ->withSum('lots', 'current_quantity')
                    ->first();
                
                $product->available_stock_kg = $rawProduct ? (float) $rawProduct->lots_sum_current_quantity : 0;
                
                // Custo médio
                $product->raw_cost_per_kg = $rawProduct ? (float) $rawProduct->lots()->where('current_quantity', '>', 0)->avg('unit_cost') : 0;
                if (!$product->raw_cost_per_kg && $rawProduct) {
                    $product->raw_cost_per_kg = (float) $rawProduct->unit_price;
                }

                // Stock de doses prontas
                $product->dosed_stock_units = $this->dosingService->getDosedStockUnits(
                    $product->id,
                    $companyId
                );

                return $product;
            });

        $areas = OperationalArea::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $recentBatches = $this->dosingService->getRecentBatches($companyId, 15);

        return view('production.dosing-center.index', compact('products', 'areas', 'recentBatches'));
    }

    /**
     * Processa a dosagem e redireciona com feedback.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_yield_id'    => 'required|uuid',
            'raw_quantity_kg'     => 'required|numeric|min:0.001',
            'dosed_quantity_units'=> 'nullable|integer|min:0',
            'dosed_quantity_kg'   => 'nullable|numeric|min:0',
            'operational_area_id' => 'nullable|uuid',
            'notes'               => 'nullable|string|max:500',
        ]);

        try {
            $batch = $this->dosingService->processDosing($validated);

            return redirect()->route('production.dosing.index')
                ->with('success', "✅ Dosagem concluída com sucesso! Lote: {$batch->batch_number} — {$batch->dosed_quantity_units} doses registadas.");
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', '❌ Erro ao processar dosagem: ' . $e->getMessage());
        }
    }

    /**
     * Detalhes de um lote de dosagem.
     */
    public function show(Request $request, string $id): View
    {
        $companyId = $this->resolveCompanyId($request);

        $batch = DosingBatch::with(['productYield', 'processedBy', 'dosedStock'])
            ->where('company_id', $companyId)
            ->findOrFail($id);

        return view('production.dosing-center.show', compact('batch'));
    }

    /**
     * API: calcula doses esperadas dado um produto e quantidade bruta.
     */
    public function calculatePreview(Request $request)
    {
        $request->validate([
            'product_yield_id' => 'required|uuid',
            'raw_quantity_kg'  => 'required|numeric|min:0.001',
        ]);

        $companyId = $this->resolveCompanyId($request);
        $yield     = ProductYield::where('company_id', $companyId)
            ->findOrFail($request->product_yield_id);

        $expectedNetKg = $request->raw_quantity_kg * ($yield->yield_percentage / 100);
        $expectedUnits = $yield->portion_grams > 0
            ? (int) floor(($expectedNetKg * 1000) / $yield->portion_grams)
            : 0;
        $wasteKg = $request->raw_quantity_kg - $expectedNetKg;

        $rawProduct = Product::where('company_id', $companyId)
            ->where('name', $yield->product_name)
            ->withSum('lots', 'current_quantity')
            ->first();
            
        $costPerKg = (float) ($rawProduct ? $rawProduct->lots()->where('current_quantity', '>', 0)->avg('unit_cost') : 0);
        if (!$costPerKg && $rawProduct) {
            $costPerKg = (float) $rawProduct->unit_price;
        }
        $totalCost = $request->raw_quantity_kg * $costPerKg;

        return response()->json([
            'expected_net_kg'   => round($expectedNetKg, 3),
            'expected_units'    => $expectedUnits,
            'waste_kg'          => round($wasteKg, 3),
            'yield_pct'         => $yield->yield_percentage,
            'cost_per_unit'     => $expectedUnits > 0 ? round($totalCost / $expectedUnits, 2) : 0,
            'total_cost'        => round($totalCost, 2),
        ]);
    }
}
