@extends('layouts.app')

@section('title', 'Gestão de Workflows')
@section('header', 'Workflows & Definições')

@section('content')
<div class="space-y-8 pb-12">
    <!-- Active Workflow Definitions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($definitions as $def)
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm p-8 flex items-start gap-6 group hover:border-indigo-200 dark:hover:border-indigo-900 transition-all">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 text-indigo-600 group-hover:scale-110 transition-transform">
                    <i data-lucide="zap" class="w-7 h-7"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-bold text-lg text-slate-800 dark:text-white">{{ $def->name }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $def->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-widest">{{ $def->is_active ? 'Activo' : 'Inactivo' }}</span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">{{ $def->description }}</p>
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/30 px-3 py-1 rounded-lg border border-indigo-100 dark:border-indigo-800/50">TRIGGER: {{ strtoupper($def->trigger_type) }}</span>
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-50 dark:bg-slate-900/30 px-3 py-1 rounded-lg">{{ count($def->steps) }} ETAPAS</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Execution History -->
    <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 dark:border-slate-700">
            <h3 class="font-bold text-slate-800 dark:text-white">Histórico de Execuções Automáticas</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] uppercase font-bold text-slate-400">
                    <tr>
                        <th class="px-8 py-5">Workflow</th>
                        <th class="px-8 py-5">Iniciado Em</th>
                        <th class="px-8 py-5">Estado Atual</th>
                        <th class="px-8 py-5 text-right">Acções</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($runs as $run)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-8 py-5">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $run->definition->name }}</span>
                            </td>
                            <td class="px-8 py-5 text-xs text-slate-500 font-medium">
                                {{ $run->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-8 py-5">
                                <x-workflow.state :status="$run->status" />
                            </td>
                            <td class="px-8 py-5 text-right">
                                <a href="{{ route('automation.workflows.show', $run) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl transition-all">Analisar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-8 border-t border-slate-50 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/10">
            {{ $runs->links() }}
        </div>
    </div>
</div>
@endsection
