{{-- Dashboard Executivo / Gestor Máximo --}}
<div class="lg:col-span-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    
    {{-- Bloco 1: Performance Financeira --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm lg:col-span-2">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white">Performance Financeira Global</h3>
                <p class="text-sm text-slate-500">Receitas vs Despesas (Últimos 6 meses)</p>
            </div>
            <div class="flex gap-2">
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
            </div>
        </div>
        <div class="h-64 flex items-center justify-center bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700">
            <p class="text-slate-400 text-sm italic">Gráfico Consolidado de Gestão</p>
        </div>
    </div>

    {{-- Bloco 2: Saúde do Stock --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-6">Saúde do Stock</h3>
        <div class="space-y-6">
            <div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-500">Produtos em Stock</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ $dashboardData['inventory']['total_products'] ?? 0 }}</span>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-700 h-2 rounded-full overflow-hidden">
                    <div class="bg-indigo-500 h-full" style="width: 75%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-500">Abaixo do Mínimo</span>
                    <span class="font-bold text-rose-500">{{ $dashboardData['inventory']['stock_alerts'] ?? 0 }}</span>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-700 h-2 rounded-full overflow-hidden">
                    <div class="bg-rose-500 h-full" style="width: 15%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-500">Valor Imobilizado</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ number_format($dashboardData['inventory']['total_value'] ?? 0, 2) }} Kz</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bloco 3: Actividade --}}
    <div class="lg:col-span-8">
        @include('dashboard.widgets.recent-activity')
    </div>

    {{-- Bloco 4: Alertas Rápidos --}}
    <div class="lg:col-span-4">
        @include('dashboard.widgets.stock-alerts')
    </div>
</div>
