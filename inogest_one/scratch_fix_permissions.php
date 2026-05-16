<?php
use App\Models\User;
use App\Models\Profile;

$company = \App\Models\Company::first();
$companyId = $company ? $company->id : null;

$profile = Profile::updateOrCreate(
    ['name' => 'Administrador Total'],
    [
        'company_id' => $companyId,
        'access_level' => 'manager',
        'permissions' => [
            'create_products', 'edit_products', 'delete_products', 'manage_stock', 
            'approve_requisitions', 'manage_balances', 'generate_reports', 
            'manage_users', 'config_system', 'view_dashboard', 'export_data', 
            'manage_profiles', 'manage_areas'
        ],
        'is_active' => true
    ]
);

$user = User::find('a1b8fb0d-7583-4719-b55b-b8c03067a03a');
if ($user) {
    $user->profile_id = $profile->id;
    $user->role = 'admin';
    $user->save();
    echo "Sucesso: Perfil 'Administrador Total' atribuído a {$user->name}.\n";
} else {
    echo "Erro: Utilizador não encontrado.\n";
}
