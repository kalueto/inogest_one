<?php

namespace App\Http\Controllers;

use App\Models\ShiftInventory;
use App\Models\Area;
use App\Traits\ResolvesCompanyContext;
use App\Services\ShiftClosingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftInventoryController extends Controller
{
    use ResolvesCompanyContext;

    public function __construct(
        protected ShiftClosingService $shiftClosingService
    ) {}

    /**
     * Listagem de Inventário de Turno
     */
    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        
        $shifts = ShiftInventory::query()
            ->where('company_id', $companyId)
            ->with(['area', 'user'])
            ->orderBy('shift_date', 'desc')
            ->paginate(15);

        return view('shift-inventory.index', compact('shifts'));
    }

    /**
     * Formulário para criar novo inventário de turno (Abertura)
     */
    public function create(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);
        $areas = Area::query()->where('company_id', $companyId)->get();

        return view('shift-inventory.create', compact('areas'));
    }

    /**
     * Armazenar novo inventário
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'shift_name' => 'required|in:' . implode(',', array_keys(ShiftInventory::SHIFTS)),
            'shift_date' => 'required|date',
            'responsible' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $validated['company_id'] = $companyId;
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'aberto';

        ShiftInventory::create($validated);

        return redirect()->route('shift-inventory.index')
            ->with('success', 'Turno aberto com sucesso');
    }

    /**
     * Exibir detalhes
     */
    public function show(ShiftInventory $shiftInventory)
    {
        // Quantas vendas do dia estão importadas (para informar o operador)
        $salesCount = \App\Models\SalesMirror::where('company_id', $shiftInventory->company_id)
            ->whereDate('sale_date', $shiftInventory->shift_date)
            ->count();

        $salesWithBom = \App\Models\SalesMirror::where('company_id', $shiftInventory->company_id)
            ->whereDate('sale_date', $shiftInventory->shift_date)
            ->where('bom_matched', true)
            ->count();

        return view('shift-inventory.show', compact('shiftInventory', 'salesCount', 'salesWithBom'));
    }

    /**
     * Fechar Turno (Gatilho para Consumo Automático)
     */
    public function close(Request $request, ShiftInventory $shiftInventory)
    {
        try {
            $this->shiftClosingService->closeShift($shiftInventory);
            
            return redirect()->route('shift-inventory.show', $shiftInventory)
                ->with('success', 'Turno fechado e consumo de stock processado com sucesso');
        } catch (\Exception $e) {
            \Log::warning('Falha ao fechar turno - Operação abortada e revertida', [
                'shift_id' => $shiftInventory->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Erro ao fechar turno: ' . $e->getMessage());
        }
    }

    /**
     * Validar Turno (Gerente)
     */
    public function validateShift(Request $request, ShiftInventory $shiftInventory)
    {
        try {
            $this->shiftClosingService->validateShift(
                $shiftInventory, 
                Auth::id(), 
                $request->input('validation_notes')
            );
            
            return redirect()->route('shift-inventory.show', $shiftInventory)
                ->with('success', 'Turno validado com sucesso');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao validar turno: ' . $e->getMessage());
        }
    }

    /**
     * Deletar inventário
     */
    public function destroy(ShiftInventory $shiftInventory)
    {
        $shiftInventory->delete();

        return redirect()->route('shift-inventory.index')
            ->with('success', 'Turno removido com sucesso');
    }
}
