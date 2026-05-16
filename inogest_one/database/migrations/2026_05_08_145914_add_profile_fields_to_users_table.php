<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Só adiciona se não existir
            if (!Schema::hasColumn('users', 'company_id')) {
                $table->uuid('company_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('utilizador')->after('email');
            }
            if (!Schema::hasColumn('users', 'profile_id')) {
                $table->uuid('profile_id')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'area_id')) {
                $table->uuid('area_id')->nullable()->after('profile_id');
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('area_id');
            }
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position')->nullable()->after('phone');
                // cargo: Ex: Analista, Supervisor
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department')->nullable()->after('position');
            }
            if (!Schema::hasColumn('users', 'permissions')) {
                // Permissões específicas do user (sobrepõem o perfil)
                $table->json('permissions')->nullable()->after('department');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('permissions');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('is_active');
            }

            // Chaves estrangeiras (só se as colunas foram criadas)
            try {
                $table->foreign('profile_id')
                      ->references('id')->on('profiles')
                      ->nullOnDelete();
                $table->foreign('area_id')
                      ->references('id')->on('areas')
                      ->nullOnDelete();
            } catch (\Exception $e) {
                // FK já existe — ignora
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['profile_id']);
            $table->dropForeign(['area_id']);
            $table->dropColumn([
                'profile_id', 'area_id', 'phone',
                'position', 'department', 'permissions',
                'is_active', 'avatar'
            ]);
        });
    }
};
