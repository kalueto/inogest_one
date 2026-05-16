<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            // responsible_id é nullable para evitar o problema "ovo ou galinha"
            // (criamos a área primeiro, depois atribuímos um responsável)
            $table->uuid('responsible_id')->nullable();
            $table->decimal('budget', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // FK para users adicionada após a tabela users já existir
            $table->foreign('responsible_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
