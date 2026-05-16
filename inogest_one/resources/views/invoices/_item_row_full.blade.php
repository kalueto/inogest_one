{{-- resources/views/invoices/_item_row_full.blade.php --}}
{{-- Linha de Item Completa (com todos os campos) --}}

@php
    $item = $item ?? [];
@endphp

<tr class="item-row bg-slate-50/50 dark:bg-slate-800/30 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-all group">
    <td class="py-4 px-4 rounded-l-2xl border-l border-y border-slate-100 dark:border-slate-800">
        <input type="text"
               name="items[{{ $index }}][product_name]"
               value="{{ old('items.' . $index . '.product_name', $item['product_name'] ?? '') }}"
               placeholder="Produto..."
               class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-semibold focus:ring-blue-500"
               required>
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800">
        <select name="items[{{ $index }}][category]" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-semibold focus:ring-blue-500">
            <option value="Outros" {{ old('items.' . $index . '.category', $item['category'] ?? 'Outros') === 'Outros' ? 'selected' : '' }}>Outros</option>
            <option value="Cozinha" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Cozinha' ? 'selected' : '' }}>Cozinha</option>
            <option value="Bar" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Bar' ? 'selected' : '' }}>Bar</option>
            <option value="Pastelaria" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Pastelaria' ? 'selected' : '' }}>Pastelaria</option>
            <option value="Padaria" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Padaria' ? 'selected' : '' }}>Padaria</option>
            <option value="Serviços Gerais" {{ old('items.' . $index . '.category', $item['category'] ?? '') === 'Serviços Gerais' ? 'selected' : '' }}>Serviços Gerais</option>
        </select>
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
        <input type="number"
               step="0.001"
               name="items[{{ $index }}][quantity]"
               value="{{ old('items.' . $index . '.quantity', $item['quantity'] ?? '') }}"
               placeholder="0"
               class="w-20 mx-auto rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-bold text-center item-quantity focus:ring-blue-500"
               required>
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
        <input type="text"
               name="items[{{ $index }}][unit]"
               value="{{ old('items.' . $index . '.unit', $item['unit'] ?? 'Un') }}"
               placeholder="Un"
               class="w-16 mx-auto rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-bold text-center focus:ring-blue-500">
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-right">
        <input type="number"
               step="0.01"
               name="items[{{ $index }}][unit_price]"
               value="{{ old('items.' . $index . '.unit_price', $item['unit_price'] ?? '') }}"
               placeholder="0"
               class="w-28 rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-bold text-right item-price focus:ring-blue-500"
               required>
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-right">
        <input type="text"
               name="items[{{ $index }}][total_price]"
               id="total-{{ $index }}"
               value="{{ old('items.' . $index . '.total_price', $item['total_price'] ?? '') }}"
               class="w-28 rounded-xl border-slate-200 bg-slate-100 dark:bg-slate-900/50 text-sm font-extrabold text-right item-total text-blue-600"
               readonly>
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
        <input type="date"
               name="items[{{ $index }}][expiration_date]"
               value="{{ old('items.' . $index . '.expiration_date', $item['expiration_date'] ?? '') }}"
               class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-xs font-semibold focus:ring-blue-500">
    </td>
    <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
        <input type="number"
               name="items[{{ $index }}][minimum_stock]"
               value="{{ old('items.' . $index . '.minimum_stock', $item['minimum_stock'] ?? '') }}"
               placeholder="0"
               class="w-16 mx-auto rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-sm font-bold text-center focus:ring-blue-500">
    </td>
    <td class="py-4 px-4 rounded-r-2xl border-r border-y border-slate-100 dark:border-slate-800 text-center">
        <button type="button" onclick="removeItem(this)" class="p-2 text-slate-300 hover:text-rose-500 transition-colors">
            <i data-lucide="trash-2" class="w-5 h-5"></i>
        </button>
    </td>
</tr>
