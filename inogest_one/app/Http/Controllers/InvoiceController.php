<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Supplier;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    protected InvoiceService $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        // Carregar fornecedor e itens para a visualização dropdown
        $invoices = Invoice::with(['supplier', 'items'])->latest()->paginate(20);

        return view('invoices.index', compact('invoices', 'search', 'status'));
    }

    public function create()
    {
        $suppliers = Supplier::active()->orderBy('company_name')->get();
        $recentProducts = collect([]);
        return view('invoices.create', compact('suppliers', 'recentProducts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'supplier_id' => 'nullable|string',
            'invoice_number' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
        ]);

        // Log de debug para diagnóstico
        /** @var \App\Models\User $user */
        $user = Auth::user();
        Log::info('DEBUG invoice.store context', [
            'user_id' => Auth::id(),
            'user_role' => $user->role ?? null,
            'user_company_id' => $user->company_id ?? null,
            'is_super_admin' => $user->isSuperAdmin(),
            'request_company_id' => $request->input('company_id'),
            'container_company_id' => app()->bound('current_company_id') ? app('current_company_id') : null,
        ]);

        try {
            $invoice = $this->invoiceService->createWithItems($validated);
            return redirect()->route('invoices.show', $invoice)->with('success', 'Fatura criada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Invoice store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Invoice $invoice)
    {
        // O utilizador solicitou que faturas descontem de Balances, não de CashBoxes.
        // Removendo a consulta de caixas que causava erro por coluna inexistente.
        $cashBoxes = collect([]); 
            
        return view('invoices.show', compact('invoice', 'cashBoxes'));
    }

    public function finalize(Invoice $invoice, Request $request)
    {
        try {
            $this->invoiceService->finalize($invoice, $request->payment_source ?? 'BALANCE', $request->cash_box_id);
            return redirect()->route('invoices.show', $invoice);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Invoice $invoice)
    {
        try {
            $this->invoiceService->cancel($invoice);
            return redirect()->route('invoices.index');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
