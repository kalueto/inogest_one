<?php

/**
 * Script de Teste e Correção - Módulo de Backups
 * 
 * Uso: php test-backup-access.php
 */

require 'vendor/autoload.php';

use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "========================================\n";
echo "TESTE E CORRECAO - MODULO DE BACKUPS\n";
echo "========================================\n\n";

// 1. Verificar usuários super_admin
echo "1️⃣  Verificando usuários Super Admin...\n";
$superAdmins = User::where('role', 'super_admin')->get();

if ($superAdmins->isEmpty()) {
    echo "   ❌ Nenhum super_admin encontrado!\n\n";
    
    echo "   Criando super_admin padrão...\n";
    $user = User::first();
    if ($user) {
        $user->update(['role' => 'super_admin']);
        echo "   ✅ Usuário '{$user->email}' atualizado para super_admin\n\n";
    } else {
        echo "   ❌ Nenhum usuário encontrado no banco de dados\n\n";
    }
} else {
    echo "   ✅ Super Admins encontrados:\n";
    foreach ($superAdmins as $admin) {
        echo "      • {$admin->email} (ID: {$admin->id})\n";
    }
    echo "\n";
}

// 2. Verificar diretório de backups
echo "2️⃣  Verificando diretório de backups...\n";
$backupDir = storage_path('app/backups');

if (!is_dir($backupDir)) {
    echo "   ❌ Diretório não existe: {$backupDir}\n";
    echo "   Criando diretório...\n";
    
    if (mkdir($backupDir, 0777, true)) {
        echo "   ✅ Diretório criado com sucesso\n\n";
    } else {
        echo "   ❌ Erro ao criar diretório\n\n";
    }
} else {
    echo "   ✅ Diretório existe: {$backupDir}\n";
    
    // Verificar permissões
    if (is_writable($backupDir)) {
        echo "   ✅ Diretório tem permissões de escrita\n\n";
    } else {
        echo "   ⚠️  Diretório NÃO tem permissões de escrita\n";
        echo "   Tentando corrigir permissões...\n";
        
        if (chmod($backupDir, 0777)) {
            echo "   ✅ Permissões corrigidas\n\n";
        } else {
            echo "   ❌ Erro ao corrigir permissões\n\n";
        }
    }
}

// 3. Verificar empresas
echo "3️⃣  Verificando empresas...\n";
$companies = Company::all();

if ($companies->isEmpty()) {
    echo "   ❌ Nenhuma empresa encontrada\n\n";
} else {
    echo "   ✅ Empresas encontradas:\n";
    foreach ($companies as $company) {
        echo "      • {$company->name} (ID: {$company->id})\n";
    }
    echo "\n";
}

// 4. Testar criação de backup
echo "4️⃣  Testando criação de backup...\n";

if ($companies->isNotEmpty()) {
    $company = $companies->first();
    
    try {
        echo "   Criando backup para: {$company->name}\n";
        
        $service = app(\App\Services\BackupService::class);
        $result = $service->createBackup($company->id);
        
        if ($result['success']) {
            echo "   ✅ Backup criado com sucesso!\n";
            echo "      Nome: {$result['backup_name']}\n";
            echo "      Tabelas: {$result['stats']['tables']}\n";
            echo "      Registros: {$result['stats']['records']}\n";
            echo "      Tamanho: " . number_format($result['stats']['size'] / 1024, 2) . " KB\n\n";
        } else {
            echo "   ❌ Erro ao criar backup\n\n";
        }
    } catch (\Exception $e) {
        echo "   ❌ Exceção: {$e->getMessage()}\n\n";
    }
} else {
    echo "   ⚠️  Nenhuma empresa para testar\n\n";
}

// 5. Listar backups existentes
echo "5️⃣  Listando backups existentes...\n";

try {
    $service = app(\App\Services\BackupService::class);
    $backups = $service->listBackups();
    
    if (empty($backups)) {
        echo "   ℹ️  Nenhum backup encontrado\n\n";
    } else {
        echo "   ✅ Backups encontrados:\n";
        foreach ($backups as $backup) {
            $size = number_format($backup['size'] / 1024 / 1024, 2);
            $date = date('Y-m-d H:i:s', $backup['created_at']);
            echo "      • {$backup['name']} ({$size} MB) - {$date}\n";
        }
        echo "\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Erro ao listar backups: {$e->getMessage()}\n\n";
}

// 6. Verificar middleware
echo "6️⃣  Verificando middleware SuperAdmin...\n";

$middlewarePath = app_path('Http/Middleware/SuperAdminMiddleware.php');

if (file_exists($middlewarePath)) {
    echo "   ✅ Middleware existe: {$middlewarePath}\n\n";
} else {
    echo "   ❌ Middleware não encontrado\n";
    echo "   Criando middleware...\n";
    
    $content = <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized - Super Admin access required');
        }

        return $next($request);
    }
}
PHP;

    if (file_put_contents($middlewarePath, $content)) {
        echo "   ✅ Middleware criado com sucesso\n\n";
    } else {
        echo "   ❌ Erro ao criar middleware\n\n";
    }
}

// 7. Resumo final
echo "========================================\n";
echo "RESUMO\n";
echo "========================================\n\n";

echo "✅ Verificações Concluídas!\n\n";

echo "Próximos passos:\n";
echo "1. Fazer login em http://localhost:8000/login\n";
echo "2. Aceder a http://localhost:8000/admin/backups\n";
echo "3. Clicar em 'Criar Backup'\n";
echo "4. Selecionar uma empresa\n";
echo "5. Clicar em 'Criar Backup'\n\n";

echo "Se ainda tiver problemas:\n";
echo "• Verificar storage/logs/laravel.log\n";
echo "• Executar: php artisan cache:clear\n";
echo "• Executar: php artisan config:clear\n";
echo "• Reiniciar o servidor Laravel\n\n";
