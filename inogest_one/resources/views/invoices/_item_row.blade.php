{{-- resources/views/invoices/_item_row.blade.php --}}
{{-- Linha de Item da Fatura (usado no formulário dinâmico) --}}

@php
    $item = $item ?? [];
@endphp

<div class="item-row grid grid-cols-12 gap-3 items-end p-4 bg-slate-50 rounded-xl border border-slate-200">
    <div class="col-span-3">
        <label class="block text-sm font-medium text-slate-700 mb-1">Produto *</label>
        <input type="text" 
               name="items[{{ $index }}][product_name]" 
               value="{{ old('items.' . $index . '.product_name', $item['product_name'] ?? '') }}"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
               required>
    </div>
    <div class="col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Categoria</label>
        <select name="items[{{ $index }}][category]" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
            <option value="Outros" {{ old('items.' . $index . '.category', $item['category'] ?? 'Outros') === 'Outros' ? 'selected' : '' }}>Outros</option>
            <option value="Cozinha" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Cozinha' ? 'selected' : '' }}>Cozinha</option>
            <option value="Bar" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Bar' ? 'selected' : '' }}>Bar</option>
            <option value="Pastelaria" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Pastelaria' ? 'selected' : '' }}>Pastelaria</option>
            <option value="Padaria" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Padaria' ? 'selected' : '' }}>Padaria</option>
            <option value="Serviços Gerais" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Serviços Gerais' ? 'selected' : '' }}>Serviços Gerais</option>
        </select>
    </div>
    <div class="col-span-1">
        <label class="block text-sm font-medium text-slate-700 mb-1">Qtd *</label>
        <input type="number" 
               step="0.001" 
               name="items[{{ $index }}][quantity]" 
               value="{{ old('items.' . $index . '.quantity', $item['quantity'] ?? '') }}"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm item-quantity"
               required>
    </div>
    <div class="col-span-1">
        <label class="block text-sm font-medium text-slate-700 mb-1">Unidade</label>
        <input type="text" 
               name="items[{{ $index }}][unit]" 
               value="{{ old('items.' . $index . '.unit', $item['unit'] ?? 'Un') }}"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
    </div>
    <div class="col-span-1">
        <label class="block text-sm font-medium text-slate-700 mb-1">Preço Unit.</label>
        <input type="number" 
               step="0.01" 
               name="items[{{ $index }}][unit_price]" 
               value="{{ old('items.' . $index . '.unit_price', $item['unit_price'] ?? '') }}"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm item-price">
    </div>
    <div class="col-span-1">
        <label class="block text-sm font-medium text-slate-700 mb-1">Total</label>
        <input type="text" 
               name="items[{{ $index }}][total_price]" 
               id="total-{{ $index }}"
               value="{{ old('items.' . $index . '.total_price', $item['total_price'] ?? '') }}"
               class="w-full rounded-lg border-slate-300 bg-slate-100 text-sm font-semibold"
               readonly>
    </div>
    <div class="col-span-2">
        <button type="button" onclick="removeItem(this)" class="w-full py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors text-sm font-medium">
            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
</div>
