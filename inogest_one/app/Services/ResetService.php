<?php

namespace App\Services;

use App\Models\Audit;
use App\Models\Balance;
use App\Models\BalanceTransaction;
use App\Models\CashBox;
use App\Models\InternalRequest;
use App\Models\InternalRequestItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class ResetService
{
    /**
     * Reset Products, Lots and Movements
     */
    public function resetProducts(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'stock', [
                Product::class,
                Lot::class,
                Movement::class
            ]);

            $counts = [
                'movements' => Movement::where('company_id', $companyId)->count(),
                'lots' => Lot::where('company_id', $companyId)->count(),
                'products' => Product::where('company_id', $companyId)->count(),
            ];

            // Order of deletion to avoid FK issues if any
            Movement::where('company_id', $companyId)->delete();
            Lot::where('company_id', $companyId)->delete();
            Product::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'stock', $counts);

            return $counts;
        });
    }

    /**
     * Reset Movements only
     */
    public function resetMovements(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'movements', [Movement::class]);

            $counts = [
                'movements' => Movement::where('company_id', $companyId)->count(),
            ];

            Movement::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'movements', $counts);

            return $counts;
        });
    }

    /**
     * Reset Inventory (Lots)
     */
    public function resetInventory(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'inventory', [Lot::class]);

            $counts = [
                'lots' => Lot::where('company_id', $companyId)->count(),
            ];

            Lot::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'inventory', $counts);

            return $counts;
        });
    }

    /**
     * Reset Balances and Transactions
     */
    public function resetBalances(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'balances', [
                Balance::class,
                BalanceTransaction::class
            ]);

            $counts = [
                'balance_transactions' => BalanceTransaction::where('company_id', $companyId)->count(),
                'balances' => Balance::where('company_id', $companyId)->count(),
            ];

            BalanceTransaction::where('company_id', $companyId)->delete();
            Balance::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'balances', $counts);

            return $counts;
        });
    }

    /**
     * Reset Invoices and Items
     */
    public function resetInvoices(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'invoices', [
                Invoice::class,
                InvoiceItem::class
            ]);

            $counts = [
                'invoice_items' => InvoiceItem::where('company_id', $companyId)->count(),
                'invoices' => Invoice::where('company_id', $companyId)->count(),
            ];

            InvoiceItem::where('company_id', $companyId)->delete();
            Invoice::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'invoices', $counts);

            return $counts;
        });
    }

    /**
     * Reset CashBox Movements
     */
    public function resetCashBox(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'cashbox', [CashBox::class]);

            $counts = [
                'cash_box_movements' => CashBox::where('company_id', $companyId)->count(),
            ];

            CashBox::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'cashbox', $counts);

            return $counts;
        });
    }

    /**
     * Reset All Data for Company
     */
    public function resetAll(string $companyId): array
    {
        return DB::transaction(function () use ($companyId) {
            $this->backupModule($companyId, 'all', [
                Product::class,
                Lot::class,
                Movement::class,
                Balance::class,
                BalanceTransaction::class,
                Invoice::class,
                InvoiceItem::class,
                InternalRequest::class,
                InternalRequestItem::class,
                CashBox::class
            ]);

            $counts = [
                'products' => Product::where('company_id', $companyId)->count(),
                'lots' => Lot::where('company_id', $companyId)->count(),
                'movements' => Movement::where('company_id', $companyId)->count(),
                'balances' => Balance::where('company_id', $companyId)->count(),
                'invoices' => Invoice::where('company_id', $companyId)->count(),
                'internal_requests' => InternalRequest::where('company_id', $companyId)->count(),
                'cashbox' => CashBox::where('company_id', $companyId)->count(),
            ];

            // Cascading deletions manually to be safe
            InternalRequestItem::where('company_id', $companyId)->delete();
            InternalRequest::where('company_id', $companyId)->delete();
            
            InvoiceItem::where('company_id', $companyId)->delete();
            Invoice::where('company_id', $companyId)->delete();

            CashBox::where('company_id', $companyId)->delete();

            BalanceTransaction::where('company_id', $companyId)->delete();
            Balance::where('company_id', $companyId)->delete();

            Movement::where('company_id', $companyId)->delete();
            Lot::where('company_id', $companyId)->delete();
            Product::where('company_id', $companyId)->delete();

            $this->logAudit($companyId, 'all', $counts);

            return $counts;
        });
    }

    /**
     * Generate backup for specific modules/classes
     */
    private function backupModule(string $companyId, string $moduleName, array $classes): void
    {
        $date = now()->format('Y-m-d_H-i-s');
        $directory = "backups/{$companyId}/{$date}";
        
        foreach ($classes as $class) {
            $tableName = (new $class)->getTable();
            $data = $class::where('company_id', $companyId)->get();

            if ($data->isEmpty()) continue;

            $csvData = [];
            $headers = array_keys($data->first()->toArray());
            $csvData[] = implode(',', $headers);

            foreach ($data as $row) {
                $values = array_map(function($val) {
                    return '"' . str_replace('"', '""', $val) . '"';
                }, $row->toArray());
                $csvData[] = implode(',', $values);
            }

            $filename = "{$directory}/{$tableName}.csv";
            Storage::put($filename, implode("\n", $csvData));
            Log::info("Backup generated: {$filename}");
        }
    }

    /**
     * Log reset action to AuditService
     */
    private function logAudit(string $companyId, string $module, array $counts): void
    {
        $summary = [];
        foreach ($counts as $key => $count) {
            $summary[] = "{$key}: {$count}";
        }
        $note = "Reset executado no módulo {$module}. Registros apagados: " . implode(', ', $summary);

        // We use a dummy model or Company model for auditing global actions if needed, 
        // but AuditService::record expects a Model.
        $company = \App\Models\Company::find($companyId);
        
        AuditService::record(
            auditable: $company,
            action: Audit::ACTION_RESET,
            note: $note
        );
    }
}
