{{-- Dashboard General Partial --}}
<div class="lg:col-span-12 space-y-8">

    <div class="nx-card p-8 bg-white dark:bg-slate-800">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div>
                <div class="nx-badge nx-badge-success mb-4 !py-1 !px-3 font-bold">
                    <span class="relative flex h-2 w-2 mr-1">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    SISTEMA ONLINE
                </div>
                <h1 class="nx-h1">
                    Bem-vindo, <span class="text-accent">{{ Auth::user()->name }}</span>
                </h1>
                <p class="nx-p-subtle mt-1.5 flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    {{ \Carbon\Carbon::now()->locale('pt_PT')->translatedFormat('d \\d\\e F \\d\\e Y') }} 
                    <span class="mx-2 opacity-30">|</span> 
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    {{ \Carbon\Carbon::now()->format('H:i') }}
                </p>
            </div>

            <div class="flex gap-4">
                <div class="bg-accent/5 px-6 py-4 rounded-3xl border border-accent/10">
                    <p class="nx-p-subtle font-bold uppercase tracking-widest mb-1">Movimentos Hoje</p>
                    <p class="text-3xl font-bold text-accent">{{ $movementsToday ?? 0 }}</p>
                </div>
                <div class="bg-rose-500/5 px-6 py-4 rounded-3xl border border-rose-500/10">
                    <p class="nx-p-subtle font-bold uppercase tracking-widest mb-1">Alertas Activos</p>
                    <p class="text-3xl font-bold text-rose-500">{{ (count($stockAlerts ?? []) + count($expiryAlerts ?? [])) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="nx-card p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 text-blue-500 rounded-2xl flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest text-[10px]">Total Produtos</p>
                    <p class="text-2xl font-bold tracking-tight">{{ number_format($totalProducts ?? 0, 0, ',', ' ') }}</p>
                </div>
            </div>
        </div>
        
        <div class="nx-card p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-500 rounded-2xl flex items-center justify-center">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest text-[10px]">Valor Stock</p>
                    <p class="text-2xl font-bold tracking-tight text-emerald-500">{{ number_format($stockValue ?? 0, 2, ',', ' ') }} KZ</p>
                </div>
            </div>
        </div>
        
        <div class="nx-card p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent/5 text-accent rounded-2xl flex items-center justify-center">
                    <i data-lucide="landmark" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest text-[10px]">Saldo Principal</p>
                    <p class="text-2xl font-bold tracking-tight">{{ number_format($currentBalance ?? 0, 0, ',', ' ') }} KZ</p>
                </div>
            </div>
        </div>
        
        <div class="nx-card p-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/20 text-amber-500 rounded-2xl flex items-center justify-center">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="nx-p-subtle font-bold uppercase tracking-widest text-[10px]">Saldo Caixa</p>
                    <p class="text-2xl font-bold tracking-tight text-amber-500">{{ number_format($cashBoxBalance ?? 0, 0, ',', ' ') }} KZ</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Activity & Alerts Grid --}}
    <div class="grid gap-8 lg:grid-cols-[2fr_1fr]">
        
        <div class="space-y-8">
            <div class="nx-card">
                <div class="nx-card-header flex items-center justify-between">
                    <h2 class="nx-h2 !text-base flex items-center gap-2">
                        <i data-lucide="history" class="w-5 h-5 text-slate-400"></i>
                        Movimentações Recentes
                    </h2>
                    <a href="{{ route('movements.index') }}" class="nx-btn nx-btn-secondary !py-1.5 !px-3 !text-xs">
                        Ver Tudo
                    </a>
                </div>
                <div class="p-6">
                    @if(empty($recentMovements))
                        <p class="nx-p text-center py-8">Nenhum registo de movimentação recente.</p>
                    @else
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach($recentMovements as $movement)
                            <div class="p-4 rounded-3xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center justify-between hover:border-accent/30 transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center {{ $movement['type'] === 'entrada' ? 'bg-emerald-50 text-emerald-500' : 'bg-rose-50 text-rose-500' }}">
                                        <i data-lucide="{{ $movement['type'] === 'entrada' ? 'arrow-up-right' : 'arrow-down-right' }}" class="w-5 h-5"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 dark:text-slate-100 truncate w-32">{{ $movement['product_name'] }}</p>
                                        <p class="nx-p-subtle !text-[10px] font-bold uppercase tracking-widest">{{ $movement['area'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold {{ $movement['type'] === 'entrada' ? 'text-emerald-500' : 'text-rose-500' }}">
                                        {{ $movement['type'] === 'entrada' ? '+' : '-' }}{{ number_format($movement['quantity'], 1, ',', '.') }}
                                    </p>
                                    <p class="nx-p-subtle !text-[10px]">{{ $movement['date'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="nx-card p-6">
                    <h3 class="nx-p-subtle font-bold uppercase tracking-widest mb-6">Stock por Categoria</h3>
                    @php $maxCategoryValue = collect($stockByCategory ?? [])->max('total_value') ?: 1; @endphp
                    <div class="space-y-5">
                        @foreach(($stockByCategory ?? []) as $item)
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                                <span class="text-slate-400">{{ $item['category'] }}</span>
                                <span class="text-slate-900 dark:text-slate-100">{{ number_format($item['total_value'], 0, ',', ' ') }} KZ</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-accent rounded-full" style="width: {{ round($item['total_value'] / $maxCategoryValue * 100, 1) . '%' }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="nx-card p-6">
                    <h3 class="nx-p-subtle font-bold uppercase tracking-widest mb-6">Saídas por Área</h3>
                    @php $maxExitValue = collect($exitByArea ?? [])->max('quantity') ?: 1; @endphp
                    <div class="space-y-5">
                        @foreach(($exitByArea ?? []) as $exit)
                        <div class="space-y-2">
                            <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                                <span class="text-slate-400">{{ $exit['area_name'] }}</span>
                                <span class="text-slate-900 dark:text-slate-100">{{ number_format($exit['quantity'], 0, ',', ' ') }} UN</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ round($exit['quantity'] / $maxExitValue * 100, 1) . '%' }}"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="nx-card">
                <div class="nx-card-header">
                    <h2 class="text-sm font-bold text-[var(--text-primary)] uppercase tracking-wider">Estado Crítico</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase mb-4 flex items-center gap-2">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i> Próximos ao Vencimento
                        </p>
                        @forelse(($expiryAlerts ?? []) as $alert)
                        <div class="flex items-center justify-between mb-3 last:mb-0">
                            <span class="text-xs font-semibold text-[var(--text-primary)] truncate w-32">{{ $alert['product_name'] }}</span>
                            <span class="nx-badge {{ $alert['days_difference'] < 0 ? 'nx-badge-danger' : 'nx-badge-warning' }}">
                                {{ $alert['expiration_date'] }}
                            </span>
                        </div>
                        @empty
                        <p class="text-xs text-[var(--text-muted)] italic">Nenhum alerta.</p>
                        @endforelse
                    </div>

                    <div class="pt-6 border-t border-[var(--border)]">
                        <p class="text-[10px] font-bold text-[var(--text-muted)] uppercase mb-4 flex items-center gap-2">
                            <i data-lucide="exclamation-circle" class="w-3.5 h-3.5"></i> Stock Baixo
                        </p>
                        @forelse(($stockAlerts ?? []) as $alert)
                        <div class="flex items-center justify-between mb-3 last:mb-0">
                            <span class="text-xs font-semibold text-[var(--text-primary)] truncate w-32">{{ $alert['product_name'] }}</span>
                            <span class="nx-badge nx-badge-info">
                                {{ number_format($alert['quantity'], 1) }} {{ $alert['unit'] }}
                            </span>
                        </div>
                        @empty
                        <p class="text-xs text-[var(--text-muted)] italic">Nenhum alerta.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="nx-card">
                <div class="nx-card-header">
                    <h2 class="text-sm font-bold text-[var(--text-primary)] uppercase tracking-wider">Requisições</h2>
                </div>
                <div class="p-6">
                    @forelse(($pendingPurchaseRequests ?? []) as $request)
                    <div class="flex items-center justify-between mb-3 last:mb-0">
                        <div>
                            <p class="text-xs font-bold text-[var(--text-primary)]">#{{ substr($request['id'], 0, 6) }}</p>
                            <p class="text-[10px] text-[var(--text-muted)] uppercase font-bold tracking-tight">{{ $request['area'] }}</p>
                        </div>
                        <span class="nx-badge nx-badge-warning">Pendente</span>
                    </div>
                    @empty
                    <p class="text-xs text-[var(--text-muted)] text-center italic">Sem requisições pendentes.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
