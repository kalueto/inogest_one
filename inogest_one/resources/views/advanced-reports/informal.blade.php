@extends('layouts.app')

@section('title', $report['title'])
@section('header', 'Relatório / Informal')

@section('content')
<div class="space-y-6 pb-20">
    <x-card padding="p-8">
        <div class="flex flex-col lg:flex-row justify-between items-end gap-8">
            <form action="{{ route('advanced-reports.informal') }}" method="GET" class="flex flex-wrap items-end gap-6 w-full lg:w-auto">
                <div class="flex gap-2 p-1.5 bg-[var(--bg-input)] w-full lg:w-auto" style="border-radius: var(--radius-card);">
                    <button type="button" onclick="setPeriod('today')" class="px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-[var(--bg-card)] transition-all" style="border-radius: var(--radius-input);">Hoje</button>
                    <button type="button" onclick="setPeriod('week')" class="px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-[var(--bg-card)] transition-all" style="border-radius: var(--radius-input);">Semana</button>
                    <button type="button" onclick="setPeriod('month')" class="px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-[var(--bg-card)] transition-all" style="border-radius: var(--radius-input);">Mês</button>
                    <button type="button" onclick="setPeriod('year')" class="px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-[var(--bg-card)] transition-all" style="border-radius: var(--radius-input);">Ano</button>
                </div>

                <div class="grid grid-cols-2 gap-4 flex-1 lg:flex-none lg:w-80">
                    <x-input label="Início" name="start_date" id="start_date" type="date" value="{{ $startDate }}" />
                    <x-input label="Fim" name="end_date" id="end_date" type="date" value="{{ $endDate }}" />
                </div>
                
                <x-button type="submit" variant="primary" icon="fas fa-filter">
                    Filtrar
                </x-button>
            </form>

            <div class="flex gap-3">
                <x-button variant="secondary" icon="fas fa-print" onclick="window.print()">
                    Imprimir
                </x-button>
                <x-button variant="danger" icon="fas fa-file-pdf" onclick="window.open('{{ route('advanced-reports.informal.pdf', request()->query()) }}', '_blank')">
                    PDF
                </x-button>
            </div>
        </div>
    </x-card>

    <x-card>
        <div class="p-12 md:p-16 print:p-0">
            <div class="flex flex-col items-center mb-16 text-center">
                <div class="w-20 h-20 bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)] flex items-center justify-center mb-6" style="border-radius: var(--radius-card);">
                    <i class="fas fa-map-marker-alt text-4xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-[var(--text-primary)] uppercase tracking-tight mb-2">{{ $report['title'] }}</h1>
                <p class="text-[var(--text-muted)] font-bold text-xs uppercase tracking-wider">Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
            </div>

            @forelse($report['categories'] as $category => $data)
                <div class="mb-20 last:mb-0 relative">
                    <div class="sticky top-0 z-10 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md py-6 mb-10 border-b border-amber-500/30">
                        <h2 class="text-2xl font-bold text-amber-600 dark:text-amber-500 uppercase tracking-tight">{{ $category }}</h2>
                    </div>

                    <div class="mb-12 last:mb-0">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-separate border-spacing-y-2">
                                <thead>
                                    <tr class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                                        <th class="pb-4 px-6">Data</th>
                                        <th class="pb-4 px-6 w-1/3">Designação</th>
                                        <th class="pb-4 px-4 text-center">Unidade</th>
                                        <th class="pb-4 px-4 text-center">Peso (KG)</th>
                                        <th class="pb-4 px-4 text-center">Quant.</th>
                                        <th class="pb-4 px-4 text-right">Preço Unit.</th>
                                        <th class="pb-4 px-6 text-right">Total</th>
                                        <th class="pb-4 px-6">Fornecedor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['items'] as $item)
                                        <tr class="bg-slate-50/50 dark:bg-slate-800/30 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-all group">
                                            <td class="py-5 px-6 rounded-l-2xl border-l border-y border-slate-100 dark:border-slate-800 text-slate-500 font-semibold text-xs">
                                                {{ $item['date'] }}
                                            </td>
                                            <td class="py-5 px-6 border-y border-slate-100 dark:border-slate-800 font-bold text-slate-900 dark:text-slate-200">
                                                {{ $item['designation'] }}
                                            </td>
                                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center text-slate-400 font-semibold text-[10px] uppercase">
                                                {{ $item['unit'] }}
                                            </td>
                                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center text-slate-500 font-semibold text-xs">
                                                {{ $item['quantity_weight'] ? number_format($item['quantity_weight'], 3, ',', '.') : '—' }}
                                            </td>
                                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center text-slate-500 font-semibold text-xs">
                                                {{ $item['quantity_unit'] ? (float)$item['quantity_unit'] : '—' }}
                                            </td>
                                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-mono text-xs text-slate-600 dark:text-slate-400">
                                                {{ number_format($item['unit_price'], 2, ',', '.') }}
                                            </td>
                                            <td class="py-5 px-6 border-y border-slate-100 dark:border-slate-800 text-right font-bold text-slate-900 dark:text-white font-mono">
                                                {{ number_format($item['total_price'], 2, ',', '.') }}
                                            </td>
                                            <td class="py-5 px-6 rounded-r-2xl border-r border-y border-slate-100 dark:border-slate-800 text-slate-500 text-xs">
                                                {{ $item['supplier'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="text-slate-400">
                                        <td colspan="6" class="py-6 text-right text-[10px] font-bold uppercase tracking-widest">Subtotal {{ $category }}</td>
                                        <td class="py-6 px-6 text-right font-bold text-xl text-slate-900 dark:text-white font-mono">
                                            {{ number_format($data['subtotal'], 2, ',', '.') }} <span class="text-[10px] opacity-50 uppercase">Kz</span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-32 text-center">
                    <i data-lucide="search-x" class="w-16 h-16 text-slate-200 mx-auto mb-6"></i>
                    <p class="text-slate-500 dark:text-slate-400 font-bold uppercase text-[10px] tracking-widest">Nenhum registo encontrado</p>
                </div>
            @endforelse

            <!-- Logística -->


            <!-- Resumo Financeiro -->
            <div class="mt-20 pt-16 border-t-2 border-slate-100 dark:border-slate-800">
                <div class="flex flex-col lg:flex-row justify-between items-start gap-16">
                    <div class="flex-1 space-y-10">
                        <div class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] leading-relaxed">
                            Relatório de aquisições via caixa informal (mercado local).<br>
                            Processado em: {{ now()->format('d/m/Y H:i:s') }}
                        </div>
                        <div class="flex flex-col items-start">
                            <div class="w-48 h-px bg-slate-200 dark:bg-slate-700 mb-4"></div>
                            <p class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest opacity-60">Responsável Logística</p>
                        </div>
                    </div>

                    <div class="w-full lg:w-96 p-10 bg-amber-600 text-white rounded-[2.5rem] shadow-xl shadow-amber-600/20">
                        <div class="space-y-6">
                            <div class="flex justify-between items-center border-b border-white/20 pb-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-100">Fundo Recebido</span>
                                <span class="font-mono font-bold">{{ number_format($report['cash_box']['total_received'] ?? 0, 2, ',', '.') }} Kz</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-white/20 pb-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-100">Total Gasto</span>
                                <span class="font-mono font-bold">{{ number_format($report['cash_box']['total_spent'] ?? 0, 2, ',', '.') }} Kz</span>
                            </div>
                            <div class="pt-4">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-amber-200 mb-2">Saldo em Caixa</p>
                                <p class="text-4xl font-bold font-mono tracking-tighter">
                                    {{ number_format($report['cash_box']['current_balance'] ?? 0, 2, ',', '.') }} <span class="text-xl">AKZ</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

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
    @@media print {
        nav, aside, form, button, .pb-20 { display: none !important; }
        body, main { background: white !important; padding: 0 !important; margin: 0 !important; }
        .p-12, .p-16 { padding: 0 !important; }
        .rounded-[2rem], .rounded-[2.5rem] { border-radius: 0 !important; border: none !important; }
        .bg-amber-600 { background: white !important; color: black !important; border: 2px solid black !important; }
        .bg-amber-600 span, .bg-amber-600 p { color: black !important; }
        .shadow-xl { shadow: none !important; box-shadow: none !important; }
        .sticky { position: static !important; }
    }
</style>
