<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesImportLog extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'id', 'company_id', 'filename', 'period_start', 'period_end',
        'total_rows', 'imported_rows', 'failed_rows', 'errors', 'status', 'imported_by'
    ];
    
    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'errors' => 'array',
    ];
    
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    
    public function importedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
