@extends('layouts.app')

@section('title', $bom->name)
@section('header', 'Ficha Técnica: ' . $bom->name)

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('bom.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h1 class="text-3xl font-semibold text-slate-900 tracking-tight">{{ $bom->name }}</h1>
            <p class="text-slate-500 font-medium">Ficha Técnica ID: {{ substr($bom->id, 0, 8) }} • {{ $bom->category }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <form action="{{ route('bom.duplicate', $bom) }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-2 bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-slate-900/10 hover:scale-105 transition-all">
                <i data-lucide="copy" class="w-5 h-5"></i>
                Duplicar
            </button>
        </form>
        <a href="{{ route('bom.edit', $bom) }}" class="flex items-center gap-2 bg-amber-500 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-amber-500/10 hover:scale-105 transition-all">
            <i data-lucide="edit-3" class="w-5 h-5"></i>
            Editar
        </a>
        <form action="{{ route('bom.destroy', $bom) }}" method="POST" onsubmit="return confirm('Excluir esta ficha permanentemente?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-12 h-12 bg-rose-50 text-rose-500 rounded-2xl border border-rose-100 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    {{-- Coluna 1: Resumo --}}
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-6">Métricas Financeiras</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-semibold text-slate-400">Custo Total</span>
                    <span class="text-lg font-bold text-rose-500">{{ number_format($bom->total_cost, 2, ',', '.') }} Kz</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-semibold text-slate-400">Venda</span>
                    <span class="text-lg font-bold text-emerald-500">{{ number_format($bom->selling_price, 2, ',', '.') }} Kz</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-slate-50">
                    <span class="text-sm font-semibold text-slate-400">Margem Bruta</span>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-sm font-bold">{{ number_format($bom->profit_margin, 1) }}%</span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-sm font-semibold text-slate-400">Porção (Custo)</span>
                    <span class="text-sm font-bold text-slate-700">{{ number_format($bom->cost_per_portion, 2, ',', '.') }} Kz</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Informação de Produção</h3>
            <div class="space-y-4">
                <div>
                    <span class="text-[10px] font-black text-slate-300 uppercase block mb-1">Área Responsável</span>
                    <span class="text-sm font-bold text-slate-700">{{ $bom->area->name ?? 'Geral' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-black text-slate-300 uppercase block mb-1">Criado por</span>
                    <span class="text-sm font-bold text-slate-700">{{ $bom->creator->name ?? 'Sistema' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Coluna 2-4: Lista de Ingredientes --}}
    <div class="lg:col-span-3 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Lista de Ingredientes ({{ $bom->items->count() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Ingrediente</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Qtd. Líquida</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">F.C.</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Rendimento</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Preço Unit.</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($bom->items->sortBy('sort_order') as $item)
                        <tr class="hover:bg-slate-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-900">{{ $item->product_name }}</span>
                                    @if($item->product_id)
                                        <span class="text-[9px] font-black text-emerald-500 uppercase flex items-center gap-1">
                                            <i data-lucide="check-circle-2" class="w-2.5 h-2.5"></i> VINCULADO AO STOCK
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-700">{{ $item->quantity_used }} {{ $item->unit }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-black text-slate-400">{{ number_format($item->fc, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-0.5 bg-slate-100 rounded text-[10px] font-black text-slate-600">{{ number_format($item->yield_percentage, 1) }}%</span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-500">{{ number_format($item->unit_price, 2, ',', '.') }} Kz</td>
                            <td class="px-6 py-4 text-right font-black text-slate-900">{{ number_format($item->total_cost, 2, ',', '.') }} Kz</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-900 text-white">
                            <td colspan="5" class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-widest">Custo Total da Receita:</td>
                            <td class="px-6 py-4 text-right text-lg font-bold">{{ number_format($bom->total_cost, 2, ',', '.') }} Kz</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($bom->preparation_method)
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Modo de Preparo</h3>
                <div class="text-slate-600 font-medium whitespace-pre-line leading-relaxed">
                    {{ $bom->preparation_method }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
