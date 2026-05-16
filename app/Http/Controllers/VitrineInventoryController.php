<?php

namespace App\Http\Controllers;

use App\Models\VitrineInventory;
use App\Services\VitrineTransferService;
use Illuminate\Http\Request;

class VitrineInventoryController extends Controller
{
    public function __construct(
        private VitrineTransferService $vitrineTransferService
    ) {}

    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;
        
        $inventories = VitrineInventory::with(['product', 'area'])
            ->forCompany($companyId)
            ->when($request->area_id, fn($q) => $q->forArea($request->area_id))
            ->when($request->low_stock, fn($q) => $q->lowStock())
            ->when($request->with_sales, fn($q) => $q->withSales())
            ->orderBy('area_id')
            ->orderBy('product_id')
            ->get();

        return response()->json($inventories);
    }

    public function show(VitrineInventory $vitrineInventory)
    {
        $this->authorize('view', $vitrineInventory);
        
        return response()->json($vitrineInventory->load(['product', 'area']));
    }

    public function transferToVitrine(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.001',
            'sale_price' => 'nullable|numeric|min:0',
        ]);

        try {
            $result = $this->vitrineTransferService->transferToVitrine(
                auth()->user()->company_id,
                $validated['area_id'],
                $validated['product_id'],
                $validated['quantity'],
                $validated['sale_price'] ?? null
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function bulkTransfer(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0.001',
            'products.*.sale_price' => 'nullable|numeric|min:0',
        ]);

        $results = $this->vitrineTransferService->bulkTransferToVitrine(
            auth()->user()->company_id,
            $validated['area_id'],
            $validated['products']
        );

        return response()->json($results);
    }

    public function recordSale(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.001',
            'sale_price' => 'required|numeric|min:0',
            'deduct_ingredients' => 'boolean',
        ]);

        try {
            $result = $this->vitrineTransferService->recordSale(
                auth()->user()->company_id,
                $validated['area_id'],
                $validated['product_id'],
                $validated['quantity'],
                $validated['sale_price'],
                $validated['deduct_ingredients'] ?? true
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function updateSalePrice(Request $request, VitrineInventory $vitrineInventory)
    {
        $this->authorize('update', $vitrineInventory);

        $validated = $request->validate([
            'sale_price' => 'required|numeric|min:0',
        ]);

        $vitrineInventory->update($validated);

        return response()->json($vitrineInventory);
    }
}
