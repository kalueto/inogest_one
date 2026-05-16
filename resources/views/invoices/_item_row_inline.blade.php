{{-- resources/views/invoices/_item_row_inline.blade.php --}}
{{-- Linha de Item Inline (sem labels - header já existe) --}}

@php
    $item = $item ?? [];
@endphp

<div class="item-row grid grid-cols-12 gap-4 items-end p-4 box-border bg-slate-50 rounded-lg border border-slate-200 hover:bg-slate-100 transition-colors w-full">
    <div class="col-span-4">
        <input type="text"
               name="items[{{ $index }}][product_name]"
               value="{{ old('items.' . $index . '.product_name', $item['product_name'] ?? '') }}"
               placeholder="Nome do produto"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
               required>
    </div>
    <div class="col-span-1">
        <input type="number"
               step="0.001"
               name="items[{{ $index }}][quantity]"
               value="{{ old('items.' . $index . '.quantity', $item['quantity'] ?? '') }}"
               placeholder="0"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm item-quantity text-center"
               required>
    </div>
    <div class="col-span-1">
        <input type="text"
               name="items[{{ $index }}][unit]"
               value="{{ old('items.' . $index . '.unit', $item['unit'] ?? 'Un') }}"
               placeholder="Un"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm text-center">
    </div>
    <div class="col-span-2">
        <input type="number"
               step="0.01"
               name="items[{{ $index }}][unit_price]"
               value="{{ old('items.' . $index . '.unit_price', $item['unit_price'] ?? '') }}"
               placeholder="0.00"
               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm item-price text-right"
               required>
    </div>
    <div class="col-span-3">
        <input type="text"
               name="items[{{ $index }}][total_price]"
               id="total-{{ $index }}"
               value="{{ old('items.' . $index . '.total_price', $item['total_price'] ?? '') }}"
               class="w-full rounded-lg border-slate-300 bg-slate-200 text-sm font-bold text-right"
               readonly>
    </div>
    <div class="col-span-1">
        <button type="button" onclick="removeItem(this)" class="w-full py-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors text-sm font-medium">
            <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
</div>
