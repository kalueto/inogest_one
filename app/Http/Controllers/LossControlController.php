<?php

namespace App\Http\Controllers;

use App\Models\LossControl;
use App\Models\Product;
use App\Models\Movement;
use App\Models\Lot;
use App\Models\AreaInventory;
use App\Traits\ResolvesCompanyContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LossControlController extends Controller
{
    use ResolvesCompanyContext;

    /**
     * Listagem de Controle de Perdas e KPIs
     */
    public function index(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $currentArea = auth()->user()->getCurrentOperationalArea();
        $context = $request->get('context', $currentArea ? 'production' : 'global');

        // Filtros de Data
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();

        // ── Lógica de Filtragem por Contexto ──
        $applyContextFilter = function ($query) use ($context, $currentArea) {
            if ($context === 'production') {
                if ($currentArea) {
                    $query->where('area_id', $currentArea->id);
                } else {
                    // Se for Super Admin em modo produção sem área selecionada, mostra todas as perdas de áreas
                    $query->whereNotNull('area_id');
                }
            } else {
                // Modo Global (Economato): apenas o que NÃO tem área
                $query->whereNull('area_id');
            }
            return $query;
        };

        // Query Base para KPIs
        $query = LossControl::where('company_id', $companyId)
            ->whereBetween('date_occurrence', [$startDate, $endDate]);
        $query = $applyContextFilter($query);

        // KPIs
        $totalLossValue = $query->sum('total_loss_value');
        $totalLossQuantity = $query->sum('quantity');
        
        $daysInPeriod = max(1, $startDate->diffInDays($endDate) + 1);
        $dailyAverageLoss = $totalLossValue / $daysInPeriod;

        // Dados para o Gráfico
        $chartQuery = LossControl::where('company_id', $companyId)
            ->whereBetween('date_occurrence', [$startDate, $endDate]);
        $chartQuery = $applyContextFilter($chartQuery);

        $chartData = $chartQuery->selectRaw('DATE(date_occurrence) as date, SUM(total_loss_value) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartDates = $chartData->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d/m/Y'))->toJson();
        $chartValues = $chartData->pluck('total')->toJson();

        // Histórico paginado
        $lossesQuery = LossControl::with(['product', 'user'])
            ->where('company_id', $companyId)
            ->whereBetween('date_occurrence', [$startDate, $endDate]);
        $lossesQuery = $applyContextFilter($lossesQuery);

        $losses = $lossesQuery->orderBy('date_occurrence', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)->withQueryString();

        return view('loss-control.index', compact(
            'losses', 'startDate', 'endDate', 'totalLossValue', 
            'totalLossQuantity', 'dailyAverageLoss', 'chartDates', 'chartValues', 'context'
        ));
    }

    /**
     * Formulário para criar novo registro de perda
     */
    public function create(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $currentArea = auth()->user()->getCurrentOperationalArea();

        if ($currentArea) {
            // Se estivermos numa área, mostramos apenas produtos que existem no inventário da área
            $products = Product::where('company_id', $companyId)
                ->whereHas('areaInventories', function($q) use ($currentArea) {
                    $q->where('area_id', $currentArea->id)->where('quantity', '>', 0);
                })
                ->get()
                ->map(function($p) use ($currentArea) {
                    $inv = $p->areaInventories()->where('area_id', $currentArea->id)->first();
                    $p->current_stock = $inv->quantity;
                    return $p;
                });
        } else {
            // Estoque Global (Economato)
            $products = Product::where('company_id', $companyId)
                ->whereHas('lots', function($q) {
                    $q->where('current_quantity', '>', 0);
                })
                ->withSum('lots as current_stock', 'current_quantity')
                ->get();
        }

        return view('loss-control.create', compact('products', 'currentArea'));
    }

    /**
     * Armazenar novo registro de perda e abater stock via FIFO
     */
    public function store(Request $request)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        $currentArea = auth()->user()->getCurrentOperationalArea();

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
            'date_occurrence' => 'required|date',
        ]);

        $product = Product::where('company_id', $companyId)->findOrFail($validated['product_id']);
        $quantityToAbate = $validated['quantity'];

        DB::beginTransaction();
        try {
            $totalCostIncurred = 0;
            $averageUnitCost = 0;

            if ($currentArea) {
                // ── MODO ÁREA: Abate do Inventário da Área ──
                $areaInventory = AreaInventory::where('company_id', $companyId)
                    ->where('area_id', $currentArea->id)
                    ->where('product_id', $product->id)
                    ->first();

                if (!$areaInventory || $areaInventory->quantity < $quantityToAbate) {
                    return back()->withErrors(['quantity' => 'Estoque insuficiente na área ' . $currentArea->name])->withInput();
                }

                $totalCostIncurred = $quantityToAbate * $areaInventory->average_cost;
                $averageUnitCost = $areaInventory->average_cost;

                $areaInventory->decrement('quantity', $quantityToAbate);

                // Registar Movimento de Perda na Área
                Movement::create([
                    'company_id' => $companyId,
                    'product_id' => $product->id,
                    'lot_id' => null,
                    'area_id' => $currentArea->id,
                    'type' => Movement::TYPE_LOSS,
                    'quantity' => $quantityToAbate,
                    'unit_price' => $averageUnitCost,
                    'total' => $totalCostIncurred,
                    'reference' => 'PERDA_AREA',
                    'balance_after' => $areaInventory->quantity,
                    'user_id' => Auth::id(),
                    'notes' => 'Perda registada na área ' . $currentArea->name . ': ' . $validated['reason'],
                ]);

            } else {
                // ── MODO GLOBAL: Lógica FIFO para abate nos lotes (Economato) ──
                $actualStock = $product->lots()->sum('current_quantity');
                if ($actualStock < $quantityToAbate) {
                    return back()->withErrors(['quantity' => 'Estoque global insuficiente.'])->withInput();
                }

                $lots = $product->lots()
                    ->where('current_quantity', '>', 0)
                    ->orderBy('created_at', 'asc')
                    ->lockForUpdate()
                    ->get();

                $remainingToAbate = $quantityToAbate;

                foreach ($lots as $lot) {
                    if ($remainingToAbate <= 0) break;
                    $abateFromThisLot = min($lot->current_quantity, $remainingToAbate);
                    $costFromThisLot = $abateFromThisLot * $lot->unit_cost;
                    $totalCostIncurred += $costFromThisLot;

                    $lot->decrement('current_quantity', $abateFromThisLot);

                    Movement::create([
                        'company_id' => $companyId,
                        'product_id' => $product->id,
                        'lot_id' => $lot->id,
                        'type' => Movement::TYPE_LOSS,
                        'quantity' => $abateFromThisLot,
                        'unit_price' => $lot->unit_cost,
                        'total' => $costFromThisLot,
                        'reference' => 'PERDA_ECONOMATO',
                        'balance_after' => $product->lots()->sum('current_quantity'),
                        'user_id' => Auth::id(),
                        'notes' => 'Registo de perda global: ' . $validated['reason'],
                    ]);

                    $remainingToAbate -= $abateFromThisLot;
                }
                $averageUnitCost = $totalCostIncurred / $quantityToAbate;
            }

            // Criar o registo final no Loss Control (com area_id se existir)
            LossControl::create([
                'company_id' => $companyId,
                'user_id' => Auth::id(),
                'area_id' => $currentArea?->id,
                'product_id' => $product->id,
                'quantity' => $quantityToAbate,
                'unit_cost' => $averageUnitCost,
                'total_loss_value' => $totalCostIncurred,
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
                'date_occurrence' => $validated['date_occurrence'],
            ]);

            DB::commit();

            $msg = $currentArea 
                ? "Perda registada com sucesso na área {$currentArea->name}."
                : "Perda registada com sucesso no Economato.";

            return redirect()->route('loss-control.index')
                ->with('success', $msg . ' Valor: ' . number_format($totalCostIncurred, 2, ',', '.') . ' KZ');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Erro ao registar perda: ' . $e->getMessage());
            return back()->with('error', 'Erro ao processar: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Deletar registro de perda (Não reverte stock nesta versão por segurança fiscal)
     */
    public function destroy(Request $request, LossControl $lossControl)
    {
        $companyId = $this->resolveCompanyId($request, false) ?? (app()->bound('current_company_id') ? app('current_company_id') : null);
        
        if ($lossControl->company_id !== $companyId) {
            abort(403);
        }

        // A perda é apagada dos relatórios, mas o stock NÃO é devolvido automaticamente (regra fiscal).
        $lossControl->delete();

        return redirect()->route('loss-control.index')
            ->with('success', 'Registo de perda removido dos relatórios (o stock abatido mantém-se no histórico).');
    }
}
