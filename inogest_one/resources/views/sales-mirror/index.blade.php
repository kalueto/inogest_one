@extends('layouts.app')

@section('title', 'Espelhamento de Vendas')
@section('header', 'Produção & Vendas')

@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Espelhamento de Vendas</h1>
        <p class="text-slate-500 font-medium">Relatórios de vendas importados do software de faturação → Débito automático do stock de produção.</p>
    </div>
    <a href="{{ route('sales-mirror.create') }}"
       class="flex items-center gap-2 bg-accent text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-accent/20 hover:scale-105 transition-all">
        <i data-lucide="upload-cloud" class="w-5 h-5"></i>
        Importar Relatório
    </a>
</div>

{{-- Alertas / Avisos de importação --}}
@if(session('warnings'))
    <div class="mb-6 bg-amber-50 border border-amber-100 rounded-3xl p-6">
        <div class="flex items-start gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5"></i>
            <div>
                <p class="font-black text-amber-700 text-sm mb-2">Avisos da importação:</p>
                <ul class="space-y-1">
                    @foreach(session('warnings') as $w)
                        <li class="text-amber-600 text-sm font-medium">— {{ $w }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-100 rounded-3xl p-6 flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i>
        <p class="font-bold text-emerald-700 text-sm">{{ session('success') }}</p>
    </div>
@endif

{{-- KPI Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-2">Vendas de Hoje</span>
        <div class="text-3xl font-black text-slate-900">
            {{ number_format($todayTotal, 2, ',', '.') }} AKZ
        </div>
    </div>
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-2">Linhas Importadas Hoje</span>
        <div class="text-3xl font-black text-slate-900">{{ $todayCount }}</div>
    </div>
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <div class="flex items-start justify-between">
            <div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-2">Sem Ficha Técnica</span>
                <div class="text-3xl font-black {{ $noBoMCount > 0 ? 'text-amber-500' : 'text-slate-900' }}">
                    {{ $noBoMCount }}
                </div>
                <p class="text-xs text-slate-400 mt-1 font-medium">Itens que não irão debitar stock</p>
            </div>
            @if($noBoMCount > 0)
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-500"></i>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Tabela --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Registos Importados</h3>
        <span class="text-xs font-bold text-slate-400">{{ $mirrors->total() }} total</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Data Venda</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Produto (conforme fatura)</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Área</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Qtd.</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Valor</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Ficha Técnica</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Fonte</th>
                    <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($mirrors as $mirror)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-6 py-4 font-bold text-slate-700 whitespace-nowrap">
                        {{ $mirror->sale_date->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="font-black text-slate-900">{{ $mirror->display_name }}</span>
                            @if($mirror->product_name_raw && $mirror->product)
                                <span class="text-xs text-slate-400 font-medium">bruto: {{ $mirror->product_name_raw }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-200">
                            {{ $mirror->area->name ?? 'Geral' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-bold text-slate-700">
                        {{ number_format($mirror->quantity_sold, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 font-black text-slate-900 whitespace-nowrap">
                        {{ number_format($mirror->amount, 2, ',', '.') }} AKZ
                    </td>
                    <td class="px-6 py-4">
                        @if($mirror->bom_matched)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                <i data-lucide="check" class="w-3 h-3"></i>
                                Vinculada
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100">
                                <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                                Sem Ficha
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono text-slate-400 truncate max-w-[150px] block" title="{{ $mirror->import_source }}">
                            {{ $mirror->import_source ?? '—' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('sales-mirror.destroy', $mirror) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Remover este registo de venda?')"
                                class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-rose-50 hover:text-rose-500 transition-all opacity-0 group-hover:opacity-100">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-200"></i>
                            </div>
                            <p class="text-slate-500 font-bold text-lg mb-1">Nenhum relatório importado</p>
                            <p class="text-slate-400 text-sm mb-6 max-w-sm">Exporte o relatório de vendas do seu software de faturação e importe aqui para debitar o stock automaticamente.</p>
                            <a href="{{ route('sales-mirror.create') }}"
                               class="flex items-center gap-2 bg-accent text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-accent/20 hover:scale-105 transition-all">
                                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                Importar Agora
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($mirrors->hasPages())
    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $mirrors->links() }}
    </div>
    @endif
</div>

@endsection
