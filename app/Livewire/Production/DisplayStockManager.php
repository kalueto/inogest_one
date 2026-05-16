<?php

namespace App\Livewire\Production;

use Livewire\Component;
use App\Services\Production\DisplayStockService;
use App\Models\DosedStock;
use App\Models\ProductYield;

class DisplayStockManager extends Component
{
    public $area = 'pastelaria';
    public $displayStock = [];
    public $showTransferModal = false;
    public $selectedProduct = null;
    public $transferQuantity = 1;
    public $transferUnitPrice = 0;
    public $transferLocation = '';
    public $availableDosedStock = [];
    
    protected $listeners = ['refreshStock' => 'loadDisplayStock'];
    
    public function mount()
    {
        $this->loadDisplayStock();
        $this->loadAvailableDosedStock();
    }
    
    public function loadDisplayStock()
    {
        $service = app(DisplayStockService::class);
        $this->displayStock = $service->getDisplayStockByArea(app('current_company_id'), $this->area);
    }
    
    public function loadAvailableDosedStock()
    {
        $companyId = app('current_company_id');
        
        $this->availableDosedStock = DosedStock::where('company_id', $companyId)
            ->where('is_active', true)
            ->where('quantity_units', '>', 0)
            ->with('productYield')
            ->get()
            ->map(function ($stock) {
                return [
                    'id' => $stock->id,
                    'product_name' => $stock->productYield->product_name_dosed ?? 'Produto',
                    'quantity_available' => $stock->quantity_units,
                    'cost_per_unit' => $stock->cost_per_unit,
                ];
            });
    }
    
    public function openTransferModal($productId)
    {
        $this->selectedProduct = collect($this->availableDosedStock)->firstWhere('id', $productId);
        $this->transferQuantity = 1;
        $this->transferUnitPrice = $this->selectedProduct['cost_per_unit'] * 2.5 ?? 0; // Sugestão de preço
        $this->showTransferModal = true;
    }
    
    public function transferToDisplay()
    {
        $this->validate([
            'transferQuantity' => 'required|numeric|min:1',
            'transferUnitPrice' => 'required|numeric|min:0.01',
        ]);
        
        $service = app(DisplayStockService::class);
        
        try {
            $transfer = $service->transferToDisplay([
                'dosed_stock_id' => $this->selectedProduct['id'],
                'quantity' => $this->transferQuantity,
                'area' => $this->area,
                'location' => $this->transferLocation,
                'unit_price' => $this->transferUnitPrice,
            ]);
            
            $this->showTransferModal = false;
            $this->loadDisplayStock();
            $this->loadAvailableDosedStock();
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => "{$this->transferQuantity} unidades transferidas para a vitrine!"
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function updatedArea()
    {
        $this->loadDisplayStock();
    }
    
    public function render()
    {
        return view('livewire.production.display-stock-manager', [
            'areas' => [
                'pastelaria' => 'Pastelaria',
                'bar' => 'Bar',
                'padaria' => 'Padaria',
            ],
        ]);
    }
}
