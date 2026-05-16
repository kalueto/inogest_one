<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabela já recriada correctamente pela migration 000001.
        // Esta migration é mantida apenas para compatibilidade de histórico.
    }

    public function down(): void
    {
        // Não implementa reversão completa para evitar perda de dados
    }
};
