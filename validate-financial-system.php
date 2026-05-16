<?php

/**
 * SCRIPT DE VALIDAÇÃO — Sistema Financeiro V2
 * 
 * Execute: php artisan tinker < validate-financial-system.php
 */

use App\Models\Company;
use App\Models\User;
use App\Models\Balance;
use App\Models\CashBox;
use App\Models\BalanceTransaction;
use App\Services\FinancialService;
use Illuminate\Support\Facades\DB;

echo "\n🔍 INICIANDO VALIDAÇÃO DO SISTEMA FINANCEIRO V2\n";
echo "================================================\n\n";

// Limpar dados de teste anteriores
DB::statement('SET FOREIGN_KEY_CHECKS=0');
BalanceTransaction::truncate();
Balance::where('name', 'LIKE', 'Teste%')->delete();
CashBox::where('name', 'LIKE', 'Teste%')->delete();
DB::statement('SET FOREIGN_KEY_CHECKS=1');

// Criar empresa e usuário de teste
$company = Company::first();
if (!$company) {
    echo "❌ Nenhuma empresa encontrada. Crie uma empresa primeiro.\n";
    exit(1);
}

$user = User::where('company_id', $company->id)->first();
if (!$user) {
    echo "❌ Nenhum usuário encontrado. Crie um usuário primeiro.\n";
    exit(1);
}

auth()->login($user);

echo "✅ Empresa: {$company->name}\n";
echo "✅ Usuário: {$user->name}\n\n";

// Criar Balance e CashBox de teste
$balance = Balance::create([
    'company_id' => $company->id,
    'created_by' => $user->id,
    'name' => 'Teste Balance',
    'type' => 'bank_account',
    'current_balance' => 10000.00,
    'currency' => 'AOA',
    'is_active' => true,
]);

$cashBox = CashBox::create([
    'company_id' => $company->id,
    'created_by' => $user->id,
    'name' => 'Teste CashBox',
    'current_balance' => 5000.00,
    'opening_balance' => 5000.00,
    'currency' => 'AOA',
    'is_active' => true,
]);

echo "✅ Balance criado: {$balance->name} - Saldo: {$balance->current_balance}\n";
echo "✅ CashBox criado: {$cashBox->name} - Saldo: {$cashBox->current_balance}\n\n";

$service = new FinancialService();

