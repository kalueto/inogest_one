{{-- Dashboard de Cozinha --}}
<div class="lg:col-span-8 space-y-8">
    {{-- Widget de Stock Crítico (Prioridade Cozinha) --}}
    @include('dashboard.widgets.stock-alerts')

    {{-- Grid Interno para Widgets Médios --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Produção Diária</h3>
            <div class="h-48 flex items-center justify-center border-2 border-dashed border-slate-100 dark:border-slate-700 rounded-2xl">
                <p class="text-slate-400 text-sm italic">Gráfico de produção em tempo real (AI Insights)</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Consumo de Ingredientes</h3>
            <div class="h-48 flex items-center justify-center border-2 border-dashed border-slate-100 dark:border-slate-700 rounded-2xl">
                <p class="text-slate-400 text-sm italic">Top 5 ingredientes mais utilizados</p>
            </div>
        </div>
    </div>
</div>

<div class="lg:col-span-4">
    {{-- Sidebar do Dashboard — Actividade Recente --}}
    @include('dashboard.widgets.recent-activity')
</div>
