<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela raiz do SaaS. Cada empresa é um tenant isolado.
     * Usa UUID para segurança e escalabilidade (padrão SaaS moderno).
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();             // Identificador único (ex: m2j-tech)
            $table->string('nif')->unique()->nullable();  // Número de Identificação Fiscal (Angola)
            $table->string('email')->nullable();          // Email de contacto principal
            $table->string('phone')->nullable();          // Telefone da empresa
            $table->string('logo')->nullable();           // Caminho para o logo

            // Controlo de Plano SaaS
            $table->enum('plan', ['cobre', 'prata', 'ouro', 'platina'])->default('cobre');
            $table->enum('status', ['active', 'trial', 'suspended'])->default('trial');

            // Datas de Controlo de Acesso
            $table->timestamp('subscription_ends_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();

            // Configurações extras (JSON flexível: cores, limites de armazenamento, etc.)
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};