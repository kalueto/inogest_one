@extends('layouts.app')

@section('title', $report['title'])
@section('header', 'Relatório / Formal')

@section('content')
<div class="space-y-6 pb-20">
    <!-- Filtros e Ações -->
    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-sm border border-slate-100 dark:border-slate-800">
        <div class="flex flex-col lg:flex-row justify-between items-end gap-8">
            <form action="{{ route('advanced-reports.formal') }}" method="GET" class="flex flex-wrap items-end gap-6 w-full lg:w-auto">
                <div class="flex gap-2 p-1.5 bg-slate-100 dark:bg-slate-800 rounded-2xl w-full lg:w-auto">
                    <button type="button" onclick="setPeriod('today')" class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-white dark:hover:bg-slate-700 transition-all">Hoje</button>
                    <button type="button" onclick="setPeriod('week')" class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-white dark:hover:bg-slate-700 transition-all">Semana</button>
                    <button type="button" onclick="setPeriod('month')" class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-white dark:hover:bg-slate-700 transition-all">Mês</button>
                    <button type="button" onclick="setPeriod('year')" class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-white dark:hover:bg-slate-700 transition-all">Ano</button>
                </div>

                <div class="grid grid-cols-2 gap-4 flex-1 lg:flex-none lg:w-80">
                    <div>
                        <label class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 block ml-1">Início</label>
                        <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="block w-full rounded-2xl border-none bg-slate-100 dark:bg-slate-800 text-sm font-semibold focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <label class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-2 block ml-1">Fim</label>
                        <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="block w-full rounded-2xl border-none bg-slate-100 dark:bg-slate-800 text-sm font-semibold focus:ring-2 focus:ring-accent">
                    </div>
                </div>
                
                <button type="submit" class="bg-accent text-white px-8 py-4 rounded-2xl font-bold text-[10px] uppercase tracking-widest shadow-xl shadow-accent/20 hover:bg-accent/90 transition-all flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4"></i> Filtrar
                </button>
            </form>

            <button onclick="window.print()" class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-8 py-4 rounded-2xl font-bold text-[10px] uppercase tracking-widest hover:bg-slate-50 dark:hover:bg-slate-700 transition-all flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i> Imprimir
            </button>
            <a href="{{ route('advanced-reports.formal.pdf', request()->query()) }}" target="_blank" class="bg-red-600 text-white px-8 py-4 rounded-2xl font-bold text-[10px] uppercase tracking-widest hover:bg-red-700 transition-all flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4"></i> PDF
            </a>
        </div>
    </div>

    <!-- Área do Relatório -->
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden border border-slate-100 dark:border-slate-800 print:border-none print:rounded-none">
        <div class="p-12 md:p-16 print:p-0">
            <!-- Cabeçalho Visual -->
            <div class="flex flex-col items-center mb-16 text-center">
                <div class="w-20 h-20 bg-accent/10 rounded-[2rem] flex items-center justify-center text-accent mb-6">
                    <i data-lucide="shopping-cart" class="w-10 h-10"></i>
                </div>
                <h1 class="text-4xl font-bold text-slate-900 dark:text-white uppercase tracking-tight mb-2">{{ $report['title'] }}</h1>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-[10px] uppercase tracking-[0.3em]">Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
            </div>

            @forelse($report['categories'] as $category => $data)
                <div class="mb-16 last:mb-0">
                    <div class="flex items-center gap-4 mb-8">
                        <span class="px-5 py-2 bg-slate-900 dark:bg-slate-800 text-white text-[10px] font-bold rounded-xl uppercase tracking-[0.2em]">{{ $category }}</span>
                        <div class="h-px bg-slate-100 dark:bg-slate-800 flex-1"></div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                                    <th class="pb-4 px-6 w-1/3">Produtos / Materiais</th>
                                    <th class="pb-4 px-4 text-center">Peso/Un</th>
                                    <th class="pb-4 px-4 text-right">P. Unitário</th>
                                    <th class="pb-4 px-4 text-right">Total</th>
                                    <th class="pb-4 px-6 text-right">Fornecedor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['items'] as $item)
                                    <tr class="bg-slate-50/50 dark:bg-slate-800/30 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-all group">
                                        <td class="py-5 px-6 rounded-l-2xl border-l border-y border-slate-100 dark:border-slate-800 font-bold text-slate-900 dark:text-slate-200">
                                            {{ $item['designation'] }}
                                        </td>
                                        <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center text-slate-500 font-semibold text-xs">
                                            @if($item['quantity_weight'] > 0)
                                                {{ number_format($item['quantity_weight'], 3, ',', '.') }} KG
                                            @else
                                                {{ (float)$item['quantity_unit'] . ' ' . $item['unit'] }}
                                            @endif
                                        </td>
                                        <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-mono text-xs text-slate-600 dark:text-slate-400">
                                            {{ number_format($item['unit_price'], 2, ',', '.') }}
                                        </td>
                                        <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-bold text-slate-900 dark:text-white font-mono">
                                            {{ number_format($item['total_price'], 2, ',', '.') }}
                                        </td>
                                        <td class="py-5 px-6 rounded-r-2xl border-r border-y border-slate-100 dark:border-slate-800 text-right text-[9px] font-bold text-slate-400 uppercase tracking-wider group-hover:text-accent transition-colors">
                                            {{ $item['supplier'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="text-slate-400">
                                    <td colspan="4" class="py-8 text-right text-[10px] font-bold uppercase tracking-widest">Subtotal {{ $category }}</td>
                                    <td class="py-8 px-4 text-right font-bold text-2xl text-slate-900 dark:text-white font-mono">
                                        {{ number_format($data['subtotal'], 2, ',', '.') }} <span class="text-[10px] opacity-50 uppercase">Kz</span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @empty
                <div class="py-32 text-center">
                    <i data-lucide="search-x" class="w-16 h-16 text-slate-200 mx-auto mb-6"></i>
                    <p class="text-slate-500 dark:text-slate-400 font-bold uppercase text-[10px] tracking-widest">Nenhum registo encontrado</p>
                </div>
            @endforelse

            <!-- Resumo de Tesouraria -->
            <div class="mt-20 pt-16 border-t-2 border-slate-100 dark:border-slate-800">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                    
                    <div class="space-y-8">
                        <div class="p-10 bg-slate-900 dark:bg-slate-800 text-white rounded-[2.5rem] shadow-xl shadow-slate-200 dark:shadow-none">
                            <h4 class="text-[10px] font-bold uppercase tracking-[0.4em] text-slate-400 mb-4">Investimento Total Formal</h4>
                            <div class="flex items-baseline gap-4">
                                <span class="text-5xl font-bold tracking-tighter">{{ number_format($report['total_value'], 2, ',', '.') }}</span>
                                <span class="text-xl font-medium text-slate-400 uppercase">AKZ</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/30 p-10 rounded-[2.5rem] border border-slate-100 dark:border-slate-800">
                        <h4 class="text-[10px] font-bold text-slate-900 dark:text-white mb-8 uppercase tracking-[0.3em] border-b border-slate-200 dark:border-slate-700 pb-5">Conciliação de Tesouraria</h4>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Saldo Inicial</span>
                                <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ number_format($report['financials']['initial_balance'], 2, ',', '.') }} Kz</span>
                            </div>
                            @foreach($report['financials']['transfers'] as $transfer)
                                <div class="flex justify-between items-center text-emerald-600 dark:text-emerald-400">
                                    <span class="text-[10px] font-bold uppercase tracking-widest">{{ $transfer['label'] }}</span>
                                    <span class="font-mono font-bold">+ {{ number_format($transfer['amount'], 2, ',', '.') }} Kz</span>
                                </div>
                            @endforeach
                            <div class="flex justify-between items-center text-rose-500 pt-3 border-t border-slate-200 dark:border-slate-700">
                                <span class="text-[10px] font-bold uppercase tracking-widest">Compras</span>
                                <span class="font-mono font-bold">- {{ number_format($report['total_value'], 2, ',', '.') }} Kz</span>
                            </div>
                            <div class="flex justify-between items-center pt-6 border-t-2 border-slate-900 dark:border-slate-100">
                                <span class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest">Saldo Final</span>
                                <span class="text-2xl font-bold font-mono text-slate-900 dark:text-white">{{ number_format($report['financials']['final_balance'], 2, ',', '.') }} Kz</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rodapé de Auditoria -->
            <div class="mt-24 pt-10 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-10">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                    Relatório gerado em: {{ now()->format('d/m/Y H:i:s') }}
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-48 h-px bg-slate-200 dark:bg-slate-700 mb-4"></div>
                    <p class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest">{{ auth()->user()->name }}</p>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest opacity-60">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function setPeriod(period) {
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const today = new Date();
        const start = new Date();

        switch(period) {
            case 'today':
                break;
            case 'week':
                start.setDate(today.getDate() - 7);
                break;
            case 'month':
                start.setMonth(today.getMonth() - 1);
                break;
            case 'year':
                start.setFullYear(today.getFullYear() - 1);
                break;
        }

        startInput.value = start.toISOString().split('T')[0];
        endInput.value = today.toISOString().split('T')[0];
        startInput.closest('form').submit();
    }
</script>

<style>
    @media print {
        nav, aside, form, .bg-accent, button, .pb-20 { display: none !important; }
        body, main { background: white !important; padding: 0 !important; margin: 0 !important; overflow: visible !important; }
        .max-w-4xl, .max-w-6xl, .max-w-7xl { max-width: 100% !important; width: 100% !important; }
        .p-12, .p-16 { padding: 0 !important; }
        .bg-slate-900, .bg-slate-800 { background: #f8fafc !important; color: black !important; border: 1px solid #e2e8f0 !important; }
        .text-white, .text-slate-400, .text-slate-500 { color: black !important; }
        .rounded-[2rem], .rounded-[2.5rem] { border-radius: 0 !important; border: none !important; }
        .border-slate-100, .border-slate-800 { border-color: #eee !important; }
        .shadow-xl, .shadow-2xl { shadow: none !important; box-shadow: none !important; }
    }
</style>
@endsection
