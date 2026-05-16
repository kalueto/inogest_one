@extends('layouts.app')

@section('title', 'Entrada por Fatura')

@section('header', 'Entrada de Stock por Fatura')

@section('content')
<div class="space-y-6 pb-20">
    <x-card padding="p-6 md:p-8" shadow="true">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)] text-xs font-bold mb-3 tracking-wider uppercase" style="border-radius: var(--radius-tag);">
                    <i class="fas fa-file-invoice"></i>
                    Módulo de Inventário
                </div>
                <h1 class="text-2xl font-bold text-[var(--text-primary)] tracking-tight">Entrada de Stock</h1>
                <p class="text-[var(--text-secondary)] mt-2">Registe a entrada de produtos no armazém via fatura de fornecedor.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('invoices.index') }}">
                    <x-button variant="secondary" icon="fas fa-arrow-left">
                        Voltar
                    </x-button>
                </a>
            </div>
        </div>
    </x-card>

    @if(session('success'))
        <x-alert type="success" dismissible>{{ session('success') }}</x-alert>
    @endif

    @if(session('error'))
        <x-alert type="danger" dismissible>{{ session('error') }}</x-alert>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST" class="space-y-6" id="invoiceForm">
        @csrf

        <x-card padding="p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-[var(--nexa-primary-light)] flex items-center justify-center text-[var(--nexa-primary)]">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h3 class="text-lg font-bold text-[var(--text-primary)] uppercase tracking-tight">Dados da Fatura</h3>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <div class="mb-8 p-6 bg-[var(--nexa-primary-light)] border border-[var(--nexa-primary)]" style="border-radius: var(--radius-card);">
                <x-select label="Super Admin: Selecione a Empresa" name="company_id" id="company_id" required :error="$errors->first('company_id')">
                    <option value="">Selecione a empresa...</option>
                    @foreach(\App\Models\Company::orderBy('name')->get() as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }} ({{ $company->nif }})
                        </option>
                    @endforeach
                </x-select>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <x-input label="Nº da Fatura" name="invoice_number" id="invoice_number" placeholder="Ex.: FT-2026-001" value="{{ old('invoice_number') }}" required :error="$errors->first('invoice_number')" />

                <x-select label="Fornecedor" name="supplier_id" id="supplier_id" :error="$errors->first('supplier_id')">
                    <option value="">Selecione...</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company_name }}
                        </option>
                    @endforeach
                </x-select>

                <x-input label="Data da Emissão" name="issue_date" id="issue_date" type="date" value="{{ old('issue_date', date('Y-m-d')) }}" required :error="$errors->first('issue_date')" />

                <x-input label="Data da Compra" name="purchase_date" id="purchase_date" type="date" value="{{ old('purchase_date', date('Y-m-d')) }}" :error="$errors->first('purchase_date')" />
            </div>

            <div class="mt-8 pt-6 border-t border-[var(--border-card)] flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <p class="text-xs font-bold text-[var(--text-muted)] uppercase tracking-wider mb-1">Total Geral da Fatura</p>
                    <div class="text-4xl font-bold text-[var(--nexa-primary)] tracking-tight" id="grandTotal">0,00 KZ</div>
                </div>
                <div class="bg-[var(--bg-input)] px-6 py-4 border border-[var(--border-card)] flex items-center gap-6" style="border-radius: var(--radius-card);">
                    <div class="text-center">
                        <p class="text-xs text-[var(--text-muted)] uppercase tracking-wider mb-1">Limite Plano</p>
                        <p class="text-lg font-bold text-[var(--text-primary)]" id="planLimit">{{ auth()->user()->company->plan_item_limit ?? 20 }}</p>
                    </div>
                    <div class="w-px h-8 bg-[var(--border-card)]"></div>
                    <div class="text-center">
                        <p class="text-xs text-[var(--text-muted)] uppercase tracking-wider mb-1">Itens Usados</p>
                        <p class="text-lg font-bold text-[var(--nexa-primary)]" id="itemCounter">0</p>
                    </div>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="px-8 py-6 border-b border-[var(--border-card)] bg-[var(--bg-input)] flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[var(--nexa-success-light)] flex items-center justify-center text-[var(--nexa-success)]">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[var(--text-primary)] uppercase tracking-tight">Itens da Fatura</h3>
                </div>
                <x-button type="button" id="btnAddItem" variant="primary" icon="fas fa-plus" size="sm">
                    Adicionar Item
                </x-button>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="w-full border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">
                            <th class="px-4 py-3 text-left">Produto</th>
                            <th class="px-4 py-3 text-left">Área</th>
                            <th class="px-4 py-3 text-center w-24">Qtd</th>
                            <th class="px-4 py-3 text-center w-20">Un.</th>
                            <th class="px-4 py-3 text-right">Preço Unit.</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3 text-center">Validade</th>
                            <th class="px-4 py-3 text-center">Mín.</th>
                            <th class="px-4 py-3 text-center">Acções</th>
                        </tr>
                    </thead>
                    <tbody id="itemsContainer">
                        @if(old('items'))
                            @foreach(old('items') as $index => $item)
                                @include('invoices._item_row_full', ['index' => $index, 'item' => $item])
                            @endforeach
                        @else
                            @include('invoices._item_row_full', ['index' => 0, 'item' => null])
                        @endif
                    </tbody>
                </table>
            </div>

            <div id="itemCountDisplay" class="hidden m-6 px-4 py-3 bg-[var(--nexa-primary-light)] border border-[var(--nexa-primary)] text-xs font-bold text-[var(--nexa-primary)] uppercase tracking-wider text-center" style="border-radius: var(--radius-card);">
                <span id="currentCount">0</span> de <span id="maxCount">{{ auth()->user()->company->plan_item_limit ?? 20 }}</span> itens adicionados
            </div>
        </x-card>

        <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-4">
            <a href="{{ route('invoices.index') }}" class="text-sm font-bold text-[var(--text-muted)] hover:text-[var(--text-primary)] uppercase tracking-wider transition-colors">
                Cancelar e Voltar
            </a>

            <x-button type="submit" id="btnSubmit" variant="success" icon="fas fa-check-circle" size="lg" disabled>
                Finalizar Fatura
            </x-button>
        </div>

        <x-alert type="warning" id="limitWarning" class="hidden">
            <strong>Atenção Necessária:</strong> Adicione pelo menos um item válido para poder processar esta fatura.
        </x-alert>
    </form>
