{{-- Dashboard Técnico de Compras --}}
<div class="lg:col-span-8 space-y-8">
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Pedidos de Compra Pendentes</h3>
        <div class="h-64 flex items-center justify-center bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700">
            <p class="text-slate-400 text-sm italic">Lista de pedidos para consolidação</p>
        </div>
    </div>

    @include('dashboard.widgets.stock-alerts')
</div>

<div class="lg:col-span-4 space-y-8">
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Top Fornecedores</h3>
        <div class="space-y-4">
            <p class="text-xs text-slate-400 italic">Análise de performance por prazo e preço</p>
        </div>
    </div>
    @include('dashboard.widgets.recent-activity')
</div>
