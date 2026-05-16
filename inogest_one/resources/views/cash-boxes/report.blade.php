@extends('layouts.app')
@section('title', 'Relatório de Fechamento de Caixa')

@section('content')
@section('content')
<div class="space-y-10 animate-in fade-in duration-500">
    {{-- Cabeçalho --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Relatório de Fechamento</h1>
            <p class="text-slate-500 font-medium mt-1">Resumo financeiro consolidado do Caixa Informal</p>
        </div>
        <div class="flex items-center gap-3 no-print">
            <x-button variant="outline" size="md" rounded="xl" onclick="window.print()">
                <x-slot:icon><i data-lucide="printer" class="w-4 h-4"></i></x-slot:icon>
                Imprimir
            </x-button>
            <x-button variant="secondary" size="md" rounded="xl" href="{{ route('cash-boxes.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white border-none">
                <x-slot:icon><i data-lucide="arrow-left" class="w-4 h-4"></i></x-slot:icon>
                Voltar ao Caixa
            </x-button>
        </div>
    </div>

    {{-- Filtro de Período --}}
    <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm no-print">
        <form method="GET" action="{{ route('cash-boxes.report') }}" class="flex flex-wrap items-end gap-6">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Data Inicial</label>
                <input type="date" name="from" value="{{ $from }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm font-medium focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all">
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Data Final</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm font-medium focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none transition-all">
            </div>
            <x-button type="submit" variant="primary" size="md" rounded="xl" class="min-w-[180px]">
                <x-slot:icon><i data-lucide="filter" class="w-4 h-4"></i></x-slot:icon>
                Filtrar Período
            </x-button>
        </form>
    </div>

    {{-- Resumo Financeiro --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm space-y-8 flex flex-col">
            <h3 class="text-xl font-medium text-slate-900 tracking-tight">Detalhamento de Fluxo</h3>
            
            <div class="space-y-6 flex-1">
                <div class="flex justify-between items-center py-4 border-b border-slate-50">
                    <span class="text-sm font-medium text-slate-500">Total de Entradas (Finanças)</span>
                    <span class="text-lg font-bold text-blue-600">{{ number_format($totalEntradas, 2, ',', '.') }} <span class="text-xs font-medium text-slate-400">KZ</span></span>
                </div>
                
                <div class="flex justify-between items-center py-4 border-b border-slate-50">
                    <span class="text-sm font-medium text-slate-500">Total de Saídas (Compras/Despesas)</span>
                    <span class="text-lg font-bold text-rose-600">-{{ number_format($totalSaidas, 2, ',', '.') }} <span class="text-xs font-medium text-slate-400">KZ</span></span>
                </div>
            </div>
            
            <div class="pt-8 border-t border-slate-100 flex justify-between items-center bg-slate-50 -mx-8 -mb-8 p-8 rounded-b-3xl">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Saldo Líquido Actual</span>
                <div class="text-right">
                    <span class="text-4xl font-medium tracking-tight {{ $currentBalance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ number_format($currentBalance, 2, ',', '.') }}
                    </span>
                    <span class="text-xs font-bold text-slate-400 ml-1 uppercase">KZ</span>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 rounded-3xl p-10 flex flex-col justify-center items-center text-center space-y-8 relative overflow-hidden group shadow-2xl shadow-slate-200">
            {{-- Efeito visual de fundo --}}
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl group-hover:bg-amber-500/10 transition-all duration-700"></div>
            
            <div class="w-20 h-20 rounded-3xl bg-amber-500 flex items-center justify-center shadow-2xl shadow-amber-500/40 relative z-10 animate-bounce-subtle">
                <i data-lucide="banknote" class="w-10 h-10 text-white"></i>
            </div>
            
            <div class="relative z-10 space-y-2">
                <h3 class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.25em]">Valor a Devolver às Finanças</h3>
                <div class="flex items-baseline justify-center gap-2">
                    <p class="text-white text-5xl font-medium tracking-tighter">
                        {{ number_format($valorADevolver, 2, ',', '.') }}
                    </p>
                    <span class="text-amber-500 text-sm font-bold uppercase tracking-widest">KZ</span>
                </div>
            </div>
            
            <p class="text-slate-500 text-sm max-w-[280px] relative z-10 font-medium leading-relaxed">
                Este montante representa o saldo remanescente que deve ser conciliado no encerramento do período.
            </p>
        </div>
    </div>

    {{-- Nota Informativa --}}
    <div class="bg-blue-50/50 border border-blue-100 p-8 rounded-3xl flex items-start gap-6 no-print">
        <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center shrink-0">
            <i data-lucide="info" class="w-6 h-6 text-blue-600"></i>
        </div>
        <div>
            <h4 class="text-lg font-medium text-blue-900 mb-2 tracking-tight">Nota de Integridade Financeira</h4>
            <p class="text-sm text-blue-700 leading-relaxed font-medium opacity-80">
                As compras informais registadas actualizam automaticamente o estoque global do sistema, garantindo a integridade dos níveis de produto sem necessidade de facturação formal. Este fluxo garante que a contabilidade física e lógica permaneça sincronizada em tempo real.
            </p>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .bg-slate-900 { background: #0f172a !important; -webkit-print-color-adjust: exact; color-adjust: exact; }
        .shadow-2xl, .shadow-sm { shadow: none !important; }
        .rounded-3xl { border-radius: 1rem !important; }
    }
    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    .animate-bounce-subtle {
        animation: bounce-subtle 3s ease-in-out infinite;
    }
</style>
@endsection

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .bg-slate-900 { background: #0f172a !important; -webkit-print-color-adjust: exact; }
    }
</style>
@endsection
