<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\BelongsToCompany;

class Profile extends Model
{
    use HasUuids, SoftDeletes, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'created_by',
        'name',
        'role',
        'description',
        'permissions',
        'is_active',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active'   => 'boolean',
    ];

    // Lista completa de permissões disponíveis no sistema
    public static array $availablePermissions = [
        'criar_produtos'      => 'Criar Produtos',
        'editar_produtos'     => 'Editar Produtos',
        'eliminar_produtos'   => 'Eliminar Produtos',
        'gerir_stock'         => 'Gerir Stock',
        'aprovar_requisicoes' => 'Aprovar Requisições',
        'gerir_saldos'        => 'Gerir Saldos',
        'gerar_relatorios'    => 'Gerar Relatórios',
        'gerir_utilizadores'  => 'Gerir Utilizadores',
        'configurar_sistema'  => 'Configurar Sistema',
        'visualizar_dashboard'=> 'Visualizar Dashboard',
        'exportar_dados'      => 'Exportar Dados',
        'gerir_perfis'        => 'Gerir Perfis',
        'gerir_areas'         => 'Gerir Áreas',
    ];

    // Roles disponíveis
    public static array $roles = [
        'admin'        => 'Administrador',
        'gestor'       => 'Gestor',
        'operador'     => 'Operador',
        'visualizador' => 'Visualizador',
    ];

    // ── Relacionamentos ───────────────────────────────────────────────
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Helpers ───────────────────────────────────────────────────────
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    public function getRoleLabel(): string
    {
        return self::$roles[$this->role] ?? $this->role;
    }

    public function getPermissionsPreviewAttribute(): array
    {
        $perms = $this->permissions ?? [];
        return array_slice($perms, 0, 3);
    }

    public function getExtraPermissionsCountAttribute(): int
    {
        $total = count($this->permissions ?? []);
        return max(0, $total - 3);
    }
}
