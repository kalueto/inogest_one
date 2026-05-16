<?php

namespace App\Services\Widgets\DataProviders;

use App\Models\Requisition;

class PendingRequisitionsDataProvider extends BaseDataProvider
{
    public function provide($user): array
    {
        $tenantId = $this->resolveCompanyId($user);

        $pending = Requisition::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->with('requester', 'product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $requisitions = $pending->map(fn($req) => [
            'id' => $req->id,
            'product_name' => $req->product?->name,
            'quantity' => $req->quantity,
            'requester' => $req->requester?->name,
            'created_at' => $req->created_at->format('d/m/Y H:i'),
        ])->toArray();

        return [
            'total_pending' => Requisition::where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->count(),
            'requisitions' => $requisitions,
        ];
    }
}
