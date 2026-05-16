<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Company;
use App\Services\BackupService;

try {
    echo "\n=== TESTE DE BACKUP ===\n\n";
    
    $company = Company::first();
    if (!$company) {
        echo "❌ Nenhuma empresa encontrada\n";
        exit(1);
    }
    
    echo "📦 Criando backup para: {$company->name}\n";
    
    $service = new BackupService();
    $result = $service->createBackup($company->id);
    
    echo "✅ Backup criado com sucesso!\n";
    echo "   Nome: {$result['backup_name']}\n";
    echo "   Tabelas: {$result['stats']['tables']}\n";
    echo "   Registros: {$result['stats']['records']}\n";
    echo "   Tamanho: " . number_format($result['stats']['size'] / 1024, 2) . " KB\n";
    echo "   Caminho: {$result['path']}\n\n";
    
    // Listar backups
    echo "📋 Backups disponíveis:\n";
    $backups = $service->listBackups();
    foreach ($backups as $backup) {
        $size = number_format($backup['size'] / 1024 / 1024, 2);
        $date = date('Y-m-d H:i:s', $backup['created_at']);
        echo "   • {$backup['name']} ({$size} MB) - {$date}\n";
    }
    
    echo "\n✅ Tudo funcionando!\n";
    echo "Aceda a: http://localhost:8000/admin/backups\n\n";
    
} catch (\Exception $e) {
    echo "❌ Erro: {$e->getMessage()}\n";
    echo "Stack: {$e->getTraceAsString()}\n";
    exit(1);
}
