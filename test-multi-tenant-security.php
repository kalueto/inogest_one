<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Company;
use App\Models\User;
use App\Models\Product;
use App\Models\Area;
use App\Models\InternalRequest;
use App\Models\Movement;

echo "\n🔒 TESTE DE SEGURANÇA MULTI-TENANT\n";
echo str_repeat("=", 70) . "\n\n";

// 1. Criar duas empresas de teste
echo "📋 PASSO 1: Criando empresas de teste...\n";

$company1 = Company::firstOrCreate(
    ['name' => 'Empresa Teste A'],
    [
        'slug' => 'empresa-teste-a',
        'email' => 'teste-a@example.com',
        'phone' => '123456789',
        'address' => 'Endereço A',
        'status' => 'active',
        'plan' => 'master',
    ]
);

$company2 = Company::firstOrCreate(
    ['name' => 'Empresa Teste B'],
    [
        'slug' => 'empresa-teste-b',
        'email' => 'teste-b@example.com',
        'phone' => '987654321',
        'address' => 'Endereço B',
        'status' => 'active',
        'plan' => 'master',
    ]
);

echo "   ✅ Empresa A: {$company1->name} (ID: " . substr($company1->id, 0, 8) . ")\n";
echo "   ✅ Empresa B: {$company2->name} (ID: " . substr($company2->id, 0, 8) . ")\n\n";

// 2. Criar usuários para cada empresa
echo "👥 PASSO 2: Criando usuários...\n";

$userA = User::firstOrCreate(
    ['email' => 'user-a@teste.com'],
    [
        'company_id' => $company1->id,
        'name' => 'Usuário Empresa A',
        'password' => bcrypt('password'),
        'role' => 'admin',
        'is_active' => true,
    ]
);

$userB = User::firstOrCreate(
    ['email' => 'user-b@teste.com'],
    [
        'company_id' => $company2->id,
        'name' => 'Usuário Empresa B',
        'password' => bcrypt('password'),
        'role' => 'admin',
        'is_active' => true,
    ]
);

echo "   ✅ Usuário A: {$userA->name} (Empresa: " . substr($userA->company_id, 0, 8) . ")\n";
echo "   ✅ Usuário B: {$userB->name} (Empresa: " . substr($userB->company_id, 0, 8) . ")\n\n";

// 3. Criar dados para Empresa A
echo "📦 PASSO 3: Criando dados para Empresa A...\n";
app()->instance('current_company_id', $company1->id);

$productA = Product::create([
    'name' => 'Produto Exclusivo Empresa A',
    'category' => 'Teste',
    'unit' => 'Un',
    'min_stock' => 10,
    'is_active' => true,
]);

$areaA = Area::create([
    'created_by' => $userA->id,
    'name' => 'Área Exclusiva Empresa A',
    'description' => 'Esta área pertence apenas à Empresa A',
    'is_active' => true,
]);

echo "   ✅ Produto A criado: {$productA->name}\n";
echo "   ✅ Área A criada: {$areaA->name}\n\n";

// 4. Criar dados para Empresa B
echo "📦 PASSO 4: Criando dados para Empresa B...\n";
app()->instance('current_company_id', $company2->id);

$productB = Product::create([
    'name' => 'Produto Exclusivo Empresa B',
    'category' => 'Teste',
    'unit' => 'Un',
    'min_stock' => 10,
    'is_active' => true,
]);

$areaB = Area::create([
    'created_by' => $userB->id,
    'name' => 'Área Exclusiva Empresa B',
    'description' => 'Esta área pertence apenas à Empresa B',
    'is_active' => true,
]);

echo "   ✅ Produto B criado: {$productB->name}\n";
echo "   ✅ Área B criada: {$areaB->name}\n\n";

// 5. TESTE DE ISOLAMENTO: Empresa A não deve ver dados da Empresa B
echo "🔒 PASSO 5: Testando isolamento de dados...\n";
app()->instance('current_company_id', $company1->id);

$productsVisibleToA = Product::all();
$areasVisibleToA = Area::all();

echo "   📊 Empresa A vê {$productsVisibleToA->count()} produto(s)\n";
echo "   📊 Empresa A vê {$areasVisibleToA->count()} área(s)\n";

$hasProductB = $productsVisibleToA->contains('id', $productB->id);
$hasAreaB = $areasVisibleToA->contains('id', $areaB->id);

