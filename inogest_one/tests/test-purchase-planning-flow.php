<?php

use App\Models\Company;
use App\Models\User;
use App\Models\Profile;
use App\Models\Area;
use App\Models\Product;
use App\Models\CashBox;
use App\Services\PurchaseRequestService;
use App\Services\PurchasePlanService;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTE COMPLETO: FLUXO DE PLANEJAMENTO DE COMPRAS ===\n\n";

DB::beginTransaction();

try {
    // 1. Setup: Criar empresa, perfis, áreas e produtos
    echo "1. SETUP: Criando estrutura base...\n";
    
    $company = Company::create([
        'name' => 'Empresa Teste Compras',
        'slug' => 'empresa-teste-compras',
        'nif' => '123456789',
        'email' => 'compras@teste.com',
        'phone' => '923456789',
        'status' => 'active',
    ]);
    
    $gestorProfile = Profile::create([
        'company_id' => $company->id,
        'name' => 'Gestor',
        'role' => 'gestor',
        'permissions' => ['purchase_requests.validate', 'purchase_plans.manage'],
    ]);
    
    $chefeProfile = Profile::create([
        'company_id' => $company->id,
        'name' => 'Chefe de Área',
        'role' => 'chefe_area',
        'permissions' => ['purchase_requests.create'],
    ]);
    
    $gestor = User::create([
        'company_id' => $company->id,
        'profile_id' => $gestorProfile->id,
        'name' => 'João Gestor',
        'email' => 'gestor@teste.com',
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);
    
    $areaCozinha = Area::create([
        'company_id' => $company->id,
        'name' => 'Cozinha',
        'code' => 'COZ',
        'responsible' => 'Maria Silva',
        'budget' => 500000,
        'is_active' => true,
    ]);
    
    $areaBar = Area::create([
        'company_id' => $company->id,
        'name' => 'Bar',
        'code' => 'BAR',
        'responsible' => 'Pedro Santos',
        'budget' => 300000,
        'is_active' => true,
    ]);
    
    $chefeCozinha = User::create([
        'company_id' => $company->id,
        'profile_id' => $chefeProfile->id,
        'area_id' => $areaCozinha->id,
        'name' => 'Maria Chefe Cozinha',
        'email' => 'chefe.cozinha@teste.com',
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);
    
    $chefeBar = User::create([
        'company_id' => $company->id,
        'profile_id' => $chefeProfile->id,
        'area_id' => $areaBar->id,
        'name' => 'Pedro Chefe Bar',
        'email' => 'chefe.bar@teste.com',
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);
    
    $arroz = Product::create([
        'company_id' => $company->id,
        'name' => 'Arroz Branco',
        'sku' => 'ARR001',
        'unit' => 'kg',
        'unit_price' => 500,
        'min_stock' => 50,
        'max_stock' => 200,
    ]);
    
    $feijao = Product::create([
        'company_id' => $company->id,
        'name' => 'Feijão Preto',
        'sku' => 'FEI001',
        'unit' => 'kg',
        'unit_price' => 600,
        'min_stock' => 30,
        'max_stock' => 150,
    ]);
    
    $cerveja = Product::create([
        'company_id' => $company->id,
        'name' => 'Cerveja Cuca',
        'sku' => 'CER001',
        'unit' => 'un',
        'unit_price' => 250,
        'min_stock' => 100,
        'max_stock' => 500,
    ]);
    
    // Criar histórico de preços no caixa
    CashBox::create([
        'company_id' => $company->id,
        'date' => now()->subDays(5),
        'type' => 'saida',
        'category' => 'compras',
        'description' => 'Compra informal arroz',
        'amount' => 25000,
        'product_id' => $arroz->id,
        'quantity' => 50,
    ]);
    
    CashBox::create([
        'company_id' => $company->id,
        'date' => now()->subDays(3),
        'type' => 'saida',
        'category' => 'compras',
        'description' => 'Compra informal cerveja',
        'amount' => 12500,
        'product_id' => $cerveja->id,
        'quantity' => 50,
    ]);
    
    // Criar saldo em caixa
    CashBox::create([
        'company_id' => $company->id,
        'date' => now(),
        'type' => 'entrada',
        'category' => 'vendas',
        'description' => 'Vendas do dia',
        'amount' => 800000,
    ]);
    
    echo "   ✓ Empresa criada: {$company->name}\n";
    
    // Definir contexto da empresa para o teste
    app()->instance('current_company_id', $company->id);
    
    $gestorProfile = Profile::create([
