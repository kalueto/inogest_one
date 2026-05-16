<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nome da Empresa/Cliente
            $table->string('slug')->unique();  // Identificador na URL (ex: m2j-tech)
            $table->string('nif')->unique()->nullable(); // Identificação Fiscal em Angola
            
            // --- Gestão de Negócio OKAL Solutions ---
            $table->enum('plan', ['base', 'medio', 'master'])->default('base');
            $table->enum('status', ['active', 'trial', 'suspended'])->default('trial');
            
            // Datas de Controlo de Acesso
            $table->timestamp('subscription_ends_at')->nullable(); 
            $table->timestamp('trial_ends_at')->nullable();
            
            // Definições extras (Cores, Logos, Quotas de Armazenamento)
            $table->json('settings')->nullable(); 
            
            $table->timestamps();
            $table->softDeletes(); // Segurança extra: não apagar logo da base de dados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};