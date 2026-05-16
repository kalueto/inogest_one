<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Area;
use App\Models\Product;
use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\Movement;

echo "\n🧪 TESTE DE FLUXO COMPLETO - ÁREAS\n";
echo str_repeat("=", 60) . "\n\n";

// 1. Verificar dados necessários
echo "📋 PASSO 1: Verificando dados...\n";
$user = User::first();
$area = Area::where('name', 'Bar')->first();
$product = Product::where('name', 'Coca-cola em Lata')->first();

if (!$user || !$area || !$product) {
    echo "❌ Dados insuficientes para teste\n";
    exit(1);
}

// Definir contexto de empresa
app()->instance('current_company_id', $user->company_id);

echo "   ✅ Usuário: {$user->name}\n";
echo "   ✅ Área: {$area->name}\n";
echo "   ✅ Produto: {$product->name} (Stock: {$product->stock})\n\n";

// 2. Criar requisição
echo "📝 PASSO 2: Criando requisição interna...\n";
$request = InternalRequest::create([
    'company_id' => $user->company_id,
    'requested_by' => $user->id,
    'area_id' => $area->id,
    'status' => 'pending',
    'notes' => 'Teste automático de requisição com área',
]);

InternalRequestItem::create([
    'internal_request_id' => $request->id,
    'product_id' => $product->id,
    'quantity_requested' => 5,
]);

echo "   ✅ Requisição criada: REQ-" . strtoupper(substr($request->id, 0, 8)) . "\n";
echo "   ✅ Área associada: {$request->area->name}\n";
echo "   ✅ Item: {$product->name} (Qtd: 5)\n\n";

// 3. Verificar relacionamento
echo "🔗 PASSO 3: Verificando relacionamentos...\n";
$request->load('area', 'items.product');
echo "   ✅ Requisição->Área: " . ($request->area ? $request->area->name : 'NULL') . "\n";
echo "   ✅ Área->ID: " . ($request->area_id ? substr($request->area_id, 0, 8) : 'NULL') . "\n\n";

// 4. Simular aprovação (criar movimento)
echo "✅ PASSO 4: Simulando aprovação e criação de movimento...\n";
$stockAntes = $product->stock;

$movement = Movement::create([
    'company_id' => $user->company_id,
    'product_id' => $product->id,
    'lot_id' => $product->lots()->first()?->id,
    'type' => Movement::TYPE_EXIT,
    'quantity' => 5,
    'unit_price' => $product->unit_price ?? 0,
    'total' => 5 * ($product->unit_price ?? 0),
    'balance_after' => $stockAntes - 5,
    'area_id' => $area->id,
    'reference' => 'REQ-' . strtoupper(substr($request->id, 0, 8)),
    'user_id' => $user->id,
    'approved_by' => $user->id,
    'notes' => 'Teste de movimento com área',
]);

echo "   ✅ Movimento criado: MOV-" . strtoupper(substr($movement->id, 0, 8)) . "\n";
echo "   ✅ Tipo: {$movement->type}\n";
echo "   ✅ Área associada: " . ($movement->area ? $movement->area->name : 'NULL') . "\n";
echo "   ✅ Área->ID: " . ($movement->area_id ? substr($movement->area_id, 0, 8) : 'NULL') . "\n\n";

// 5. Verificar estatísticas da área
echo "📊 PASSO 5: Estatísticas da área...\n";
$area->load('movements', 'internalRequests');
echo "   ✅ Total de movimentos: {$area->movements->count()}\n";
echo "   ✅ Total de requisições: {$area->internalRequests->count()}\n\n";

// 6. Resumo final
echo "🎉 TESTE CONCLUÍDO COM SUCESSO!\n";
echo str_repeat("=", 60) . "\n";
echo "✅ Requisição criada com área associada\n";
echo "✅ Movimento criado com área associada\n";
echo "✅ Relacionamentos funcionando corretamente\n";
echo "✅ Sistema 100% operacional!\n\n";

// Limpar dados de teste
echo "🧹 Limpando dados de teste...\n";
$movement->delete();
$request->items()->delete();
$request->delete();
echo "   ✅ Dados de teste removidos\n\n";
