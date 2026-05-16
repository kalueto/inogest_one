<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\SalesMirror;
use App\Services\Sales\SalesIntegrationService;
use Illuminate\Support\Facades\DB;

class SalesIntegrationStatus extends Component
{
    public $stats = [
        'total_sales' => 0,
        'integrated' => 0,
        'pending' => 0,
        'failed' => 0,
    ];
    
    public $isProcessing = false;
    
    public function mount()
    {
        $this->refreshStats();
    }
    
    public function refreshStats()
    {
        $companyId = auth()->user()->company_id;
        
        $this->stats['total_sales'] = SalesMirror::where('company_id', $companyId)->count();
        
        $this->stats['integrated'] = SalesMirror::where('company_id', $companyId)
            ->where('stock_deducted', true)
            ->count();
            
        $this->stats['pending'] = SalesMirror::where('company_id', $companyId)
            ->where('stock_deducted', false)
            ->whereNull('deduction_errors')
            ->count();
            
        $this->stats['failed'] = SalesMirror::where('company_id', $companyId)
            ->whereNotNull('deduction_errors')
            ->count();
    }
    
    public function processPending()
    {
        $this->isProcessing = true;
        
        try {
            $service = app(SalesIntegrationService::class);
            $results = $service->processPendingSales();
            
            $this->refreshStats();
            
            $message = "Processamento concluído! " . $results['success'] . " integradas, " . $results['failed'] . " falhas.";
            
            if ($results['failed'] > 0) {
                session()->flash('warning', $message);
            } else {
                session()->flash('success', $message);
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao processar: ' . $e->getMessage());
        }
        
        $this->isProcessing = false;
    }
    
    public function render()
    {
        return view('livewire.sales.sales-integration-status')->extends('layouts.app')->section('content');
    }
}
