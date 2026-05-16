@extends('layouts.app')

@section('title', 'Movimentações de Stock')

@section('header', 'Histórico de Movimentações')

@section('content')
<div class="space-y-8">
    
    {{-- Top Bar: Estatísticas e Exportação --}}
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        {{-- Cards de Resumo --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 flex-1 w-full lg:max-w-4xl">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Total Entradas</p>
                    <h4 class="text-lg font-semibold text-slate-900">{{ number_format($stats['value_in'] ?? 0, 2, ',', '.') }} <span class="text-xs text-slate-400">Kz</span></h4>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Total Saídas</p>
                    <h4 class="text-lg font-semibold text-slate-900">{{ number_format($stats['value_out'] ?? 0, 2, ',', '.') }} <span class="text-xs text-slate-400">Kz</span></h4>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="activity" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Total Movimentações</p>
                    <h4 class="text-lg font-semibold text-slate-900">{{ $stats['total_count'] ?? 0 }}</h4>
                </div>
            </div>
        </div>

        {{-- Botões de Exportação --}}
        <div class="flex gap-3">
            <form action="{{ route('movements.export.pdf') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white border border-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm active:scale-95 text-xs uppercase tracking-widest">
                    <i data-lucide="file-text" class="w-4 h-4 text-rose-500"></i>
                    PDF
                </button>
            </form>
            <form action="{{ route('movements.export.excel') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white border border-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm active:scale-95 text-xs uppercase tracking-widest">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-500"></i>
                    Excel
                </button>
            </form>
        </div>
    </div>

    {{-- Filtros Rápidos e Botão de Filtro Avançado --}}
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex bg-slate-100 p-1 rounded-2xl self-start">
            <a href="{{ request()->fullUrlWithQuery(['type' => '']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ !request('type') ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-700' }}">
                Todos
            </a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'entrada']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ request('type') === 'entrada' ? 'bg-emerald-500 shadow-sm text-white' : 'text-slate-500 hover:text-slate-700' }}">
                Entradas
            </a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'saida']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ request('type') === 'saida' ? 'bg-rose-500 shadow-sm text-white' : 'text-slate-500 hover:text-slate-700' }}">
                Saídas
            </a>
        </div>

        <button type="button" onclick="document.getElementById('filterCollapse').classList.toggle('hidden')"
                class="bg-white border border-slate-200 text-slate-600 font-medium px-6 py-3 rounded-2xl hover:bg-slate-50 flex items-center gap-2 shadow-sm active:scale-95">
            <i data-lucide="filter" class="w-4 h-4"></i>
            Filtros Avançados
        </button>
    </div>

    {{-- Filtro Avançado (Collapse) --}}
    <div id="filterCollapse" class="hidden bg-white rounded-3xl border border-slate-200 p-8 shadow-sm transition-all">
        <form action="{{ route('movements.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <input type="hidden" name="type" value="{{ request('type') }}">
            
            <div class="space-y-2">
                <label class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Pesquisar</label>
                <input type="text" name="reference" value="{{ request('reference') }}" placeholder="Pesquisar..."
                       class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-accent font-medium text-sm">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Data Inicial</label>
                <input type="date" name="date_from" value="{{ request('date_from') ?? now()->subDays(7)->format('Y-m-d') }}" 
                       class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-accent font-medium text-sm">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Data Final</label>
                <input type="date" name="date_to" value="{{ request('date_to') ?? now()->format('Y-m-d') }}" 
                       class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-accent font-medium text-sm">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-semibold py-3 rounded-xl hover:bg-black transition-all text-xs uppercase tracking-widest">
                    Filtrar
                </button>
                <a href="{{ route('movements.index') }}" class="p-3 bg-slate-100 text-slate-400 rounded-xl hover:bg-slate-200 transition-all">
                    Limpar
                </a>
            </div>
        </form>
    </div>

    {{-- Tabela Principal --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-sm font-semibold text-slate-900 tracking-tight">Histórico de Movimentações ({{ $movements->total() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5">Data</th>
                        <th class="px-8 py-5">Produto</th>
                        <th class="px-4 py-5 text-center">Tipo</th>
                        <th class="px-4 py-5 text-right">Qtd</th>
                        <th class="px-4 py-5 text-right">Preço Unitário</th>
                        <th class="px-4 py-5 text-right">Preço Total</th>
                        <th class="px-4 py-5">Área/Fornecedor</th>
                        <th class="px-8 py-5">Referência</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($movements as $m)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-5 text-xs font-medium text-slate-600">
                            {{ $m->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-sm font-semibold text-slate-900">{{ $m->product->name }}</span>
                        </td>
                        <td class="px-4 py-5 text-center">
                            @if($m->type === 'entrada')
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-semibold rounded-full uppercase">Entrada</span>
                            @else
                                <span class="px-3 py-1 bg-rose-50 text-rose-700 text-[10px] font-semibold rounded-full uppercase">Saída</span>
                            @endif
                        </td>
                        <td class="px-4 py-5 text-right font-medium">
                            <span class="{{ $m->type === 'entrada' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $m->type === 'entrada' ? '+' : '-' }}{{ number_format($m->quantity, 0) }}
                            </span>
                        </td>
                        <td class="px-4 py-5 text-right text-xs font-medium text-slate-500">
                            {{ number_format($m->unit_price, 2, ',', '.') }} KZ
                        </td>
                        <td class="px-4 py-5 text-right text-sm font-semibold text-slate-900">
                            {{ number_format($m->total, 2, ',', '.') }} KZ
                        </td>
                        <td class="px-4 py-5 text-xs font-medium text-slate-500">
                            {{ $m->area ?? 'Inventário Geral' }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-1 rounded-md">{{ $m->reference }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-8 py-20 text-center text-slate-400 italic font-medium">
                            Nenhum movimento registado.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($movements->hasPages())
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/30">
            {{ $movements->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
