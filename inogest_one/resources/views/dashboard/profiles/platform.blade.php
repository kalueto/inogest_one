{{-- Dashboard Super Admin Plataforma --}}
<div class="lg:col-span-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
    
    {{-- Status da Plataforma --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm lg:col-span-2">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Estado da Plataforma SaaS</h3>
        <div class="grid grid-cols-2 gap-6">
            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                <p class="text-xs text-slate-500 uppercase font-bold mb-1">Tenants Activos</p>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $dashboardData['platform']['active_tenants'] ?? 0 }}</p>
            </div>
            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                <p class="text-xs text-slate-500 uppercase font-bold mb-1">Total Empresas</p>
                <p class="text-2xl font-black text-slate-900 dark:text-white">{{ $dashboardData['platform']['total_tenants'] ?? 0 }}</p>
            </div>
        </div>
        <div class="mt-8">
            <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-4">Saúde do Sistema</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Uptime (30 dias)</span>
                    <span class="text-emerald-500 font-bold">99.9%</span>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-full" style="width: 99.9%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Widgets de Atividade e Alertas --}}
    <div class="lg:col-span-2">
        @include('dashboard.widgets.recent-activity')
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm h-full">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Facturação & Planos</h3>
            <div class="h-48 flex items-center justify-center bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 text-center px-6">
                <p class="text-slate-400 text-sm italic">Módulo de Facturação SaaS (Insights Financeiros Global)</p>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        @include('dashboard.widgets.stock-alerts')
    </div>
</div>
