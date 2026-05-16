<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class ShiftInventory extends Model
{
    use HasFactory, SoftDeletes, HasUuids, BelongsToCompany;

    const SHIFTS = [
        'Manhã' => '07:00 - 13:00',
        'Tarde' => '14:00 - 22:00',
    ];

    protected $fillable = [
        'company_id',
        'user_id',
        'area_id',
        'shift_name',
        'shift_date',
        'responsible',
        'status',
        'total_sales_amount',
        'total_deviation_amount',
        'notes',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'shift_date' => 'date',
        'total_sales_amount' => 'decimal:2',
        'total_deviation_amount' => 'decimal:2',
        'validated_at' => 'datetime',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function items()
    {
        return $this->hasMany(ShiftInventoryItem::class);
    }

    public function scopeClosed(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('status', 'fechado');
    }

    public function scopeOpen(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('status', 'aberto');
    }
}
