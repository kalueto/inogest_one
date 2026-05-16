@extends('layouts.app')

@section('title', 'Detalhes da Execução - Automação')
@section('header', 'Execução de Workflow')

@section('content')
<div class="space-y-6 pb-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('automation.index') }}" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors text-slate-500">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="font-bold text-xl text-slate-800 dark:text-white leading-tight">
                        {{ $run->definition->name }}
                    </h2>
                    <x-workflow.state :status="$run->status" />
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">ID: {{ $run->id }} • {{ $run->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if($run->status === 'running' || $run->status === 'waiting')
                <button class="px-4 py-2 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold rounded-xl transition-all">
                    Cancelar
                </button>
            @endif
            <button class="px-4 py-2 bg-slate-900 dark:bg-slate-200 text-white dark:text-slate-900 text-xs font-bold rounded-xl transition-all flex items-center gap-2">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                Re-executar
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Execution Timeline -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm p-8">
                <h3 class="font-bold text-lg text-slate-800 dark:text-white mb-8 flex items-center gap-2">
                    <i data-lucide="list" class="w-5 h-5 text-indigo-500"></i>
                    Timeline de Execução
                </h3>
                
                <x-workflow.timeline :run="$run" :steps="$run->steps" />
            </div>

            @if($run->error_message)
                <div class="bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 p-6 rounded-[2rem]">
                    <div class="flex gap-4 text-rose-800 dark:text-rose-400">
                        <i data-lucide="alert-octagon" class="w-6 h-6 flex-shrink-0"></i>
                        <div>
                            <h4 class="font-bold">Falha na Execução</h4>
                            <p class="text-sm mt-1 font-medium">{{ $run->error_message }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Context Variables -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <i data-lucide="code" class="w-5 h-5 text-indigo-500"></i>
                    Contexto Operacional
                </h3>
                <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-800">
                    <pre class="text-[10px] text-slate-600 dark:text-slate-400 overflow-x-auto font-mono">{{ json_encode($run->context, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>

            <!-- Execution Logs -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <i data-lucide="terminal" class="w-5 h-5 text-indigo-500"></i>
                    Logs do Sistema
                </h3>
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($run->logs as $log)
                        <div class="border-l-2 pl-3 py-1 
                            {{ $log->level === 'error' ? 'border-rose-500' : '' }}
                            {{ $log->level === 'warning' ? 'border-amber-500' : '' }}
                            {{ $log->level === 'info' ? 'border-indigo-500' : '' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase {{ $log->level === 'error' ? 'text-rose-500' : 'text-slate-400' }}">
                                    {{ $log->level }}
                                </span>
                                <span class="text-[10px] text-slate-400">{{ $log->created_at->format('H:i:s') }}</span>
                            </div>
                            <p class="text-xs text-slate-700 dark:text-slate-300 mt-0.5">{{ $log->message }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
</style>
@endsection