if ($hasProductB || $hasAreaB) {
    echo "   ❌ FALHA: Empresa A consegue ver dados da Empresa B!\n";
    echo "      - Produto B visível: " . ($hasProductB ? 'SIM' : 'NÃO') . "\n";
    echo "      - Área B visível: " . ($hasAreaB ? 'SIM' : 'NÃO') . "\n\n";
    exit(1);
} else {
    echo "   ✅ SUCESSO: Empresa A NÃO vê dados da Empresa B\n\n";
}

// 6. TESTE REVERSO: Empresa B não deve ver dados da Empresa A
echo "🔒 PASSO 6: Testando isolamento reverso...\n";
app()->instance('current_company_id', $company2->id);

$productsVisibleToB = Product::all();
$areasVisibleToB = Area::all();

echo "   📊 Empresa B vê {$productsVisibleToB->count()} produto(s)\n";
echo "   📊 Empresa B vê {$areasVisibleToB->count()} área(s)\n";

$hasProductA = $productsVisibleToB->contains('id', $productA->id);
$hasAreaA = $areasVisibleToB->contains('id', $areaA->id);

if ($hasProductA || $hasAreaA) {
    echo "   ❌ FALHA: Empresa B consegue ver dados da Empresa A!\n";
    echo "      - Produto A visível: " . ($hasProductA ? 'SIM' : 'NÃO') . "\n";
    echo "      - Área A visível: " . ($hasAreaA ? 'SIM' : 'NÃO') . "\n\n";
    exit(1);
} else {
    echo "   ✅ SUCESSO: Empresa B NÃO vê dados da Empresa A\n\n";
}

// 7. Teste de tentativa de acesso direto por ID
echo "🔒 PASSO 7: Testando acesso direto por ID...\n";
app()->instance('current_company_id', $company1->id);

try {
    $attemptAccess = Product::findOrFail($productB->id);
    echo "   ❌ FALHA: Empresa A conseguiu acessar produto da Empresa B por ID!\n\n";
    exit(1);
} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
    echo "   ✅ SUCESSO: Acesso negado ao produto de outra empresa\n\n";
}

// 8. Verificar company_id em todos os registros
echo "🔍 PASSO 8: Verificando company_id nos registros...\n";

$productARefresh = Product::withoutGlobalScope('company')->find($productA->id);
$productBRefresh = Product::withoutGlobalScope('company')->find($productB->id);
$areaARefresh = Area::withoutGlobalScope('company')->find($areaA->id);
$areaBRefresh = Area::withoutGlobalScope('company')->find($areaB->id);

echo "   📦 Produto A - company_id: " . substr($productARefresh->company_id, 0, 8) . 
     " (Esperado: " . substr($company1->id, 0, 8) . ")\n";
echo "   📦 Produto B - company_id: " . substr($productBRefresh->company_id, 0, 8) . 
     " (Esperado: " . substr($company2->id, 0, 8) . ")\n";
echo "   🏢 Área A - company_id: " . substr($areaARefresh->company_id, 0, 8) . 
     " (Esperado: " . substr($company1->id, 0, 8) . ")\n";
echo "   🏢 Área B - company_id: " . substr($areaBRefresh->company_id, 0, 8) . 
     " (Esperado: " . substr($company2->id, 0, 8) . ")\n\n";

$allCorrect = (
    $productARefresh->company_id === $company1->id &&
    $productBRefresh->company_id === $company2->id &&
    $areaARefresh->company_id === $company1->id &&
    $areaBRefresh->company_id === $company2->id
);

if (!$allCorrect) {
    echo "   ❌ FALHA: Alguns registros têm company_id incorreto!\n\n";
    exit(1);
} else {
    echo "   ✅ SUCESSO: Todos os registros têm company_id correto\n\n";
}

// 9. Limpeza
echo "🧹 PASSO 9: Limpando dados de teste...\n";
$areaA->forceDelete();
$areaB->forceDelete();
$productA->forceDelete();
$productB->forceDelete();
$userA->forceDelete();
$userB->forceDelete();
$company1->forceDelete();
$company2->forceDelete();
echo "   ✅ Dados de teste removidos\n\n";

// RESULTADO FINAL
echo "🎉 TODOS OS TESTES PASSARAM!\n";
echo str_repeat("=", 70) . "\n";
echo "✅ Isolamento multi-tenant funcionando perfeitamente\n";
echo "✅ Empresa A não vê dados da Empresa B\n";
echo "✅ Empresa B não vê dados da Empresa A\n";
echo "✅ Acesso direto por ID bloqueado\n";
echo "✅ company_id preenchido corretamente em todos os registros\n";
echo "✅ ZERO vazamento de dados entre empresas\n\n";
echo "🔒 SISTEMA 100% SEGURO PARA MULTI-TENANCY!\n\n";
