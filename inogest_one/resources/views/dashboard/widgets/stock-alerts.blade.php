<div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Alertas de Stock Crítico</h3>
        </div>
        <a href="{{ route('stock.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 transition-colors uppercase tracking-widest">Ver Tudo</a>
    </div>
    
    <div class="p-0 flex-1">
        @php
            $alerts = \App\Models\Product::where('company_id', auth()->user()->company_id)
                        ->withSum('lots', 'current_quantity')
                        ->get()
                        ->filter(fn($p) => $p->lots_sum_current_quantity <= $p->min_stock)
                        ->sortBy('lots_sum_current_quantity')
                        ->take(5);
        @endphp

        @if($alerts->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-8 h-8 text-emerald-500"></i>
                </div>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Nenhum produto em stock crítico.</p>
            </div>
        @else
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/30 dark:bg-slate-800/30">
                    <tr>
                        <th class="px-6 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Produto</th>
                        <th class="px-6 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Qtd Atual</th>
                        <th class="px-6 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                    @foreach($alerts as $product)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $product->name }}</p>
                            <p class="text-[10px] text-slate-400 uppercase tracking-tight">{{ $product->category }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-black text-slate-900 dark:text-white">{{ number_format($product->lots_sum_current_quantity, 0) }}</span>
                            <span class="text-[10px] text-slate-400">{{ $product->unit }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($product->lots_sum_current_quantity <= 0)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 uppercase">Ruptura</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 uppercase">Crítico</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