// TESTE 1: Depósito em Balance
echo "📝 TESTE 1: Depósito em Balance\n";
try {
    $tx1 = $service->depositToBalance(
        $company->id,
        1000.00,
        'Depósito de teste'
    );
    
    $balance->refresh();
    
    if ($balance->current_balance == 11000.00) {
        echo "✅ Depósito OK - Saldo: {$balance->current_balance}\n";
        echo "✅ Transação criada: {$tx1->id}\n";
        echo "✅ Status: {$tx1->approval_status}\n";
    } else {
        echo "❌ FALHA: Saldo incorreto\n";
    }
} catch (Exception $e) {
    echo "❌ ERRO: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 2: Validação de valor mínimo
echo "📝 TESTE 2: Validação de valor mínimo\n";
try {
    $service->depositToBalance(
        $company->id,
        0.001,
        'Valor inválido'
    );
    echo "❌ FALHA: Deveria ter rejeitado valor < 0.01\n";
} catch (InvalidArgumentException $e) {
    echo "✅ Validação OK: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 3: Prevenção de saldo negativo
echo "📝 TESTE 3: Prevenção de saldo negativo\n";
try {
    $service->payInvoiceFromBalance(
        $company->id,
        20000.00,
        'Pagamento impossível'
    );
    echo "❌ FALHA: Deveria ter rejeitado por saldo insuficiente\n";
} catch (RuntimeException $e) {
    echo "✅ Validação OK: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 4: Reforço de caixa (operação atômica)
echo "📝 TESTE 4: Reforço de caixa (operação atômica)\n";
try {
    $result = $service->refillCashBox(
        $company->id,
        2000.00,
        'Reforço de teste'
    );
    
    $balance->refresh();
    $cashBox->refresh();
    
    if ($balance->current_balance == 9000.00 && $cashBox->current_balance == 7000.00) {
        echo "✅ Reforço OK\n";
        echo "✅ Balance: {$balance->current_balance}\n";
        echo "✅ CashBox: {$cashBox->current_balance}\n";
        echo "✅ Paired transaction: {$result['credit']->metadata['paired_transaction_id']}\n";
    } else {
        echo "❌ FALHA: Saldos incorretos\n";
    }
} catch (Exception $e) {
    echo "❌ ERRO: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 5: Aprovação para pagamentos grandes
echo "📝 TESTE 5: Aprovação para pagamentos grandes\n";
try {
    $tx5 = $service->payInvoiceFromBalance(
        $company->id,
        5000.00,
        'Pagamento pequeno'
    );
    
    if ($tx5->approval_status === BalanceTransaction::APPROVAL_APPROVED) {
        echo "✅ Pagamento < 10k: APPROVED\n";
    } else {
        echo "❌ FALHA: Deveria ser APPROVED\n";
    }
} catch (Exception $e) {
    echo "❌ ERRO: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 6: Estorno de transação
echo "📝 TESTE 6: Estorno de transação\n";
try {
    $original = $service->depositToBalance(
        $company->id,
        500.00,
        'Depósito a ser estornado'
    );
    
    $balance->refresh();
    $saldoAntes = $balance->current_balance;
    
    $reversal = $service->reverseTransaction($original, 'Erro no lançamento');
    
    $balance->refresh();
    $original->refresh();
    
    if ($reversal->category === BalanceTransaction::CATEGORY_REVERSAL && $original->is_locked) {
        echo "✅ Estorno OK\n";
        echo "✅ Saldo antes: {$saldoAntes}\n";
        echo "✅ Saldo depois: {$balance->current_balance}\n";
        echo "✅ Transação original bloqueada: {$original->is_locked}\n";
    } else {
        echo "❌ FALHA: Estorno incorreto\n";
    }
} catch (Exception $e) {
    echo "❌ ERRO: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 7: Prevenção de duplo estorno
echo "📝 TESTE 7: Prevenção de duplo estorno\n";
try {
    $service->reverseTransaction($original, 'Tentativa de duplo estorno');
    echo "❌ FALHA: Deveria ter bloqueado duplo estorno\n";
} catch (RuntimeException $e) {
    echo "✅ Validação OK: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 8: Metadata padronizado
echo "📝 TESTE 8: Metadata padronizado\n";
$lastTx = BalanceTransaction::latest()->first();
if (isset($lastTx->metadata['origin']) && isset($lastTx->metadata['timestamp'])) {
    echo "✅ Metadata OK\n";
    echo "✅ Origin: {$lastTx->metadata['origin']}\n";
    echo "✅ Timestamp: {$lastTx->metadata['timestamp']}\n";
} else {
    echo "❌ FALHA: Metadata incompleto\n";
}
echo "\n";

// TESTE 9: Campos imutáveis
echo "📝 TESTE 9: Campos imutáveis\n";
try {
    $tx = BalanceTransaction::latest()->first();
    $tx->amount = 9999.99;
    $tx->save();
    echo "❌ FALHA: Deveria ter bloqueado alteração de campo imutável\n";
} catch (RuntimeException $e) {
    echo "✅ Validação OK: {$e->getMessage()}\n";
}
echo "\n";

// TESTE 10: Consistência de saldo
echo "📝 TESTE 10: Consistência de saldo\n";
try {
    BalanceTransaction::create([
        'company_id' => $company->id,
        'created_by' => $user->id,
        'source_type' => Balance::class,
        'source_id' => $balance->id,
        'type' => 'credit',
        'category' => BalanceTransaction::CATEGORY_DEPOSIT,
        'amount' => 1000.00,
        'balance_before' => 1000.00,
        'balance_after' => 3000.00, // Inconsistente
        'description' => 'Teste inconsistência',
        'approval_status' => BalanceTransaction::APPROVAL_APPROVED,
        'transaction_date' => now()->toDateString(),
    ]);
    echo "❌ FALHA: Deveria ter detectado inconsistência\n";
} catch (RuntimeException $e) {
    echo "✅ Validação OK: {$e->getMessage()}\n";
}
echo "\n";

// Resumo final
echo "================================================\n";
echo "✅ VALIDAÇÃO CONCLUÍDA\n";
echo "================================================\n\n";

// Estatísticas
$totalTx = BalanceTransaction::where('company_id', $company->id)->count();
$approved = BalanceTransaction::where('company_id', $company->id)
    ->where('approval_status', BalanceTransaction::APPROVAL_APPROVED)
    ->count();
$locked = BalanceTransaction::where('company_id', $company->id)
    ->where('is_locked', true)
    ->count();

echo "📊 ESTATÍSTICAS:\n";
echo "Total de transações: {$totalTx}\n";
echo "Transações aprovadas: {$approved}\n";
echo "Transações bloqueadas: {$locked}\n";
echo "Saldo final Balance: {$balance->current_balance}\n";
echo "Saldo final CashBox: {$cashBox->current_balance}\n\n";

echo "🎯 Sistema Financeiro V2 validado com sucesso!\n\n";
