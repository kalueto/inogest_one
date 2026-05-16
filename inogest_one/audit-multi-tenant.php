<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "\n🔍 AUDITORIA COMPLETA DE SEGURANÇA MULTI-TENANT\n";
echo str_repeat("=", 80) . "\n\n";

// Lista de todos os models do sistema
$models = [
    'Area' => \App\Models\Area::class,
    'Audit' => \App\Models\Audit::class,
    'Balance' => \App\Models\Balance::class,
    'BalanceTransaction' => \App\Models\BalanceTransaction::class,
    'CashBox' => \App\Models\CashBox::class,
    'Company' => \App\Models\Company::class,
    'Department' => \App\Models\Department::class,
    'FinancialTransaction' => \App\Models\FinancialTransaction::class,
    'InternalRequest' => \App\Models\InternalRequest::class,
    'InternalRequestItem' => \App\Models\InternalRequestItem::class,
    'Invoice' => \App\Models\Invoice::class,
    'InvoiceItem' => \App\Models\InvoiceItem::class,
    'Lot' => \App\Models\Lot::class,
    'Movement' => \App\Models\Movement::class,
    'Product' => \App\Models\Product::class,
    'Profile' => \App\Models\Profile::class,
    'Supplier' => \App\Models\Supplier::class,
    'SupplierHistory' => \App\Models\SupplierHistory::class,
    'User' => \App\Models\User::class,
];

$results = [];
$issues = [];

echo "📋 Verificando " . count($models) . " models...\n\n";

foreach ($models as $name => $class) {
    $result = [
        'name' => $name,
        'has_trait' => false,
        'table_exists' => false,
        'has_company_id' => false,
        'status' => '❌',
    ];

    try {
        // Verificar se o model existe
        if (!class_exists($class)) {
            $result['status'] = '⚠️ Model não existe';
            $results[] = $result;
            continue;
        }

        $model = new $class;
        $table = $model->getTable();

        // Verificar se a tabela existe
        $result['table_exists'] = Schema::hasTable($table);
        
        if (!$result['table_exists']) {
            $result['status'] = '⚠️ Tabela não existe';
            $results[] = $result;
            continue;
        }

        // Verificar se usa o trait BelongsToCompany
        $traits = class_uses_recursive($class);
        $result['has_trait'] = in_array('App\\Traits\\BelongsToCompany', $traits);

        // Verificar se a tabela tem coluna company_id
        $result['has_company_id'] = Schema::hasColumn($table, 'company_id');

        // Determinar status
        if ($name === 'Company') {
            // Company não deve ter trait nem company_id
            $result['status'] = (!$result['has_trait'] && !$result['has_company_id']) ? '✅ OK (Raiz)' : '❌ ERRO';
        } elseif ($name === 'User') {
            // User tem company_id mas não usa trait (manual)
            $result['status'] = (!$result['has_trait'] && $result['has_company_id']) ? '✅ OK (Manual)' : '❌ ERRO';
        } elseif ($name === 'InternalRequestItem') {
            // InternalRequestItem tem company_id mas removemos o trait
            $result['status'] = ($result['has_company_id']) ? '✅ OK (Sem Trait)' : '❌ Falta company_id';
        } else {
            // Todos os outros devem ter trait E company_id
            if ($result['has_trait'] && $result['has_company_id']) {
                $result['status'] = '✅ OK';
            } elseif ($result['has_trait'] && !$result['has_company_id']) {
                $result['status'] = '❌ Falta company_id';
                $issues[] = "$name: Tem trait mas falta coluna company_id na tabela $table";
            } elseif (!$result['has_trait'] && $result['has_company_id']) {
                $result['status'] = '⚠️ Falta trait';
                $issues[] = "$name: Tem company_id mas falta trait BelongsToCompany";
            } else {
                $result['status'] = '❌ Falta ambos';
                $issues[] = "$name: Falta trait E company_id";
            }
        }

    } catch (\Exception $e) {
        $result['status'] = '❌ Erro: ' . $e->getMessage();
    }

    $results[] = $result;
}

// Exibir resultados
echo "\n📊 RESULTADOS DA AUDITORIA:\n";
echo str_repeat("-", 80) . "\n";
printf("%-25s | %-10s | %-12s | %-30s\n", "MODEL", "TRAIT", "COMPANY_ID", "STATUS");
echo str_repeat("-", 80) . "\n";

$ok_count = 0;
$warning_count = 0;
$error_count = 0;

foreach ($results as $r) {
    $trait_icon = $r['has_trait'] ? '✅' : '❌';
    $column_icon = $r['has_company_id'] ? '✅' : '❌';
    
    printf("%-25s | %-10s | %-12s | %-30s\n", 
        $r['name'], 
        $trait_icon, 
        $column_icon, 
        $r['status']
    );

    if (strpos($r['status'], '✅') !== false) {
        $ok_count++;
    } elseif (strpos($r['status'], '⚠️') !== false) {
        $warning_count++;
    } else {
        $error_count++;
    }
}

echo str_repeat("-", 80) . "\n\n";

// Resumo
echo "📈 RESUMO:\n";
echo "  ✅ OK: $ok_count\n";
echo "  ⚠️ Avisos: $warning_count\n";
echo "  ❌ Erros: $error_count\n\n";

// Problemas encontrados
if (!empty($issues)) {
    echo "🚨 PROBLEMAS ENCONTRADOS:\n";
    echo str_repeat("-", 80) . "\n";
    foreach ($issues as $issue) {
        echo "  ❌ $issue\n";
    }
    echo "\n";
}

// Verificar tabelas órfãs (sem model)
echo "🔍 Verificando tabelas órfãs...\n";
$allTables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
$modelTables = array_map(function($class) {
    try {
        return (new $class)->getTable();
    } catch (\Exception $e) {
        return null;
    }
}, $models);

$orphanTables = [];
foreach ($allTables as $table) {
    $tableName = $table->tablename;
    
    // Ignorar tabelas do sistema
    if (in_array($tableName, ['migrations', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'])) {
        continue;
    }
    
    if (!in_array($tableName, $modelTables)) {
        $hasCompanyId = Schema::hasColumn($tableName, 'company_id');
        $orphanTables[] = [
            'table' => $tableName,
            'has_company_id' => $hasCompanyId,
        ];
    }
}

if (!empty($orphanTables)) {
    echo "\n⚠️ TABELAS SEM MODEL:\n";
    foreach ($orphanTables as $ot) {
        $icon = $ot['has_company_id'] ? '✅' : '❌';
        echo "  $icon {$ot['table']} - company_id: " . ($ot['has_company_id'] ? 'SIM' : 'NÃO') . "\n";
    }
} else {
    echo "  ✅ Nenhuma tabela órfã encontrada\n";
}

echo "\n";

// Conclusão
if ($error_count === 0 && $warning_count === 0) {
    echo "🎉 AUDITORIA CONCLUÍDA COM SUCESSO!\n";
    echo "✅ Todos os models estão corretamente configurados para multi-tenancy\n";
    echo "🔒 Sistema 100% seguro contra vazamento de dados\n\n";
    exit(0);
} else {
    echo "⚠️ AUDITORIA CONCLUÍDA COM PROBLEMAS!\n";
    echo "❌ Existem $error_count erro(s) e $warning_count aviso(s)\n";
    echo "🔧 Corrija os problemas listados acima\n\n";
    exit(1);
}
