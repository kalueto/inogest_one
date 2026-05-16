@extends('layouts.app')

@section('title', 'Gestão de Caixa')

@section('content')
<div class="space-y-6 pb-10">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[var(--text-primary)]">Gestão de Caixa</h1>
            <p class="mt-1 text-sm text-[var(--text-secondary)]">Caixa de compras informais da empresa</p>
        </div>
    </div>

    @if(session('success'))
        <x-alert type="success" dismissible>
            {{ session('success') }}
        </x-alert>
    @endif

    @if(session('error'))
        <x-alert type="danger" dismissible>
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-kpi-card 
            title="Saldo Atual" 
            value="{{ number_format($cashBox->balance, 2, ',', '.') }} Kz" 
            icon="fas fa-wallet" 
            color="success" />
        
        <x-kpi-card 
            title="Total Recebido" 
            value="{{ number_format($cashBox->total_received, 2, ',', '.') }} Kz" 
            icon="fas fa-arrow-up" 
            color="primary" />
        
        <x-kpi-card 
            title="Total Gasto" 
            value="{{ number_format($cashBox->total_spent, 2, ',', '.') }} Kz" 
            icon="fas fa-arrow-down" 
            color="danger" />
    </div>

    <div class="flex flex-wrap gap-4">
        <x-button variant="success" icon="fas fa-plus" onclick="openAddFundsModal()">
            Adicionar Valor ao Caixa
        </x-button>
        <x-button variant="primary" icon="fas fa-shopping-cart" onclick="openPurchaseModal()">
            Nova Compra Informal
        </x-button>
    </div>

    <x-card>
        <div class="px-6 py-4 border-b border-[var(--border-card)]">
            <h2 class="text-lg font-semibold text-[var(--text-primary)]">Compras Informais Recentes</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-[var(--border-card)] bg-[var(--bg-input)]">
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Data</th>
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Produto</th>
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Categoria</th>
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Quantidade</th>
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Fornecedor</th>
                        <th class="text-right text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider py-3 px-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPurchases as $purchase)
                    <tr class="border-b border-[var(--border-card)] hover:bg-[var(--bg-hover)] transition-colors">
                        <td class="py-4 px-4 text-sm text-[var(--text-primary)]">
                            {{ $purchase->purchase_date ? $purchase->purchase_date->format('d/m/Y') : $purchase->created_at->format('d/m/Y') }}
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-sm font-medium text-[var(--text-primary)]">{{ $purchase->product_name }}</div>
                            @if($purchase->batch_code)
                            <div class="text-xs text-[var(--text-muted)]">Lote: {{ $purchase->batch_code }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-sm text-[var(--text-secondary)]">
                            {{ $purchase->category ?? '-' }}
                        </td>
                        <td class="py-4 px-4 text-sm text-[var(--text-primary)]">
                            {{ number_format($purchase->quantity, 2) }} {{ $purchase->unit }}
                        </td>
                        <td class="py-4 px-4 text-sm text-[var(--text-secondary)]">
                            {{ $purchase->supplier ?? '-' }}
                        </td>
                        <td class="py-4 px-4 text-right text-sm font-medium text-[var(--text-primary)]">
                            {{ number_format($purchase->total_price, 2, ',', '.') }} Kz
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-sm text-[var(--text-secondary)]">
                            <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                            <p>Nenhuma compra registada ainda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<div id="addFundsModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeAddFundsModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-[var(--bg-card)] border border-[var(--border-card)] max-w-md w-full p-6" style="border-radius: var(--radius-modal);">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-[var(--text-primary)]">Adicionar Valor ao Caixa</h3>
                <button onclick="closeAddFundsModal()" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)] transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('cash-boxes.add-funds', $cashBox->id) }}">
                @csrf
                <div class="space-y-4">
                    <x-input 
                        label="Valor" 
                        name="amount" 
                        type="number" 
                        step="0.01" 
                        required 
                        icon="fas fa-money-bill-wave"
                        placeholder="0,00" />
                    
                    <x-input 
                        label="Descrição" 
                        name="description" 
                        type="text"
                        placeholder="Ex: Reforço de caixa" />
                    
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Observação</label>
                        <textarea name="observation" rows="2" 
                                  class="w-full px-3 py-2 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:ring-2 focus:ring-[var(--nexa-primary)] focus:border-transparent transition-all duration-200" 
                                  style="border-radius: var(--radius-input);"
                                  placeholder="Notas adicionais..."></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <x-button type="button" variant="secondary" onclick="closeAddFundsModal()">
                        Cancelar
                    </x-button>
                    <x-button type="submit" variant="success">
                        Adicionar
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="purchaseModal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closePurchaseModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-[var(--bg-card)] border border-[var(--border-card)] max-w-2xl w-full p-6 max-h-[90vh] overflow-y-auto" style="border-radius: var(--radius-modal);">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-[var(--text-primary)]">Nova Compra Informal</h3>
                <button onclick="closePurchaseModal()" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)] transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('cash-boxes.purchase-product', $cashBox->id) }}" onsubmit="calculateTotal()">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <x-input label="Nome do Produto" name="product_name" required placeholder="Ex: Tomate" />
                    </div>

                    <x-select label="Categoria" name="category" required>
                        <option value="">Selecione</option>
                        <option value="Cozinha">Cozinha</option>
                        <option value="Bar">Bar</option>
                        <option value="Pastelaria">Pastelaria</option>
                        <option value="Padaria">Padaria</option>
                        <option value="Administrativa">Administrativa</option>
                        <option value="Higienizacao">Higienização</option>
                        <option value="ServicoGeral">Serviço Geral</option>
                    </x-select>

                    <x-input label="Fornecedor" name="supplier" placeholder="Ex: Mercado Central" />

                    <x-input label="Quantidade" name="quantity" type="number" step="0.001" required placeholder="0" oninput="calculateTotal()" />

                    <x-select label="Unidade/Peso" name="unit" required>
                        <option value="">Selecione</option>
                        <option value="kg">kg</option>
                        <option value="g">g</option>
                        <option value="un">un</option>
                        <option value="l">l</option>
                        <option value="ml">ml</option>
                        <option value="pacote">pacote</option>
                        <option value="caixa">caixa</option>
                    </x-select>

                    <x-input label="Preço Unitário (Kz)" name="unit_price" type="number" step="0.01" required placeholder="0,00" oninput="calculateTotal()" />

                    <x-input label="Preço Total (Kz)" id="total_price_display" readonly placeholder="0,00" />

                    <x-input label="Data da Compra" name="purchase_date" type="date" required value="{{ date('Y-m-d') }}" />

                    <x-input label="Data de Expiração" name="expiry_date" type="date" />

                    <x-input label="Stock Mínimo" name="minimum_stock" type="number" step="0.001" placeholder="0" />

                    <x-input label="Código do Lote" name="batch_code" placeholder="Ex: L2024-001" />

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Notas</label>
                        <textarea name="notes" rows="2" 
                                  class="w-full px-3 py-2 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:ring-2 focus:ring-[var(--nexa-primary)] focus:border-transparent transition-all duration-200" 
                                  style="border-radius: var(--radius-input);"
                                  placeholder="Observações sobre o produto..."></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-button type="button" variant="secondary" onclick="closePurchaseModal()">
                        Cancelar
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Registrar Compra
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openAddFundsModal() {
    document.getElementById('addFundsModal').classList.remove('hidden');
}

function closeAddFundsModal() {
    document.getElementById('addFundsModal').classList.add('hidden');
}

function openPurchaseModal() {
    document.getElementById('purchaseModal').classList.remove('hidden');
}

function closePurchaseModal() {
    document.getElementById('purchaseModal').classList.add('hidden');
}

function calculateTotal() {
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const unitPrice = parseFloat(document.getElementById('unit_price').value) || 0;
    const total = quantity * unitPrice;
    document.getElementById('total_price_display').value = total.toFixed(2);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddFundsModal();
        closePurchaseModal();
    }
});
</script>
@endpush
@endsection
