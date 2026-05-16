<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Product;
use App\Models\AreaInventory;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaInventoryController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de Estoque por Área
     */
    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        
        $inventories = AreaInventory::query()
            ->where('company_id', $companyId)
            ->with(['area', 'product'])
            ->paginate(20);

        return view('area-inventory.index', compact('inventories'));
    }

    /**
     * Formulário para adicionar produto a uma área
     */
    public function create(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $areas = Area::query()->where('company_id', $companyId)->active()->get();
        $products = Product::query()->where('company_id', $companyId)->get();

        return view('area-inventory.create', compact('areas', 'products'));
    }

    /**
     * Armazenar ou atualizar estoque na área
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'area_id'    => 'required|exists:areas,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|numeric|min:0',
            'unit'       => 'required|string|max:20',
        ]);

        $inventory = AreaInventory::updateOrCreate(
            [
                'company_id' => $companyId,
                'area_id'    => $validated['area_id'],
                'product_id' => $validated['product_id'],
            ],
            [
                'quantity' => $validated['quantity'],
                'unit'     => $validated['unit'],
            ]
        );

        return redirect()->route('area-inventory.index')
            ->with('success', 'Estoque da área atualizado com sucesso');
    }

    /**
     * Deletar registro de estoque na área
     */
    public function destroy(AreaInventory $areaInventory)
    {
        $areaInventory->delete();

        return redirect()->route('area-inventory.index')
            ->with('success', 'Registro de estoque removido');
    }
}
