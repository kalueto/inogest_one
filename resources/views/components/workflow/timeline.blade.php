@props(['run', 'steps' => []])

<div {{ $attributes->merge(['class' => 'workflow-timeline space-y-4']) }}>
    @foreach($steps as $step)
        <div class="flex items-start gap-4 relative">
            @if(!$loop->last)
                <div class="absolute left-[15px] top-[30px] bottom-[-20px] w-0.5 bg-slate-200 dark:bg-slate-700"></div>
            @endif
            
            <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center border-2 z-10 
                {{ $step->status === 'completed' ? 'bg-emerald-500 border-emerald-500 text-white' : '' }}
                {{ $step->status === 'running' ? 'bg-blue-500 border-blue-500 text-white animate-pulse' : '' }}
                {{ $step->status === 'failed' ? 'bg-rose-500 border-rose-500 text-white' : '' }}
                {{ $step->status === 'pending' || $step->status === 'waiting' ? 'bg-slate-100 dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-400' : '' }}">
                
                @if($step->status === 'completed')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                @elseif($step->status === 'running')
                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                @elseif($step->status === 'failed')
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                @else
                    <span class="text-xs font-bold">{{ $loop->iteration }}</span>
                @endif
            </div>

            <div class="flex-1 pb-6">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        {{ ucfirst($step->step_type) }} 
                        <span class="text-xs font-normal text-slate-500 ml-2">#{{ $step->step_index }}</span>
                    </h4>
                    <span class="text-xs text-slate-400">{{ $step->created_at->diffForHumans() }}</span>
                </div>
                <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800">
                    <p class="text-xs text-slate-600 dark:text-slate-400">
                        @if($step->step_type === 'action')
                            Executando acção automática no sistema...
                        @elseif($step->step_type === 'condition')
                            Avaliação de regras de negócio: {{ $step->status === 'completed' ? 'Aprovado' : 'Pendente' }}
                        @elseif($step->step_type === 'approval')
                            Aguardando aprovação multinível.
                        @elseif($step->step_type === 'task')
                            Tarefa inteligente gerada para operador.
                        @endif
                    </p>
                    
                    @if($step->output_data)
                        <div class="mt-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                            <pre class="text-[10px] text-emerald-600 dark:text-emerald-400 overflow-x-auto">{{ json_encode($step->output_data, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
