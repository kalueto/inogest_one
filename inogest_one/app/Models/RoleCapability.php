<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleCapability extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'capability',
        'min_hierarchy',
        'description',
    ];

    protected $casts = [
        'min_hierarchy' => 'integer',
    ];

    /**
     * Verifica se um nível de hierarquia tem acesso a esta capability.
     */
    public function isAllowedFor(int $level): bool
    {
        return $level >= $this->min_hierarchy;
    }

    /**
     * Busca uma capability pelo slug.
     */
    public static function findByCapability(string $capability): ?self
    {
        return self::where('capability', $capability)->first();
    }
}
