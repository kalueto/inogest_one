<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Invoice;

class RecentInvoicesDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $recent = Invoice::where('tenant_id', $tenantId)
            ->with('supplier')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $invoices = $recent->map(fn($invoice) => [
            'number' => $invoice->invoice_number,
            'supplier' => $invoice->supplier?->name,
            'amount' => $this->formatCurrency($invoice->total_amount ?? 0),
            'status' => $invoice->status,
            'date' => $invoice->purchase_date->format('d/m/Y'),
        ])->toArray();

        return [
            'total_recent' => count($invoices),
            'invoices' => $invoices,
        ];
    }
}
