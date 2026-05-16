@extends('layouts.app')

@section('title', 'Controlo de Estoque')

@section('header', 'Gestão de Inventário')

@section('content')
<div class="space-y-10">

    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Controlo de Estoque</h1>
            <p class="text-slate-500 font-medium mt-1">Gerencie o inventário e registre saídas</p>
        </div>
        <div class="flex items-center gap-3">
            <x-button variant="outline" size="sm" rounded="xl" href="{{ route('stock.export.pdf') }}">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </x-slot:icon>
                PDF
            </x-button>
            
            <x-button variant="outline" size="sm" rounded="xl" href="{{ route('stock.export.excel') }}">
                <x-slot:icon>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </x-slot:icon>
                Excel
            </x-button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-kpi-card 
            title="Total de Produtos" 
            value="{{ $summary['total_products'] }}" 
            color="blue"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </x-slot:icon>
        </x-kpi-card>

        <x-kpi-card 
            title="Itens em Stock" 
            value="{{ number_format($summary['total_items'], 2, '.', ',') }}" 
            color="emerald"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </x-slot:icon>
        </x-kpi-card>

        <x-kpi-card 
            title="Valor Total" 
            value="{{ number_format($summary['total_value'], 2, ',', '.') }} KZ" 
            color="indigo"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </x-slot:icon>
        </x-kpi-card>
    </div>

    {{-- Filtros e Tabela --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6 bg-slate-50/50">
            <h2 class="text-xl font-medium text-slate-900 tracking-tight">Inventário Atual</h2>
            
            <form method="GET" action="{{ route('stock.index') }}" class="flex flex-wrap items-center gap-4">
                <div class="relative group min-w-[300px]">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Pesquisar no estoque..." 
                           class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm font-medium focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all">
                </div>

                <select name="status" class="bg-white border border-slate-200 rounded-2xl px-6 py-3 text-sm font-medium focus:ring-4 focus:ring-blue-50 outline-none transition-all">
                    <option value="">Status: Todos</option>
                    <option value="in_stock" {{ request('status') === 'in_stock' ? 'selected' : '' }}>Em Stock</option>
                    <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Stock Baixo</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Sem Stock</option>
                </select>

                <x-button type="submit" variant="primary" size="md" rounded="2xl">Filtrar</x-button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="py-5 px-10 text-[10px] font-medium text-slate-400 uppercase tracking-widest">Produto</th>
                        <th class="py-5 px-6 text-right text-[10px] font-medium text-slate-400 uppercase tracking-widest">Quantidade</th>
                        <th class="py-5 px-6 text-right text-[10px] font-medium text-slate-400 uppercase tracking-widest">Preço Unitário</th>
                        <th class="py-5 px-6 text-right text-[10px] font-medium text-slate-400 uppercase tracking-widest">Preço Total</th>
                        <th class="py-5 px-6 text-center text-[10px] font-medium text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="py-5 px-10 text-center text-[10px] font-medium text-slate-400 uppercase tracking-widest">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($stock as $product)
                        @php
                            $qty = (float) $product->current_stock;
                            // Preço unitário médio baseado nos lotes disponíveis ou preço base do produto
                            $avgCost = $product->lots->where('current_quantity', '>', 0)->avg('unit_cost') ?? $product->unit_price;
                            $totalVal = $product->lots->where('current_quantity', '>', 0)->sum(fn($l) => $l->current_quantity * $l->unit_cost);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="py-6 px-10">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $product->name }}</p>
                                    <p class="text-[10px] font-medium text-slate-400 uppercase mt-0.5 tracking-wider">{{ $product->category ?? 'Geral' }}</p>
                                </div>
                            </td>
                            <td class="py-6 px-6 text-right">
                                <span class="text-sm font-medium text-slate-700">{{ number_format($qty, 0) }}</span>
                                <span class="text-[10px] font-medium text-slate-400 uppercase ml-1">{{ $product->unit }}</span>
                            </td>
                            <td class="py-6 px-6 text-right text-xs font-medium text-slate-500 italic">
                                {{ number_format($avgCost, 2, ',', '.') }} KZ
                            </td>
                            <td class="py-6 px-6 text-right">
                                <span class="text-sm font-medium text-blue-600">
                                    {{ number_format($totalVal, 2, ',', '.') }} KZ
                                </span>
                            </td>
                            <td class="py-6 px-6 text-center">
                                @if($qty <= 0)
                                    <span class="px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-medium rounded-full uppercase tracking-wider">Sem Stock</span>
                                @elseif($qty <= ($product->min_stock ?? 10))
                                    <span class="px-3 py-1 bg-amber-50 text-amber-600 text-[10px] font-medium rounded-full uppercase tracking-wider">Stock Baixo</span>
                                @else
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-medium rounded-full uppercase tracking-wider">Em Stock</span>
                                @endif
                            </td>
                            <td class="py-6 px-10">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="{{ route('movements.index', ['product_id' => $product->id]) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="Ver Movimentações">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-32 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <svg class="w-16 h-16 mb-6 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 008.586 13H6"/></svg>
                                    <p class="text-xl font-medium tracking-tight">Nenhum produto em estoque</p>
                                    <p class="text-sm mt-1 opacity-80 text-slate-500">Tente ajustar os filtros ou pesquisar por outro termo.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stock->hasPages())
            <div class="px-10 py-6 border-t border-slate-100 bg-slate-50/30">
                {{ $stock->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
