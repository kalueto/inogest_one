<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ResetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminResetController extends Controller
{
    protected $resetService;

    public function __construct(ResetService $resetService)
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\EnsureSuperAdmin::class);
        $this->resetService = $resetService;
    }

    /**
     * Show the reset module UI
     */
    public function index()
    {
        $companies = \App\Models\Company::orderBy('name')->get();
        return view('admin.reset', compact('companies'));
    }

    /**
     * Handle module-specific reset
     */
    public function resetModule(Request $request, string $module)
    {
        $request->validate([
            'confirmation' => 'required|string',
            'company_id' => 'required|exists:companies,id'
        ]);

        if ($request->confirmation !== 'CONFIRMAR RESET') {
            return back()->with('error', 'A confirmação deve ser exatamente "CONFIRMAR RESET".');
        }

        $companyId = $request->company_id;

        try {
            $counts = [];
            switch ($module) {
                case 'stock':
                    $counts = $this->resetService->resetProducts($companyId);
                    break;
                case 'movements':
                    $counts = $this->resetService->resetMovements($companyId);
                    break;
                case 'inventory':
                    $counts = $this->resetService->resetInventory($companyId);
                    break;
                case 'balances':
                    $counts = $this->resetService->resetBalances($companyId);
                    break;
                case 'invoices':
                    $counts = $this->resetService->resetInvoices($companyId);
                    break;
                case 'cashbox':
                    $counts = $this->resetService->resetCashBox($companyId);
                    break;
                default:
                    return back()->with('error', "Módulo '{$module}' não reconhecido.");
            }

            return back()->with('success', "Reset do módulo '{$module}' concluído. Registros afetados: " . count($counts));
        } catch (\Exception $e) {
            \Log::error("Erro ao resetar módulo {$module}: " . $e->getMessage());
            return back()->with('error', 'Erro interno ao processar o reset.');
        }
    }

    /**
     * Handle global reset
     */
    public function resetAll(Request $request)
    {
        $request->validate([
            'confirmation' => 'required|string',
            'company_id' => 'required|exists:companies,id'
        ]);

        if ($request->confirmation !== 'CONFIRMAR RESET') {
            return back()->with('error', 'A confirmação deve ser exatamente "CONFIRMAR RESET".');
        }

        $companyId = $request->company_id;

        try {
            $counts = $this->resetService->resetAll($companyId);
            return back()->with('success', "Reset GLOBAL concluído com sucesso para a empresa ID: {$companyId}.");
        } catch (\Exception $e) {
            \Log::error("Erro ao realizar reset global: " . $e->getMessage());
            return back()->with('error', 'Erro interno ao processar o reset global.');
        }
    }
}
