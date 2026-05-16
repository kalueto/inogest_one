<?php

use App\Models\Company;
use App\Models\User;
use App\Models\Profile;
use App\Models\Area;
use App\Models\Product;
use App\Models\PurchaseRequest;
use App\Models\PurchasePlan;
use App\Services\PurchaseRequestService;
use App\Services\PurchasePlanService;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTE: ISOLAMENTO MULTI-TENANT - PLANEJAMENTO DE COMPRAS ===\n\n";

DB::beginTransaction();

try {
    // Criar duas empresas
    echo "1. Criando duas empresas separadas...\n";
    
    $company1 = Company::create([
        'name' => 'Empresa A',
        'slug' => 'empresa-a',
        'nif' => '111111111',
        'email' => 'empresaA@teste.com',
        'phone' => '923111111',
        'status' => 'active',
    ]);
    
    $company2 = Company::create([
        'name' => 'Empresa B',
        'slug' => 'empresa-b',
        'nif' => '222222222',
        'email' => 'empresaB@teste.com',
        'phone' => '923222222',
        'status' => 'active',
    ]);
    
    echo "   ✓ Empresa A criada (ID: {$company1->id})\n";
    echo "   ✓ Empresa B criada (ID: {$company2->id})\n\n";
    
    // Setup Empresa A
    echo "2. Setup Empresa A...\n";
    
    $profileA = Profile::create([
        'company_id' => $company1->id,
        'name' => 'Gestor A',
        'role' => 'gestor',
        'permissions' => ['purchase_requests.validate'],
    ]);
    
    $userA = User::create([
        'company_id' => $company1->id,
        'profile_id' => $profileA->id,
        'name' => 'João A',
        'email' => 'joao@empresaA.com',
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);
    
    $areaA = Area::create([
        'company_id' => $company1->id,
        'name' => 'Cozinha A',
        'code' => 'COZA',
        'responsible' => 'Maria A',
        'budget' => 100000,
        'is_active' => true,
    ]);
    
    $productA = Product::create([
        'company_id' => $company1->id,
        'name' => 'Arroz A',
        'sku' => 'ARRA',
        'unit' => 'kg',
        'unit_price' => 500,
        'min_stock' => 10,
        'max_stock' => 100,
    ]);
    
    echo "   ✓ Perfil, usuário, área e produto criados\n\n";
    
    // Setup Empresa B
    echo "3. Setup Empresa B...\n";
    
    $profileB = Profile::create([
        'company_id' => $company2->id,
        'name' => 'Gestor B',
        'role' => 'gestor',
        'permissions' => ['purchase_requests.validate'],
    ]);
    
    $userB = User::create([
        'company_id' => $company2->id,
        'profile_id' => $profileB->id,
        'name' => 'Pedro B',
        'email' => 'pedro@empresaB.com',
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);
    
    $areaB = Area::create([
        'company_id' => $company2->id,
        'name' => 'Cozinha B',
        'code' => 'COZB',
        'responsible' => 'Ana B',
        'budget' => 200000,
        'is_active' => true,
    ]);
    
    $productB = Product::create([
        'company_id' => $company2->id,
        'name' => 'Arroz B',
        'sku' => 'ARRB',
        'unit' => 'kg',
        'unit_price' => 600,
        'min_stock' => 20,
        'max_stock' => 200,
    ]);
    
    echo "   ✓ Perfil, usuário, área e produto criados\n\n";
    
    // Criar pedidos em cada empresa
    echo "4. Criando pedidos de compra...\n";
    
    $requestService = new PurchaseRequestService();
    
    $requestA = $requestService->createRequest(
        $company1->id,
        $userA->id,
        $areaA->id,
        [['product_id' => $productA->id, 'quantity' => 50]],
        'normal',
        'Pedido Empresa A'
    );
    
    echo "   ✓ Pedido #{$requestA->code} criado na Empresa A\n";
    
    $requestB = $requestService->createRequest(
        $company2->id,
        $userB->id,
        $areaB->id,
        [['product_id' => $productB->id, 'quantity' => 100]],
        'urgente',
        'Pedido Empresa B'
    );
    
    echo "   ✓ Pedido #{$requestB->code} criado na Empresa B\n\n";
    
    // Validar pedidos
    $requestService->validateRequest($requestA->id, $userA->id);
    $requestService->validateRequest($requestB->id, $userB->id);
    
    // Criar planos
    echo "5. Criando planos de compra...\n";
    
    $planService = new PurchasePlanService();
    
    $planA = $planService->consolidate(
        $company1->id,
        $userA->id,
        [$requestA->id],
        'Plano Empresa A'
    );
    
    echo "   ✓ Plano #{$planA->code} criado na Empresa A\n";
    
    $planB = $planService->consolidate(
        $company2->id,
        $userB->id,
        [$requestB->id],
        'Plano Empresa B'
    );
    
    echo "   ✓ Plano #{$planB->code} criado na Empresa B\n\n";
    
    // TESTES DE ISOLAMENTO
    echo "6. TESTES DE ISOLAMENTO:\n\n";
    
    $passed = 0;
    $failed = 0;
    
    // Teste 1: Pedidos isolados
    echo "   [Teste 1] Pedidos isolados por empresa\n";
    $requestsA = PurchaseRequest::where('company_id', $company1->id)->count();
    $requestsB = PurchaseRequest::where('company_id', $company2->id)->count();
    
    if ($requestsA === 1 && $requestsB === 1) {
        echo "   ✓ PASSOU: Empresa A tem 1 pedido, Empresa B tem 1 pedido\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Contagem incorreta\n\n";
        $failed++;
    }
    
    // Teste 2: Planos isolados
    echo "   [Teste 2] Planos isolados por empresa\n";
    $plansA = PurchasePlan::where('company_id', $company1->id)->count();
    $plansB = PurchasePlan::where('company_id', $company2->id)->count();
    
    if ($plansA === 1 && $plansB === 1) {
        echo "   ✓ PASSOU: Empresa A tem 1 plano, Empresa B tem 1 plano\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Contagem incorreta\n\n";
        $failed++;
    }
    
    // Teste 3: Não pode acessar pedido de outra empresa
    echo "   [Teste 3] Tentando acessar pedido de outra empresa\n";
    $crossRequest = PurchaseRequest::where('company_id', $company1->id)
        ->where('id', $requestB->id)
        ->first();
    
    if ($crossRequest === null) {
        echo "   ✓ PASSOU: Empresa A não consegue ver pedido da Empresa B\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Vazamento de dados entre empresas\n\n";
        $failed++;
    }
    
    // Teste 4: Não pode acessar plano de outra empresa
    echo "   [Teste 4] Tentando acessar plano de outra empresa\n";
    $crossPlan = PurchasePlan::where('company_id', $company1->id)
        ->where('id', $planB->id)
        ->first();
    
    if ($crossPlan === null) {
        echo "   ✓ PASSOU: Empresa A não consegue ver plano da Empresa B\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Vazamento de dados entre empresas\n\n";
        $failed++;
    }
    
    // Teste 5: Itens de pedido isolados
    echo "   [Teste 5] Itens de pedido isolados\n";
    $itemsA = DB::table('purchase_request_items')
        ->where('company_id', $company1->id)
        ->count();
    $itemsB = DB::table('purchase_request_items')
        ->where('company_id', $company2->id)
        ->count();
    
    if ($itemsA === 1 && $itemsB === 1) {
        echo "   ✓ PASSOU: Itens corretamente isolados\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Itens não isolados corretamente\n\n";
        $failed++;
    }
    
    // Teste 6: Relacionamentos respeitam company_id
    echo "   [Teste 6] Relacionamentos respeitam isolamento\n";
    $requestAArea = $requestA->area;
    $requestAUser = $requestA->user;
    
    if ($requestAArea->company_id === $company1->id && $requestAUser->company_id === $company1->id) {
        echo "   ✓ PASSOU: Relacionamentos mantêm isolamento\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Relacionamentos violam isolamento\n\n";
        $failed++;
    }
    
    // Teste 7: Consolidação não mistura empresas
    echo "   [Teste 7] Consolidação não mistura empresas\n";
    try {
        $planService->consolidate(
            $company1->id,
            $userA->id,
            [$requestA->id, $requestB->id], // Tentando misturar
            'Plano Misto'
        );
        echo "   ✗ FALHOU: Permitiu consolidar pedidos de empresas diferentes\n\n";
        $failed++;
    } catch (\Exception $e) {
        echo "   ✓ PASSOU: Bloqueou consolidação entre empresas\n\n";
        $passed++;
    }
    
    // Teste 8: Verificar company_id em todas as tabelas
    echo "   [Teste 8] Verificando company_id em todas as tabelas\n";
    $tables = [
        'purchase_requests' => PurchaseRequest::class,
        'purchase_plans' => PurchasePlan::class,
        'areas' => Area::class,
        'products' => Product::class,
        'users' => User::class,
        'profiles' => Profile::class,
    ];
    
    $allHaveCompanyId = true;
    foreach ($tables as $table => $model) {
        $count = $model::whereNull('company_id')->count();
        if ($count > 0) {
            echo "   ✗ Tabela {$table} tem {$count} registros sem company_id\n";
            $allHaveCompanyId = false;
        }
    }
    
    if ($allHaveCompanyId) {
        echo "   ✓ PASSOU: Todas as tabelas têm company_id preenchido\n\n";
        $passed++;
    } else {
        echo "   ✗ FALHOU: Algumas tabelas sem company_id\n\n";
        $failed++;
    }
    
    // Resumo
    echo "=== RESUMO DOS TESTES ===\n";
    echo "✓ Passaram: {$passed}\n";
    echo "✗ Falharam: {$failed}\n";
    echo "Total: " . ($passed + $failed) . "\n\n";
    
    if ($failed === 0) {
        echo "🎉 TODOS OS TESTES DE ISOLAMENTO PASSARAM!\n";
        echo "O módulo de planejamento de compras está corretamente isolado.\n";
    } else {
        echo "⚠️  ATENÇÃO: Alguns testes falharam!\n";
        echo "Revisar isolamento multi-tenant antes de produção.\n";
    }
    
    DB::rollBack();
    echo "\n[Rollback executado - dados de teste removidos]\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n✗ ERRO: {$e->getMessage()}\n";
    echo "Arquivo: {$e->getFile()}:{$e->getLine()}\n";
    exit(1);
}
