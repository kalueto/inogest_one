<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CompanySubscription extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'company_id',
        'plan_name',
        'amount',
        'currency',
        'status',
        'starts_at',
        'ends_at',
        'payment_method',
        'invoice_number',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Tabela de preços padrão por plano
     */
    public static function getPlanPrice(string $planName): float
    {
        return match (strtolower($planName)) {
            'basic'      => 25000.00,
            'premium'    => 75000.00,
            'enterprise' => 150000.00,
            default      => 0.00,
        };
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
