{{-- resources/views/components/table.blade.php --}}
{{-- Componente de Tabela --}}

@props([
    'columns' => [],
    'rows' => [],
    'emptyMessage' => 'Nenhum registro encontrado.',
    'striped' => true,
    'hoverable' => true,
    'sortable' => false,
    'sortField' => null,
    'sortDirection' => 'asc',
    'onSort' => null,
    'actions' => false,
    'actionsLabel' => 'Ações',
    'checkboxes' => false,
    'selectable' => false
])

<div class="overflow-x-auto">
    <div class="inline-block min-w-full align-middle">
        <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        @if($checkboxes)
                            <th scope="col" class="relative px-6 py-3">
                                <input 
                                    type="checkbox" 
                                    class="rounded border-slate-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    onchange="document.querySelectorAll('tbody input[type=\'checkbox\']').forEach(cb => cb.checked = this.checked)"
                                >
                            </th>
                        @endif
                        
                        @foreach($columns as $key => $column)
                            <th 
                                scope="col" 
                                class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider {{ $sortable && ($column['sortable'] ?? true) ? 'cursor-pointer hover:bg-slate-100' : '' }}"
                                @if($sortable && ($column['sortable'] ?? true))
                                    wire:click="$set('sortField', '{{ $key }}')"
                                @endif
                            >
                                <div class="flex items-center gap-2">
                                    {{ $column['label'] ?? $column }}
                                    
                                    @if($sortable && ($column['sortable'] ?? true) && $sortField === $key)
                                        <svg class="w-4 h-4 {{ $sortDirection === 'desc' ? 'transform rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>
                        @endforeach
                        
                        @if($actions)
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">
                                {{ $actionsLabel }}
                            </th>
                        @endif
                    </tr>
                </thead>
                
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($rows as $index => $row)
                        <tr class="{{ $striped && $index % 2 === 0 ? 'bg-slate-50' : '' }} {{ $hoverable ? 'hover:bg-slate-50 transition-colors' : '' }}">
                            @if($checkboxes)
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input 
                                        type="checkbox" 
                                        class="rounded border-slate-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        value="{{ $row['id'] ?? $index }}"
                                    >
                                </td>
                            @endif
                            
                            @foreach($columns as $key => $column)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                    @if(isset($column['render']))
                                        {!! $column['render']($row, $index) !!}
                                    @elseif(is_array($row))
                                        {{ $row[$key] ?? '' }}
                                    @else
                                        {{ $row->{$key} ?? '' }}
                                    @endif
                                </td>
                            @endforeach
                            
                            @if($actions)
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    {{ $actions }}
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + ($actions ? 1 : 0) + ($checkboxes ? 1 : 0) }}" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="mt-2 text-slate-600">{{ $emptyMessage }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                
                @if(isset($footer))
                    <tfoot class="bg-slate-50">
                        <tr>
                            <td colspan="{{ count($columns) + ($actions ? 1 : 0) + ($checkboxes ? 1 : 0) }}" class="px-6 py-3">
                                {{ $footer }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
