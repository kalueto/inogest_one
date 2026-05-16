<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'hierarchy_level',
        'is_system',
        'description',
    ];

    protected $casts = [
        'hierarchy_level' => 'integer',
        'is_system'       => 'boolean',
    ];

    // --- Relacionamentos ---

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // --- Helpers de Hierarquia ---

    /**
     * Verifica se este role tem autoridade superior ou igual a outro.
     */
    public function isHigherOrEqual(Role $other): bool
    {
        return $this->hierarchy_level >= $other->hierarchy_level;
    }

    /**
     * Verifica se este role tem autoridade estritamente superior a outro.
     */
    public function isHigherThan(Role $other): bool
    {
        return $this->hierarchy_level > $other->hierarchy_level;
    }

    /**
     * Scope para roles abaixo de um certo nível (subordinados).
     */
    public function scopeSubordinates($query, int $level)
    {
        return $query->where('hierarchy_level', '<', $level);
    }

    /**
     * Busca um role pelo slug.
     */
    public static function findBySlug(string $slug): ?self
    {
        return self::where('slug', $slug)->first();
    }
}
