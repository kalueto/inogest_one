<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Atualizar o primeiro utilizador para admin (normalmente o criador do sistema)
        DB::table('users')->where('id', 1)->update([
            'role' => 'admin',
        ]);

        // Opcional: Atualizar outros utilizadores para 'gestor' se necessário
        // DB::table('users')->where('email', 'gestor@example.com')->update(['role' => 'gestor']);
    }
}
