@extends('layouts.app')

@section('title', $report['title'])
@section('header', 'Relatório / Variação de Preços')

@section('content')
<div class="space-y-8 pb-20">
    <!-- Header Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-slate-900 p-10 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800">
            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em] mb-8">Maiores Altas de Preços (%)</h3>
            <div class="h-[250px]">
                <canvas id="topPriceIncreases"></canvas>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-900 p-10 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800">
            <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em] mb-8">Variação por Categoria (%)</h3>
            <div class="h-[250px]">
                <canvas id="categoryVariations"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabela de Atualizações -->
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm">
        <div class="px-10 py-8 border-b border-slate-50 dark:border-slate-800 flex justify-between items-center">
            <h2 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-[0.2em] flex items-center gap-3">
                <i data-lucide="history" class="w-4 h-4 text-slate-400"></i>
                Histórico de Variações
            </h2>
            <button onclick="window.print()" class="p-3 bg-slate-50 dark:bg-slate-800 rounded-2xl text-slate-400 hover:text-accent transition-all">
                <i data-lucide="printer" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-10 overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                        <th class="pb-4 px-6">Produto</th>
                        <th class="pb-4 px-4 text-center">Categoria</th>
                        <th class="pb-4 px-4 text-center">Origem</th>
                        <th class="pb-4 px-4 text-right">Anterior</th>
                        <th class="pb-4 px-4 text-right">Atual</th>
                        <th class="pb-4 px-4 text-right">Diferença</th>
                        <th class="pb-4 px-4 text-center">Variação</th>
                        <th class="pb-4 px-6 text-right">Última Ref.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['updates'] as $update)
                        <tr class="bg-slate-50/50 dark:bg-slate-800/30 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-all group">
                            <td class="py-5 px-6 rounded-l-2xl border-l border-y border-slate-100 dark:border-slate-800 font-bold text-slate-900 dark:text-slate-200">
                                {{ $update['product_name'] }}
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
                                <span class="px-2 py-0.5 bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400 text-[9px] font-bold rounded-md uppercase tracking-wider">
                                    {{ $update['category'] }}
                                </span>
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
                                @if($update['is_informal'])
                                    <span class="text-[10px] font-bold text-amber-600 dark:text-amber-500 uppercase tracking-widest flex items-center justify-center gap-1">
                                        <i data-lucide="map-pin" class="w-3 h-3"></i>
                                        Local
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold text-blue-600 dark:text-blue-500 uppercase tracking-widest flex items-center justify-center gap-1">
                                        <i data-lucide="building" class="w-3 h-3"></i>
                                        Formal
                                    </span>
                                @endif
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-mono text-xs text-slate-400">
                                {{ number_format($update['previous_price'], 2, ',', '.') }}
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-bold text-slate-900 dark:text-white font-mono">
                                {{ number_format($update['latest_price'], 2, ',', '.') }}
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-mono text-xs font-semibold {{ $update['difference'] > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                {{ $update['difference'] > 0 ? '+' : '' }}{{ number_format($update['difference'], 2, ',', '.') }}
                            </td>
                            <td class="py-5 px-4 border-y border-slate-100 dark:border-slate-800 text-center">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $update['percent'] > 0 ? 'bg-rose-50 dark:bg-rose-900/20 text-rose-600' : 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600' }}">
                                    @if($update['percent'] > 0)
                                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                                    @else
                                        <i data-lucide="trending-down" class="w-3 h-3"></i>
                                    @endif
                                    <span class="font-bold font-mono text-[10px]">{{ number_format($update['percent'], 1, ',', '.') }}%</span>
                                </div>
                            </td>
                            <td class="py-5 px-6 rounded-r-2xl border-r border-y border-slate-100 dark:border-slate-800 text-right text-[9px] font-bold text-slate-400 uppercase tracking-wider">
                                {{ $update['last_updated'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-32 text-center">
                                <i data-lucide="database" class="w-12 h-12 text-slate-200 mx-auto mb-4"></i>
                                <p class="text-slate-500 dark:text-slate-400 font-bold uppercase text-[10px] tracking-widest">Insuficiente histórico para comparação</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const updates = @json($report['updates']);
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#94a3b8' : '#64748b';
        
        // Gráfico 1: Altas
        const topIncreases = updates
            .filter(u => u.percent > 0)
            .sort((a, b) => b.percent - a.percent)
            .slice(0, 5);

        new Chart(document.getElementById('topPriceIncreases'), {
            type: 'bar',
            data: {
                labels: topIncreases.map(u => u.product_name),
                datasets: [{
                    data: topIncreases.map(u => u.percent),
                    backgroundColor: '#f43f5e',
                    borderRadius: 12,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: textColor, font: { size: 10, weight: 'bold' }, callback: v => v + '%' } 
                    },
                    y: { 
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 10, weight: 'bold' } }
                    }
                }
            }
        });

        // Gráfico 2: Categorias
        const categories = {};
        updates.forEach(u => {
            if(!categories[u.category]) categories[u.category] = [];
            categories[u.category].push(u.percent);
        });

        const categoryLabels = Object.keys(categories);
        const categoryAverages = categoryLabels.map(cat => {
            const sum = categories[cat].reduce((a, b) => a + b, 0);
            return (sum / categories[cat].length).toFixed(1);
        });

        new Chart(document.getElementById('categoryVariations'), {
            type: 'polarArea',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryAverages,
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.6)', 
                        'rgba(245, 158, 11, 0.6)', 
                        'rgba(16, 185, 129, 0.6)', 
                        'rgba(239, 68, 68, 0.6)'
                    ],
                    borderColor: isDark ? '#0f172a' : '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        grid: { color: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)' },
                        ticks: { display: false }
                    }
                },
                plugins: { 
                    legend: { 
                        position: 'right', 
                        labels: { 
                            color: textColor,
                            boxWidth: 8, 
                            padding: 15,
                            font: { size: 9, weight: 'bold' } 
                        } 
                    } 
                }
            }
        });
    });
</script>

<style>
    @media print {
        nav, aside, button, .shadow-sm { display: none !important; }
        body, main { background: white !important; padding: 0 !important; margin: 0 !important; }
        .rounded-[2.5rem] { border-radius: 0 !important; border: 1px solid #eee !important; }
    }
</style>
@endpush
@endsection
