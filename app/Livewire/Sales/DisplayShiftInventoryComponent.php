<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Services\Sales\DisplayShiftService;
use App\Models\DisplayStock;
use Illuminate\Support\Facades\Auth;

class DisplayShiftInventoryComponent extends Component
{
    public $currentShift = null;
    public $shiftDate = '';
    public $shiftType = 'morning';
    public $area = 'pastelaria';
    public $isClosing = false;
    public $foundProducts = [];
    public $leftProducts = [];
    public $wasteProducts = [];
    public $notes = '';
    public $summary = null;
    
    protected $rules = [
        'shiftDate' => 'required|date',
        'shiftType' => 'required|in:morning,afternoon,night',
        'area' => 'required|in:pastelaria,bar,padaria',
    ];
    
    public function mount()
    {
        $this->shiftDate = now()->format('Y-m-d');
        $this->loadCurrentShift();
    }
    
    public function loadCurrentShift()
    {
        $service = app(DisplayShiftService::class);
        $this->currentShift = $service->getCurrentOpenShift(
            app('current_company_id'),
            $this->shiftDate,
            $this->shiftType,
            $this->area
        );
        
        if ($this->currentShift) {
            $this->foundProducts = $this->currentShift->found_products ?? [];
            $this->isClosing = true;
        }
    }
    
    public function openShift()
    {
        $this->validate();
        
        $service = app(DisplayShiftService::class);
        
        try {
            $shift = $service->openShift([
                'shift_date' => $this->shiftDate,
                'shift_type' => $this->shiftType,
                'area' => $this->area,
                'operator_id' => Auth::id(),
            ]);
            
            $this->currentShift = $shift;
            $this->foundProducts = $shift->found_products ?? [];
            $this->isClosing = true;
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Turno da vitrine aberto com sucesso!'
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function closeShift()
    {
        $service = app(DisplayShiftService::class);
        
        // Preparar produtos deixados
        $leftWithValue = [];
        foreach ($this->leftProducts as $product) {
            if (($product['quantity'] ?? 0) > 0) {
                $leftWithValue[] = [
                    'display_stock_id' => $product['display_stock_id'],
                    'product_name' => $product['product_name'],
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['unit_price'],
                    'total_value' => ($product['quantity'] ?? 0) * ($product['unit_price'] ?? 0),
                ];
            }
        }
        
        // Preparar desperdício
        $wasteWithValue = [];
        foreach ($this->wasteProducts as $product) {
            if (($product['quantity'] ?? 0) > 0) {
                $wasteWithValue[] = [
                    'display_stock_id' => $product['display_stock_id'],
                    'product_name' => $product['product_name'],
                    'quantity' => $product['quantity'],
                    'reason' => $product['reason'] ?? 'Vencimento/Quebra',
                    'unit_price' => $product['unit_price'],
                    'total_value' => ($product['quantity'] ?? 0) * ($product['unit_price'] ?? 0),
                ];
            }
        }
        
        try {
            $shift = $service->closeShift($this->currentShift->id, [
                'left_products' => $leftWithValue,
                'waste_products' => $wasteWithValue,
                'notes' => $this->notes,
            ]);
            
            $this->currentShift = $shift;
            $this->generateSummary();
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Turno da vitrine fechado com sucesso!'
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function generateSummary()
    {
        $this->summary = [
            'found' => $this->currentShift->total_found_cost,
            'restocked' => $this->currentShift->total_restocked_cost,
            'registered_sales' => $this->currentShift->registered_sales,
            'left' => $this->currentShift->total_left_cost,
            'waste' => $this->currentShift->total_waste_cost,
            'expected_sales' => $this->currentShift->expected_sales,
            'divergence' => $this->currentShift->divergence,
            'has_divergence' => $this->currentShift->hasDivergence(),
        ];
    }
    
    public function render()
    {
        // Carregar produtos da vitrine para registo de deixados/perdas
        $displayStock = DisplayStock::where('company_id', app('current_company_id'))
            ->where('area', $this->area)
            ->where('is_active', true)
            ->get()
            ->map(function ($stock) {
                return [
                    'display_stock_id' => $stock->id,
                    'product_name' => $stock->productYield->product_name_dosed ?? 'Produto',
                    'quantity' => 0,
                    'unit_price' => $stock->unit_price,
                    'reason' => '',
                ];
            })
            ->toArray();
            
        if (empty($this->leftProducts)) {
            $this->leftProducts = $displayStock;
        }
        
        if (empty($this->wasteProducts)) {
            $this->wasteProducts = $displayStock;
        }
        
        return view('livewire.sales.display-shift-inventory', [
            'shiftTypes' => [
                'morning' => 'Manhã (08:00 - 15:00)',
                'afternoon' => 'Tarde (15:00 - 22:00)',
                'night' => 'Noite (22:00 - 08:00)',
            ],
        ]);
    }
}
