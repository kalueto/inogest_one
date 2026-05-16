{{-- Dashboard Financeiro / Contabilista --}}
<div class="lg:col-span-8 space-y-8">
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Fluxo de Caixa & Lançamentos</h3>
        <div class="h-64 flex items-center justify-center bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700">
            <p class="text-slate-400 text-sm italic">Gráfico de Receitas vs Despesas (Módulo Financeiro)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Reconciliação de Caixas</h3>
            <div class="flex items-center justify-center h-32 text-slate-400 italic text-sm border border-dashed border-slate-100 dark:border-slate-700 rounded-2xl">
                Nenhuma divergência detectada
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Despesas Pendentes</h3>
            <div class="flex items-center justify-center h-32 text-slate-400 italic text-sm border border-dashed border-slate-100 dark:border-slate-700 rounded-2xl">
                Tudo em dia
            </div>
        </div>
    </div>
</div>

<div class="lg:col-span-4">
    @include('dashboard.widgets.recent-activity')
</div>