</div>

@push('scripts')
<script>
let itemIndex = {{ old('items') ? count(old('items')) : 1 }};
const PLAN_ITEM_LIMIT = {{ auth()->user()->company->plan_item_limit ?? 20 }};

function updateItemCount() {
    const count = document.querySelectorAll('.item-row').length;
    const btnSubmit = document.getElementById('btnSubmit');
    const limitWarning = document.getElementById('limitWarning');
    const itemCounter = document.getElementById('itemCounter');
    const btnAddItem = document.getElementById('btnAddItem');

    if (itemCounter) itemCounter.textContent = count;

    if (limitWarning) {
        if (count === 0) {
            limitWarning.classList.remove('hidden');
            if (btnSubmit) btnSubmit.disabled = true;
        } else {
            limitWarning.classList.add('hidden');
            if (btnSubmit) btnSubmit.disabled = false;
        }
    }

    if (btnAddItem) {
        if (count >= PLAN_ITEM_LIMIT) {
            btnAddItem.disabled = true;
            btnAddItem.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            btnAddItem.disabled = false;
            btnAddItem.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }
}

function addItem() {
    const count = document.querySelectorAll('.item-row').length;
    if (count >= PLAN_ITEM_LIMIT) {
        alert(`Limite de ${PLAN_ITEM_LIMIT} itens atingido para o teu plano!`);
        return;
    }

    const container = document.getElementById('itemsContainer');
    const html = getItemRowHTML(itemIndex);
    container.insertAdjacentHTML('beforeend', html);

    const newRow = container.lastElementChild;
    setupRowCalculations(newRow);

    itemIndex++;
    updateItemCount();
}

function removeItem(button) {
    const row = button.closest('tr');
    const container = document.getElementById('itemsContainer');

    if (container.querySelectorAll('.item-row').length > 1) {
        row.remove();
        updateItemCount();
        calculateTotal();
    } else {
        alert('A fatura deve ter pelo menos um item.');
    }
}

function setupRowCalculations(row) {
    const quantityInput = row.querySelector('.item-quantity');
    const priceInput = row.querySelector('.item-price');
    const totalInput = row.querySelector('.item-total');

    if (quantityInput && priceInput && totalInput) {
        const calculateRow = () => {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const total = quantity * price;
            totalInput.value = total.toFixed(2);
            calculateTotal();
        };

        quantityInput.addEventListener('input', calculateRow);
        priceInput.addEventListener('input', calculateRow);
        calculateRow();
    }
}

function getItemRowHTML(index) {
    return `<tr class="item-row bg-[var(--bg-input)] hover:bg-[var(--bg-hover)] transition-all group">
        <td class="py-4 px-4 border-l border-y border-[var(--border-card)]" style="border-top-left-radius: var(--radius-card); border-bottom-left-radius: var(--radius-card);">
            <input type="text" name="items[${index}][product_name]" placeholder="Produto..." 
                   class="w-full px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-semibold focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);" required>
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)]">
            <select name="items[${index}][category]" class="w-full px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-semibold focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);">
                <option value="Outros">Outros</option>
                <option value="Cozinha">Cozinha</option>
                <option value="Bar">Bar</option>
                <option value="Pastelaria">Pastelaria</option>
                <option value="Padaria">Padaria</option>
                <option value="Serviços Gerais">Serviços Gerais</option>
            </select>
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-center">
            <input type="number" step="0.001" name="items[${index}][quantity]" placeholder="0" 
                   class="w-20 mx-auto px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-bold text-center item-quantity focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);" required>
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-center">
            <input type="text" name="items[${index}][unit]" value="Un" 
                   class="w-16 mx-auto px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-bold text-center focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);">
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-right">
            <input type="number" step="0.01" name="items[${index}][unit_price]" placeholder="0" 
                   class="w-28 px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-bold text-right item-price focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);" required>
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-right">
            <input type="text" name="items[${index}][total_price]" 
                   class="w-28 px-3 py-2 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--nexa-primary)] text-sm font-bold text-right item-total" style="border-radius: var(--radius-input);" readonly>
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-center">
            <input type="date" name="items[${index}][expiration_date]" 
                   class="w-full px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-xs font-semibold focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);">
        </td>
        <td class="py-4 px-4 border-y border-[var(--border-card)] text-center">
            <input type="number" name="items[${index}][minimum_stock]" placeholder="0" 
                   class="w-16 mx-auto px-3 py-2 bg-[var(--bg-card)] border border-[var(--border-input)] text-[var(--text-primary)] text-sm font-bold text-center focus:ring-2 focus:ring-[var(--nexa-primary)]" style="border-radius: var(--radius-input);">
        </td>
        <td class="py-4 px-4 border-r border-y border-[var(--border-card)] text-center" style="border-top-right-radius: var(--radius-card); border-bottom-right-radius: var(--radius-card);">
            <button type="button" onclick="removeItem(this)" class="p-2 text-[var(--text-muted)] hover:text-[var(--nexa-danger)] transition-colors">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    </tr>`;
}

function calculateTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const totalInput = row.querySelector('.item-total');
        if (totalInput) {
            const total = parseFloat(totalInput.value) || 0;
            grandTotal += total;
        }
    });

    const grandTotalElement = document.getElementById('grandTotal');
    if (grandTotalElement) {
        grandTotalElement.textContent = grandTotal.toLocaleString('pt-AO', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' KZ';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const btnAddItem = document.getElementById('btnAddItem');
    if (btnAddItem) btnAddItem.addEventListener('click', addItem);

    document.querySelectorAll('.item-row').forEach(row => setupRowCalculations(row));

    updateItemCount();
    calculateTotal();
});
</script>
@endpush
@endsection
