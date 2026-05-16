<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\Sales\SalesImportService;
use App\Models\SalesImportLog;

class SalesImport extends Component
{
    use WithFileUploads;
    
    public $file;
    public $isUploading = false;
    public $importResult = null;
    public $importLogs = [];
    
    protected $rules = [
        'file' => 'required|extensions:xlsx,xls,csv|max:10240', // max 10MB
    ];
    
    public function mount()
    {
        $this->loadImportLogs();
    }
    
    public function loadImportLogs()
    {
        $companyId = auth()->user()->company_id;
        
        $this->importLogs = SalesImportLog::where('company_id', $companyId)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
    }
    
    public function import()
    {
        $this->validate();
        
        $this->isUploading = true;
        
        try {
            $service = app(SalesImportService::class);
            $result = $service->import(
                $this->file,
                auth()->user()->company_id,
                auth()->id()
            );
            
            $this->importResult = $result;
            $this->loadImportLogs();
            
            if ($result['success']) {
                session()->flash('success', $result['message']);
            } else {
                session()->flash('error', $result['message']);
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Erro na importação: ' . $e->getMessage());
        }
        
        $this->isUploading = false;
        $this->reset('file');
    }
    
    public function render()
    {
        return view('livewire.sales.sales-import')->extends('layouts.app')->section('content');
    }
}
