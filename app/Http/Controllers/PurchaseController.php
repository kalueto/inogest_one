<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Invoice;
use App\Models\Lot;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|string|max:255',
            'document_number' => 'required|string|unique:invoices',
            'issue_date' => 'required|date',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'expiration_date' => 'nullable|date|after:today',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Criar a Fatura
                $invoice = Invoice::create([
                    'supplier_name' => $request->supplier_name,
                    'document_number' => $request->document_number,
                    'issue_date' => $request->issue_date,
                    'total_amount' => $request->quantity * $request->unit_cost,
                    'created_by' => Auth::id() ?? 1,
                ]);

                // 2. Criar o Lote
                $lot = Lot::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $request->product_id,
                    'internal_code' => 'LOT-' . strtoupper(uniqid()),
                    'initial_quantity' => $request->quantity,
                    'current_quantity' => $request->quantity,
                    'unit_cost' => $request->unit_cost,
                    'expiration_date' => $request->expiration_date,
                ]);

                // 3. Registar Movimento de Entrada
                Movement::create([
                    'product_id' => $request->product_id,
                    'lot_id' => $lot->id,
                    'type' => 'in',
                    'quantity' => $request->quantity,
                    'balance_after' => Product::find($request->product_id)->stock,
                    'reference' => "Entrada via Fatura: {$request->document_number}",
                    'user_id' => Auth::id() ?? 1,
                ]);
            });

            return redirect()->route('products.index')->with('success', 'Compra e Lote registados com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erro ao processar compra: ' . $e->getMessage());
        }
    }
}