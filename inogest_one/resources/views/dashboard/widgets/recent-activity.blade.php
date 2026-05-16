<div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm flex flex-col h-full">
    <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Movimentações Recentes</h3>
        <i data-lucide="history" class="w-5 h-5 text-slate-400"></i>
    </div>
    
    <div class="p-6 flex-1 overflow-y-auto max-h-[400px]">
        @if(empty($dashboardData['activity']) || $dashboardData['activity']->isEmpty())
            <div class="py-10 text-center">
                <p class="text-slate-400 text-sm italic">Nenhuma actividade recente registada.</p>
            </div>
        @else
            <div class="relative space-y-6 before:absolute before:inset-0 before:ml-4 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-100 dark:before:via-slate-700 before:to-transparent">
                @foreach($dashboardData['activity'] as $movement)
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                        <div class="flex items-center justify-center w-8 h-8 rounded-full border border-white dark:border-slate-800 bg-white dark:bg-slate-700 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                            @if($movement->type === 'entry')
                                <i data-lucide="arrow-down-left" class="w-3.5 h-3.5 text-emerald-500"></i>
                            @else
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-rose-500"></i>
                            @endif
                        </div>
                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-2xl bg-slate-50/50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800 transition-all group-hover:bg-white dark:group-hover:bg-slate-800 group-hover:shadow-md">
                            <div class="flex items-center justify-between space-x-2 mb-1">
                                <div class="font-bold text-slate-900 dark:text-white text-sm">
                                    {{ $movement->product->name ?? 'Produto' }}
                                </div>
                                <time class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">
                                    {{ $movement->created_at->diffForHumans() }}
                                </time>
                            </div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                <span class="font-bold {{ $movement->type === 'entry' ? 'text-emerald-500' : 'text-rose-500' }}">
                                    {{ $movement->type === 'entry' ? '+' : '-' }}{{ number_format($movement->quantity, 0) }}
                                </span> 
                                em {{ $movement->area->name ?? 'Geral' }} 
                                <span class="mx-1">•</span> 
                                <span class="opacity-70">por {{ $movement->user->name }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
