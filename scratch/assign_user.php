<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Profile;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$company = Company::where('name', 'like', '%M2J%')->first();
$user = User::where('name', 'like', '%Olimpio%')->first() ?? User::first();

if ($company && $user) {
    // 1. Criar o Perfil de Gestor para a Empresa
    $profile = Profile::updateOrCreate(
        ['name' => 'Gestor M2J', 'company_id' => $company->id],
        [
            'role' => 'gestor',
            'description' => 'Acesso total de gestão para a M2J Tecnologias',
            'permissions' => array_keys(Profile::$availablePermissions),
            'is_active' => true,
            'created_by' => $user->id
        ]
    );

    // 2. Associar o utilizador ao perfil e à empresa
    $user->update([
        'company_id' => $company->id,
        'profile_id' => $profile->id,
        'role' => 'manager', // Alterado para 'manager' para respeitar o Enum da base de dados
        'department' => 'Administração',
        'position' => 'Gestor Geral'
    ]);

    echo "Sucesso: " . $user->name . " agora é Gestor na " . $company->name . " com perfil '" . $profile->name . "'.\n";
} else {
    echo "Erro: Empresa ou Utilizador não encontrado.\n";
}
