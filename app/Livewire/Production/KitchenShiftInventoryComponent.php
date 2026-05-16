<?php

namespace App\Livewire\Production;

use Livewire\Component;
use App\Services\Production\KitchenShiftService;
use App\Models\KitchenShiftInventory;
use App\Models\DosedStock;
use Illuminate\Support\Facades\Auth;

class KitchenShiftInventoryComponent extends Component
{
    public $currentShift = null;
    public $shiftDate = '';
    public $shiftType = 'morning';
    public $foundProducts = [];
    public $leftProducts = [];
    public $wasteProducts = [];
    public $notes = '';
    public $isClosing = false;
    public $summary = null;
    
    protected $rules = [
        'shiftDate' => 'required|date',
        'shiftType' => 'required|in:morning,afternoon,night',
    ];
    
    public function mount()
    {
        $this->shiftDate = now()->format('Y-m-d');
        $this->loadCurrentShift();
    }
    
    public function loadCurrentShift()
    {
        $service = app(KitchenShiftService::class);
        $this->currentShift = $service->getCurrentOpenShift(
            app('current_company_id'),
            $this->shiftDate,
            $this->shiftType
        );
        
        if ($this->currentShift) {
            $this->foundProducts = $this->currentShift->found_products ?? [];
            $this->isClosing = true;
        }
    }
    
    public function openShift()
    {
        $this->validate();
        
        // Carregar produtos disponíveis no estoque (DosedStock)
        $availableProducts = DosedStock::where('company_id', app('current_company_id'))
            ->where('is_active', true)
            ->get();
            
        // Inicializar produtos encontrados (todos com quantidade 0)
        $this->foundProducts = $availableProducts->map(function ($product) {
            return [
                'product_yield_id' => $product->product_yield_id,
                'product_name' => $product->productYield->product_name_dosed ?? 'Produto',
                'quantity' => 0,
                'cost_per_unit' => $product->cost_per_unit,
                'total_cost' => 0,
            ];
        })->toArray();
        
        $this->dispatch('show-products-modal');
    }
    
    public function saveOpenShift()
    {
        // Filtrar produtos com quantidade > 0
        $foundWithQuantity = array_filter($this->foundProducts, function ($product) {
            return ($product['quantity'] ?? 0) > 0;
        });
        
        // Calcular totais
        foreach ($foundWithQuantity as &$product) {
            $product['total_cost'] = ($product['quantity'] ?? 0) * ($product['cost_per_unit'] ?? 0);
        }
        
        $service = app(KitchenShiftService::class);
        
        try {
            $shift = $service->openShift([
                'shift_date' => $this->shiftDate,
                'shift_type' => $this->shiftType,
                'found_products' => array_values($foundWithQuantity),
                'chef_id' => Auth::id(),
            ]);
            
            $this->currentShift = $shift;
            $this->isClosing = true;
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Turno aberto com sucesso!'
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
        $service = app(KitchenShiftService::class);
        
        // Preparar produtos deixados (stock final)
        $leftWithQuantity = array_filter($this->leftProducts, function ($product) {
            return ($product['quantity'] ?? 0) > 0;
        });
        
        // Calcular totais para deixados
        foreach ($leftWithQuantity as &$product) {
            $product['total_cost'] = ($product['quantity'] ?? 0) * ($product['cost_per_unit'] ?? 0);
        }
        
        // Preparar desperdício
        $wasteWithQuantity = array_filter($this->wasteProducts, function ($product) {
            return ($product['quantity'] ?? 0) > 0;
        });
        
        foreach ($wasteWithQuantity as &$product) {
            $product['total_cost'] = ($product['quantity'] ?? 0) * ($product['cost_per_unit'] ?? 0);
        }
        
        try {
            $shift = $service->closeShift($this->currentShift->id, [
                'left_products' => array_values($leftWithQuantity),
                'waste_products' => array_values($wasteWithQuantity),
                'notes' => $this->notes,
            ]);
            
            $this->currentShift = $shift;
            $this->generateSummary();
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Turno fechado com sucesso!'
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
            'produced' => $this->currentShift->total_produced_cost,
            'served' => $this->currentShift->total_served_cost,
            'left' => $this->currentShift->total_left_cost,
            'waste' => $this->currentShift->total_waste_cost,
            'consumption' => $this->currentShift->calculated_consumption,
            'is_balanced' => $this->currentShift->isBalanced(),
            'divergence' => $this->currentShift->getDivergence(),
        ];
    }
    
    public function render()
    {
        return view('livewire.production.kitchen-shift-inventory', [
            'shiftTypes' => [
                'morning' => 'Manhã (06:00 - 14:00)',
                'afternoon' => 'Tarde (14:00 - 22:00)',
                'night' => 'Noite (22:00 - 06:00)',
            ],
        ]);
    }
}
