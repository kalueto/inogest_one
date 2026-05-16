<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\BackupService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    /**
     * Listar backups
     */
    public function index(Request $request)
    {
        $companyId = $request->get('company_id', '');
        
        $backups = BackupService::listBackups($companyId ?: null);
        $companies = Company::orderBy('name')->get();

        // Adicionar informações da empresa a cada backup
        foreach ($backups as &$backup) {
            preg_match('/backups\/([^\/]+)\//', $backup['path'], $matches);
            if (isset($matches[1])) {
                $company = Company::find($matches[1]);
                $backup['company'] = $company;
            }
        }

        $stats = [
            'total' => count($backups),
            'total_size' => BackupService::getTotalSize($companyId ?: null),
        ];

        return view('admin.backups.index', compact('backups', 'companies', 'stats', 'companyId'));
    }

    /**
     * Criar backup de uma empresa
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
        ]);

        try {
            $result = BackupService::createBackup($validated['company_id']);

            $company = Company::find($validated['company_id']);

            // Registrar auditoria
            AuditService::record(
                auditable: $company,
                action: 'backup_created',
                note: "Backup criado pelo Super Admin: {$result['backup_name']}"
            );

            return redirect()->route('admin.backups.index')
                ->with('success', "Backup criado com sucesso! {$result['stats']['tables']} tabelas, {$result['stats']['records']} registros.");

        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Erro ao criar backup: ' . $e->getMessage());
        }
    }

    /**
     * Restaurar backup
     */
    public function restore(Request $request)
    {
        $validated = $request->validate([
            'backup_path' => 'required|string',
        ]);

        try {
            $result = BackupService::restoreBackup($validated['backup_path']);

            $company = Company::find($result['company_id']);

            // Registrar auditoria
            AuditService::record(
                auditable: $company,
                action: 'backup_restored',
                note: "Backup restaurado pelo Super Admin: {$result['metadata']['backup_name']}"
            );

            return redirect()->route('admin.backups.index')
                ->with('success', "Backup restaurado com sucesso! {$result['stats']['tables']} tabelas, {$result['stats']['records']} registros.");

        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Erro ao restaurar backup: ' . $e->getMessage());
        }
    }

    /**
     * Download de backup
     */
    public function download(Request $request)
    {
        $validated = $request->validate([
            'backup_path' => 'required|string',
        ]);

        $fullPath = storage_path("app/{$validated['backup_path']}");

        if (!file_exists($fullPath)) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup não encontrado');
        }

        return response()->download($fullPath);
    }

    /**
     * Excluir backup
     */
    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'backup_path' => 'required|string',
        ]);

        try {
            $deleted = BackupService::deleteBackup($validated['backup_path']);

            if ($deleted) {
                // Registrar auditoria
                preg_match('/backups\/([^\/]+)\//', $validated['backup_path'], $matches);
                if (isset($matches[1])) {
                    $company = Company::find($matches[1]);
                    if ($company) {
                        AuditService::record(
                            auditable: $company,
                            action: 'backup_deleted',
                            note: "Backup excluído pelo Super Admin: {$validated['backup_path']}"
                        );
                    }
                }

                return redirect()->route('admin.backups.index')
                    ->with('success', 'Backup excluído com sucesso!');
            }

            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup não encontrado');

        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Erro ao excluir backup: ' . $e->getMessage());
        }
    }
}
