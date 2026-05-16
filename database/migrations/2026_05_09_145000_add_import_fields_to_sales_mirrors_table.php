<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            // Nome bruto do produto como veio no ficheiro de importação
            $table->string('product_name_raw')->nullable()->after('product_id');
            // Se já foi cruzado com uma ficha técnica e o stock foi abatido
            $table->boolean('bom_matched')->default(false)->after('notes');
            // Data/hora da importação do ficheiro
            $table->string('import_source')->nullable()->after('bom_matched'); // nome do ficheiro importado
        });
    }

    public function down(): void
    {
        Schema::table('sales_mirrors', function (Blueprint $table) {
            $table->dropColumn(['product_name_raw', 'bom_matched', 'import_source']);
        });
    }
};
