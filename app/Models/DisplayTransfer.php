<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DisplayTransfer extends Model
{
    use HasUuids;
    
    protected $table = 'display_transfers';
    
    protected $fillable = [
        'id', 'company_id', 'dosed_stock_id', 'display_stock_id',
        'quantity', 'unit_cost', 'total_cost', 'transferred_by', 'reason'
    ];
    
    protected $casts = [
        'quantity' => 'decimal:0',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    
    public function dosedStock()
    {
        return $this->belongsTo(DosedStock::class);
    }
    
    public function displayStock()
    {
        return $this->belongsTo(DisplayStock::class);
    }
    
    public function transferredBy()
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }
}
