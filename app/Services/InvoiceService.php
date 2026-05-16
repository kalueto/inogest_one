<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Lot;
use App\Models\Movement;
use App\Models\Balance;
use App\Models\CashBox;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class InvoiceService
{
    protected BalanceService $balanceService;
    protected StockService $stockService;

    public function __construct(BalanceService $balanceService, StockService $stockService)
    {
        $this->balanceService = $balanceService;
        $this->stockService = $stockService;
    }

    public function createWithItems(array $data): Invoice
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();
            
            if (!$user) {
                throw new Exception('Usuário não autenticado.');
            }

            // Resolução de company_id com prioridade:
            // 1. Explicitamente fornecido no request (para Super Admin)
            // 2. Do container (injetado pelo middleware)
            // 3. Do usuário (para usuários normais)
            $companyId = $data['company_id'] 
                ?? (app()->bound('current_company_id') ? app('current_company_id') : null)
                ?? $user->company_id
                ?? null;

            if (!$companyId) {
                Log::error('InvoiceService: company_id não determinado', [
                    'user_id' => $user->id,
                    'is_super_admin' => method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin(),
                    'data' => $data,
                ]);
                throw new Exception(
                    'Não foi possível determinar a Empresa (company_id). ' .
                    'Super Admin deve selecionar uma empresa antes de criar a fatura.'
                );
            }

            // Injetar company_id no container para que todos os models com BelongsToCompany possam usá-lo
            app()->instance('current_company_id', (string) $companyId);

            $userId = $user->id;

            // Criar invoice
            $invoice = Invoice::create([
                'company_id' => $companyId,
                'supplier_id' => $data['supplier_id'] ?? null,
                'invoice_number' => $data['invoice_number'],
                'issue_date' => $data['issue_date'],
                'purchase_date' => $data['purchase_date'] ?? $data['issue_date'],
                'total_amount' => 0,
                'status' => 'DRAFT',
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            $totalAmount = 0;

            // Processar cada item
            foreach ($data['items'] as $itemData) {
                $itemTotal = ($itemData['quantity'] ?? 0) * ($itemData['unit_price'] ?? 0);
                $totalAmount += $itemTotal;

                // Criar invoice item
                $invoiceItem = InvoiceItem::create([
                    'company_id' => $companyId,
                    'invoice_id' => $invoice->id,
                    'product_name' => $itemData['product_name'],
                    'category' => $itemData['category'] ?? 'Outros',
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'] ?? 'Un',
                    'unit_price' => $itemData['unit_price'] ?? 0,
                    'total_price' => $itemTotal,
                    'expiration_date' => $itemData['expiration_date'] ?? null,
                    'minimum_stock' => $itemData['minimum_stock'] ?? 10,
                    'batch_code' => $itemData['batch_code'] ?? null,
                ]);

                // Encontrar ou criar produto
                $product = Product::where('name', $itemData['product_name'])
                    ->where('company_id', $companyId)
                    ->first() ?? Product::create([
                        'company_id' => $companyId,
                        'name' => $itemData['product_name'],
                        'category' => $itemData['category'] ?? 'Outros',
                        'unit' => $itemData['unit'] ?? 'Un',
                        'min_stock' => $itemData['minimum_stock'] ?? 10,
                        'unit_price' => $itemData['unit_price'] ?? 0,
                        'is_active' => true,
                    ]);

                if ($product->wasRecentlyCreated === false) {
                    $product->update([
                        'unit_price' => $itemData['unit_price'] ?? $product->unit_price,
                        'min_stock' => $itemData['minimum_stock'] ?? $product->min_stock,
                    ]);
                }

                // Criar lote
                $lot = Lot::create([
                    'company_id' => $companyId,
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'internal_code' => $this->generateLotCode($companyId),
                    'initial_quantity' => $itemData['quantity'],
                    'current_quantity' => $itemData['quantity'],
                    'unit_cost' => $itemData['unit_price'] ?? 0,
                    'expiration_date' => $itemData['expiration_date'] ?? null,
                ]);

                // Calcular stock atual
                $currentStock = $product->lots()->sum('current_quantity');

                // Criar movimento de entrada
                Movement::create([
                    'company_id' => $companyId,
                    'product_id' => $product->id,
                    'lot_id' => $lot->id,
                    'type' => Movement::TYPE_ENTRY,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'] ?? 0,
                    'total' => $itemTotal,
                    'balance_after' => $currentStock,
                    'reference' => "Fatura: {$data['invoice_number']}",
                    'user_id' => $userId,
                ]);

                Log::info('Invoice item processed', [
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'lot_id' => $lot->id,
                    'quantity' => $itemData['quantity'],
                ]);
            }

            // Atualizar total da invoice
            $invoice->update(['total_amount' => $totalAmount]);

            // AUDITORIA: Invoice criada
            AuditService::recordCreated($invoice, "Invoice criada com {$invoice->items()->count()} itens, total: {$totalAmount} KZ");

            // ✅ INTEGRAÇÃO COM BALANCE
            // Registrar compra no balance do dia
            try {
                $purchaseDate = $invoice->purchase_date ?? $invoice->issue_date ?? now()->toDateString();
                
                $this->balanceService->registerPurchase(
                    $companyId,
                    $purchaseDate,
                    $totalAmount,
                    "Invoice: {$invoice->invoice_number}"
                );

                Log::info('Invoice registered in balance', [
                    'invoice_id' => $invoice->id,
                    'company_id' => $companyId,
                    'date' => $purchaseDate,
                    'amount' => $totalAmount,
                ]);
            } catch (Exception $e) {
                Log::error('Failed to register invoice in balance', [
                    'invoice_id' => $invoice->id,
                    'error' => $e->getMessage(),
                ]);
                // Não lançar exceção - balance é opcional
                // A invoice foi criada com sucesso
            }

            return $invoice->fresh();
        });
    }

    public function finalize(Invoice $invoice, string $paymentSource = 'BALANCE', ?string $cashBoxId = null): Invoice
    {
        if (!$invoice->canBeFinalized()) {
            $status = $invoice->status;
            $count = $invoice->items()->count();
            throw new Exception("Bloqueio Financeiro: A fatura está em estado '$status' e tem $count itens associados. (Deve ser DRAFT e > 0 itens)");
        }

        return DB::transaction(function () use ($invoice, $paymentSource, $cashBoxId) {
            $totalAmount = (float) $invoice->total_amount;
            $companyId   = $invoice->company_id;

            // O utilizador solicitou que o débito no Balance ocorra "à medida que as faturas são salvas".
            // Portanto, o registro no Balance já foi feito no método createWithItems.
            // O finalize agora apenas altera o estado do documento e garante a auditoria.
            
            $invoice->update(['status' => 'FINALIZED']);

            // AUDITORIA: Invoice finalizada
            AuditService::recordFinalized($invoice, "Pagamento via {$paymentSource}, valor: {$totalAmount} KZ");

            Log::info('Invoice finalized', [
                'invoice_id' => $invoice->id,
                'payment_source' => $paymentSource,
                'amount' => $totalAmount,
            ]);

            return $invoice->fresh();
        });
    }

    public function cancel(Invoice $invoice): void
    {
        if ($invoice->status === 'CANCELLED') {
            throw new Exception('Fatura já está cancelada.');
        }

        DB::transaction(function () use ($invoice) {
            $companyId = $invoice->company_id;

            // Se estava finalizada, reverter o valor no saldo
            if ($invoice->status === 'FINALIZED') {
                $totalAmount = (float) $invoice->total_amount;

                $latestBalance = Balance::where('company_id', $companyId)
                    ->orderByDesc('date')
                    ->orderByDesc('created_at')
                    ->first();

                if ($latestBalance && $totalAmount > 0) {
                    $latestBalance->update([
                        'total_purchases' => max(0, $latestBalance->total_purchases - $totalAmount),
                        'final_balance'   => $latestBalance->final_balance + $totalAmount,
                    ]);
                }
            }

            // Reverter lotes e movimentos
            foreach ($invoice->items as $item) {
                $product = Product::where('name', $item->product_name)->where('company_id', $companyId)->first();
                if ($product) {
                    $lot = Lot::where('invoice_id', $invoice->id)->where('product_id', $product->id)->first();
                    if ($lot) {
                        Movement::where('lot_id', $lot->id)->delete();
                        $lot->delete();
                    }
                }
            }

            $invoice->items()->delete();
            $invoice->update(['status' => 'CANCELLED']);

            // AUDITORIA: Invoice cancelada
            AuditService::recordCancelled($invoice, "Invoice cancelada, lotes e movimentos revertidos");

            Log::info('Invoice cancelled', [
                'invoice_id' => $invoice->id,
                'company_id' => $companyId,
            ]);
        });
    }

    private function generateLotCode(string $companyId): string
    {
        return 'LOTE-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
