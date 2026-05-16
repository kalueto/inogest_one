<?php

namespace App\Enums;

/**
 * ROLE LEVEL — Inogest-One
 * 
 * Centraliza os níveis de hierarquia organizacional para evitar hardcoding.
 */
enum RoleLevel: int
{
    case SUPER_ADMIN  = 100;
    case PCA          = 90;
    case DIRECTOR     = 80;
    case GESTOR       = 70;
    case SUPERVISOR   = 60;
    case OPERADOR     = 50;
    case AUDITOR      = 40;
    case VISUALIZADOR = 10;
    case PUBLIC      = 0;

    /**
     * Retorna o rótulo amigável para o nível.
     */
    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN  => 'Super Admin',
            self::PCA          => 'PCA',
            self::DIRECTOR     => 'Director',
            self::GESTOR       => 'Gestor',
            self::SUPERVISOR   => 'Supervisor',
            self::OPERADOR     => 'Operador',
            self::AUDITOR      => 'Auditor',
            self::VISUALIZADOR => 'Visualizador',
            self::PUBLIC      => 'Público',
        };
    }
}
