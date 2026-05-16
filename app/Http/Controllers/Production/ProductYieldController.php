<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ProductYield;
use App\Models\ProductYieldBase;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductYieldController extends Controller
{
    use ResolvesCompanyContext;

    public function index(Request $request): View
    {
        $companyId = $this->resolveCompanyId($request);

        $yields = ProductYield::with('base')
            ->where('company_id', $companyId)
            ->orderBy('category')
            ->orderBy('product_name')
            ->get()
            ->groupBy('category');

        return view('production.yields.index', compact('yields'));
    }

    public function create(): View
    {
        $baseProducts = ProductYieldBase::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        $categories = [
            'bovino'   => 'Bovino',
            'suino'    => 'Suíno',
            'ave'      => 'Ave',
            'peixe'    => 'Peixe',
            'marisco'  => 'Marisco',
            'legume'   => 'Legume',
            'verdura'  => 'Verdura',
            'outro'    => 'Outro',
        ];

        return view('production.yields.create', compact('baseProducts', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name'       => 'required|string|max:150',
            'product_name_dosed' => 'required|string|max:150',
            'category'           => 'required|string|max:50',
            'family'             => 'nullable|string|max:50',
            'yield_percentage'   => 'required|numeric|between:1,100',
            'portion_grams'      => 'required|numeric|min:0',
            'waste_percentage'   => 'nullable|numeric|between:0,100',
            'base_id'            => 'nullable|uuid',
        ]);

        $companyId = $this->resolveCompanyId($request);

        // Verificar unicidade por empresa
        $exists = ProductYield::where('company_id', $companyId)
            ->where('product_name', $validated['product_name'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', '❌ Já existe um rendimento com este nome de produto.');
        }

        ProductYield::create(array_merge($validated, [
            'id'               => (string) Str::uuid(),
            'company_id'       => $companyId,
            'waste_percentage' => $validated['waste_percentage'] ?? 0,
            'is_custom'        => true,
            'is_active'        => true,
            'created_by'       => auth()->id(),
        ]));

        return redirect()->route('production.yields.index')
            ->with('success', '✅ Rendimento criado com sucesso!');
    }

    public function edit(Request $request, string $id): View
    {
        $companyId = $this->resolveCompanyId($request);
        $yield     = ProductYield::where('company_id', $companyId)->findOrFail($id);

        $categories = [
            'bovino'  => 'Bovino',   'suino'   => 'Suíno',
            'ave'     => 'Ave',      'peixe'   => 'Peixe',
            'marisco' => 'Marisco',  'legume'  => 'Legume',
            'verdura' => 'Verdura',  'outro'   => 'Outro',
        ];

        return view('production.yields.edit', compact('yield', 'categories'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $companyId = $this->resolveCompanyId($request);
        $yield     = ProductYield::where('company_id', $companyId)->findOrFail($id);

        $validated = $request->validate([
            'product_name_dosed' => 'required|string|max:150',
            'category'           => 'required|string|max:50',
            'family'             => 'nullable|string|max:50',
            'yield_percentage'   => 'required|numeric|between:1,100',
            'portion_grams'      => 'required|numeric|min:0',
            'waste_percentage'   => 'nullable|numeric|between:0,100',
        ]);

        $yield->update(array_merge($validated, ['is_custom' => true]));

        return redirect()->route('production.yields.index')
            ->with('success', '✅ Rendimento actualizado com sucesso!');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $companyId = $this->resolveCompanyId($request);
        $yield     = ProductYield::where('company_id', $companyId)->findOrFail($id);
        $yield->delete();

        return redirect()->route('production.yields.index')
            ->with('success', '✅ Rendimento removido.');
    }
}
