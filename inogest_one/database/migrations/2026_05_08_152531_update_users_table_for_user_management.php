<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remover constraint de foreign key temporariamente
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            // Tornar company_id nullable para Super Admin
            $table->uuid('company_id')->nullable()->change();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            
            // Adicionar novos campos se não existirem
            if (!Schema::hasColumn('users', 'profile_id')) {
                $table->foreignUuid('profile_id')->nullable()->constrained('profiles')->nullOnDelete();
            }
            if (!Schema::hasColumn('users', 'area_id')) {
                $table->foreignUuid('area_id')->nullable()->constrained('areas')->nullOnDelete();
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable();
            }
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'permissions')) {
                $table->json('permissions')->nullable();
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable();
            }
        });
        
        // Atualizar role para string simples (PostgreSQL não tem ENUM nativo)
        DB::statement('ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(50)');
        DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'operador'");
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('company_id')->nullable(false)->change();
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            
            if (Schema::hasColumn('users', 'profile_id')) {
                $table->dropForeign(['profile_id']);
                $table->dropColumn('profile_id');
            }
            if (Schema::hasColumn('users', 'area_id')) {
                $table->dropForeign(['area_id']);
                $table->dropColumn('area_id');
            }
            
            $table->dropColumn([
                'phone', 'position', 'department', 
                'permissions', 'is_active', 'avatar'
            ]);
        });
    }
};
