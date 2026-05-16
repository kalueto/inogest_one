<?php

namespace App\Http\Controllers;

use App\Models\BillOfMaterials;
use App\Models\BomItem;
use App\Models\Area;
use App\Imports\BomImport;
use App\Exports\BomExport;
use App\Services\AuditService;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class BomController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct() {}

    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        
        $query = BillOfMaterials::query()->with(['items', 'area', 'creator'])
            ->where('company_id', $companyId);

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('area_id')) {
            $query->byArea($request->area_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $boms = $query->latest()->paginate(20);
        $areas = Area::query()->where('company_id', $companyId)->get();

        return view('bom.index', compact('boms', 'areas'));
    }

    public function show(BillOfMaterials $bom)
    {
        $bom->load(['items.product', 'area', 'creator']);
        return view('bom.show', compact('bom'));
    }

    public function create()
    {
        $areas = Area::where('company_id', Auth::user()->company_id)->get();
        return view('bom.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'area_id' => 'nullable|exists:areas,id',
            'portion_quantity' => 'required|numeric|min:1',
            'selling_price' => 'required|numeric|min:0',
            'preparation_method' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity_used' => 'required|numeric|min:0',
            'items.*.gross_weight' => 'required|numeric|min:0',
            'items.*.net_weight' => 'required|numeric|min:0',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $bom = BillOfMaterials::create([
            'company_id' => Auth::user()->company_id,
            'created_by' => Auth::id(),
            'area_id' => $validated['area_id'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'portion_quantity' => $validated['portion_quantity'],
            'selling_price' => $validated['selling_price'],
            'preparation_method' => $validated['preparation_method'],
            'recipe_date' => now(),
            'version' => 1,
            'is_active' => true,
        ]);

        foreach ($validated['items'] as $index => $itemData) {
            BomItem::create([
                'company_id' => Auth::user()->company_id,
                'bom_id' => $bom->id,
                'product_id' => BomItem::resolveProductId(Auth::user()->company_id, $itemData['product_name']),
                'product_name' => $itemData['product_name'],
                'quantity_used' => $itemData['quantity_used'],
                'gross_weight' => $itemData['gross_weight'],
                'net_weight' => $itemData['net_weight'],
                'unit' => $itemData['unit'],
                'unit_price' => $itemData['unit_price'],
                'sort_order' => $index,
            ]);
        }

        AuditService::record($bom, 'created', null, null, $bom->toArray(), 'BOM criada');

        return redirect()->route('bom.show', $bom)->with('success', 'Ficha técnica criada com sucesso!');
    }

    public function edit(BillOfMaterials $bom)
    {
        $bom->load('items');
        $areas = Area::where('company_id', Auth::user()->company_id)->get();
        return view('bom.edit', compact('bom', 'areas'));
    }

    public function update(Request $request, BillOfMaterials $bom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'area_id' => 'nullable|exists:areas,id',
            'portion_quantity' => 'required|numeric|min:1',
            'selling_price' => 'required|numeric|min:0',
            'preparation_method' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity_used' => 'required|numeric|min:0',
            'items.*.gross_weight' => 'required|numeric|min:0',
            'items.*.net_weight' => 'required|numeric|min:0',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $oldData = $bom->toArray();

        $bom->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'area_id' => $validated['area_id'],
            'portion_quantity' => $validated['portion_quantity'],
            'selling_price' => $validated['selling_price'],
            'preparation_method' => $validated['preparation_method'],
        ]);

        $bom->items()->delete();

        foreach ($validated['items'] as $index => $itemData) {
            BomItem::create([
                'company_id' => Auth::user()->company_id,
                'bom_id' => $bom->id,
                'product_id' => BomItem::resolveProductId(Auth::user()->company_id, $itemData['product_name']),
                'product_name' => $itemData['product_name'],
                'quantity_used' => $itemData['quantity_used'],
                'gross_weight' => $itemData['gross_weight'],
                'net_weight' => $itemData['net_weight'],
                'unit' => $itemData['unit'],
                'unit_price' => $itemData['unit_price'],
                'sort_order' => $index,
            ]);
        }

        AuditService::record($bom->fresh(), 'updated', null, $oldData, $bom->fresh()->toArray(), 'BOM atualizada');

        return redirect()->route('bom.show', $bom)->with('success', 'Ficha técnica atualizada com sucesso!');
    }

    public function destroy(BillOfMaterials $bom)
    {
        AuditService::record($bom, 'deleted', null, $bom->toArray(), null, 'BOM eliminada');
        $bom->delete();

        return redirect()->route('bom.index')->with('success', 'Ficha técnica excluída com sucesso!');
    }

    public function duplicate(BillOfMaterials $bom)
    {
        $newBom = $bom->replicate();
        $newBom->name = $bom->name . ' (Cópia)';
        $newBom->version = 1;
        $newBom->created_by = Auth::id();
        $newBom->save();

        foreach ($bom->items as $item) {
            $newItem = $item->replicate();
            $newItem->bom_id = $newBom->id;
            $newItem->save();
        }

        AuditService::record($newBom, 'duplicated', null, null, $newBom->toArray(), 'BOM duplicada');

        return redirect()->route('bom.show', $newBom)->with('success', 'Ficha técnica duplicada com sucesso!');
    }

    public function importForm()
    {
        $areas = Area::query()->where('company_id', Auth::user()->company_id)->get();
        return view('bom.import', compact('areas'));
    }

    public function downloadTemplate()
    {
        $headers = [
            ['nome_do_prato', 'categoria', 'porcoes', 'ingrediente', 'quantidade', 'unidade', 'preco_unitario', 'preco_venda', 'modo_preparo']
        ];

        return Excel::download(new class($headers) implements \Maatwebsite\Excel\Concerns\FromArray {
            protected $data;
            public function __construct(array $data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        }, 'modelo_fichas_tecnicas.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|extensions:xlsx,xls,csv',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $importer = new BomImport(Auth::user()->company_id, Auth::id(), $request->area_id);
        
        Excel::import($importer, $request->file('file'));

        Log::info('BOM import', [
            'file'     => $request->file('file')->getClientOriginalName(),
            'imported' => $importer->getImported(),
            'skipped'  => $importer->getSkipped(),
            'errors'   => $importer->getErrors(),
        ]);

        $message = "Importação concluída: {$importer->getImported()} fichas importadas";
        
        if ($importer->getSkipped() > 0) {
            $message .= ", {$importer->getSkipped()} ignoradas";
        }
        
        if (!empty($importer->getErrors())) {
            return redirect()->route('bom.index')
                ->with('warning', $message)
                ->with('import_errors', $importer->getErrors());
        }

        return redirect()->route('bom.index')->with('success', $message);
    }

    public function export()
    {
        Log::info('BOM export', ['user' => Auth::id(), 'date' => now()->toDateString()]);

        return Excel::download(
            new BomExport(Auth::user()->company_id),
            'fichas_tecnicas_' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
