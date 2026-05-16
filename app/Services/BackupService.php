<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\DB;

class BackupService
{
    public static function createBackup(string $companyId): array
    {
        $company = Company::findOrFail($companyId);
        $timestamp = now()->format('Y-m-d_His');
        $backupName = "{$company->slug}_{$timestamp}";
        $backupDir = storage_path("app/backups/{$companyId}");
        $backupPath = "{$backupDir}/{$backupName}";

        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0777, true);
        }
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0777, true);
        }

        $tables = [
            'users', 'profiles', 'areas', 'products', 'suppliers',
            'invoices', 'invoice_items', 'lots', 'movements',
            'balances', 'balance_transactions', 'cash_boxes',
            'internal_requests', 'internal_request_items',
            'purchase_requests', 'purchase_request_items', 'purchase_plans',
        ];

        $stats = ['tables' => 0, 'records' => 0, 'size' => 0];

        foreach ($tables as $table) {
            try {
                $data = DB::table($table)->where('company_id', $companyId)->get();
                if ($data->isEmpty()) continue;

                $csvPath = "{$backupPath}/{$table}.csv";
                $file = fopen($csvPath, 'w');
                $headers = array_keys((array) $data->first());
                fputcsv($file, $headers);

                foreach ($data as $row) {
                    fputcsv($file, (array) $row);
                }
                fclose($file);

                $stats['tables']++;
                $stats['records'] += $data->count();
                $stats['size'] += filesize($csvPath);
            } catch (\Exception $e) {
                \Log::warning("Erro ao exportar tabela {$table}: " . $e->getMessage());
            }
        }

        $metadata = [
            'company_id' => $companyId,
            'company_name' => $company->name,
            'company_slug' => $company->slug,
            'backup_name' => $backupName,
            'created_at' => now()->toIso8601String(),
            'tables' => $stats['tables'],
            'records' => $stats['records'],
            'size' => $stats['size'],
        ];

        file_put_contents("{$backupPath}/metadata.json", json_encode($metadata, JSON_PRETTY_PRINT));

        return [
            'success' => true,
            'backup_name' => $backupName,
            'path' => "backups/{$companyId}/{$backupName}",
            'stats' => $stats,
            'metadata' => $metadata,
        ];
    }

    public static function listBackups(?string $companyId = null): array
    {
        $backups = [];
        $backupsDir = storage_path('app/backups');

        if (!is_dir($backupsDir)) {
            return [];
        }

        if ($companyId) {
            $path = "{$backupsDir}/{$companyId}";
            if (!is_dir($path)) {
                return [];
            }
            $dirs = array_diff(scandir($path), ['.', '..']);
            foreach ($dirs as $dir) {
                $fullPath = "{$path}/{$dir}";
                if (is_dir($fullPath) && file_exists("{$fullPath}/metadata.json")) {
                    $metadata = json_decode(file_get_contents("{$fullPath}/metadata.json"), true);
                    $size = 0;
                    foreach (scandir($fullPath) as $file) {
                        if ($file !== '.' && $file !== '..') {
                            $size += filesize("{$fullPath}/{$file}");
                        }
                    }
                    $backups[] = [
                        'name' => $dir,
                        'path' => "backups/{$companyId}/{$dir}",
                        'size' => $size,
                        'created_at' => strtotime($metadata['created_at']),
                    ];
                }
            }
        } else {
            $companies = array_diff(scandir($backupsDir), ['.', '..']);
            foreach ($companies as $companyDir) {
                $companyPath = "{$backupsDir}/{$companyDir}";
                if (is_dir($companyPath)) {
                    $dirs = array_diff(scandir($companyPath), ['.', '..']);
                    foreach ($dirs as $dir) {
                        $fullPath = "{$companyPath}/{$dir}";
                        if (is_dir($fullPath) && file_exists("{$fullPath}/metadata.json")) {
                            $metadata = json_decode(file_get_contents("{$fullPath}/metadata.json"), true);
                            $size = 0;
                            foreach (scandir($fullPath) as $file) {
                                if ($file !== '.' && $file !== '..') {
                                    $size += filesize("{$fullPath}/{$file}");
                                }
                            }
                            $backups[] = [
                                'name' => $dir,
                                'path' => "backups/{$companyDir}/{$dir}",
                                'size' => $size,
                                'created_at' => strtotime($metadata['created_at']),
                            ];
                        }
                    }
                }
            }
        }

        usort($backups, fn($a, $b) => $b['created_at'] <=> $a['created_at']);
        return $backups;
    }

    public static function restoreBackup(string $backupPath): array
    {
        $fullPath = storage_path("app/{$backupPath}");

        if (!is_dir($fullPath)) {
            throw new \Exception('Backup não encontrado');
        }

        $metadataPath = "{$fullPath}/metadata.json";
        if (!file_exists($metadataPath)) {
            throw new \Exception('Metadata não encontrada no backup');
        }

        $metadata = json_decode(file_get_contents($metadataPath), true);
        $companyId = $metadata['company_id'];

        $stats = ['tables' => 0, 'records' => 0];

        DB::beginTransaction();

        try {
            $csvFiles = array_diff(scandir($fullPath), ['.', '..']);

            foreach ($csvFiles as $csvFile) {
                if (pathinfo($csvFile, PATHINFO_EXTENSION) !== 'csv') {
                    continue;
                }

                $table = pathinfo($csvFile, PATHINFO_FILENAME);
                $csvPath = "{$fullPath}/{$csvFile}";

                DB::table($table)->where('company_id', $companyId)->delete();

                $file = fopen($csvPath, 'r');
                $headers = fgetcsv($file);

                $records = 0;
                while (($row = fgetcsv($file)) !== false) {
                    $data = array_combine($headers, $row);
                    DB::table($table)->insert($data);
                    $records++;
                }

                fclose($file);

                $stats['tables']++;
                $stats['records'] += $records;
            }

            DB::commit();

            return [
                'success' => true,
                'company_id' => $companyId,
                'stats' => $stats,
                'metadata' => $metadata,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public static function deleteBackup(string $backupPath): bool
    {
        $fullPath = storage_path("app/{$backupPath}");

        if (!is_dir($fullPath)) {
            return false;
        }

        return self::deleteDirectory($fullPath);
    }

    public static function getTotalSize(?string $companyId = null): int
    {
        $backups = self::listBackups($companyId);
        return array_sum(array_column($backups, 'size'));
    }

    private static function deleteDirectory(string $dir): bool
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "{$dir}/{$file}";
            if (is_dir($path)) {
                self::deleteDirectory($path);
            } else {
                unlink($path);
            }
        }

        return rmdir($dir);
    }
}
