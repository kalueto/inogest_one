@extends('layouts.app')

@section('title', 'Centro de Comando - Automação')
@section('header', 'Automação & Orquestração')

@section('content')
<div class="space-y-8 pb-12">
    <!-- Header: Insights de IA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-slate-900 rounded-[2rem] p-8 relative overflow-hidden group">
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl transition-all group-hover:bg-indigo-500/20"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-6">
                    <div class="px-2 py-1 bg-indigo-500/20 rounded text-[10px] font-bold text-indigo-400 uppercase tracking-widest border border-indigo-500/30">
                        AI Operational Insight (Groq)
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4 leading-tight">
                    O sistema está a operar com <span class="text-indigo-400">98.5% de eficiência</span> autónoma hoje.
                </h2>
                <div class="flex gap-4">
                    @foreach($insights as $insight)
                        <div class="flex items-start gap-3 bg-white/5 p-4 rounded-2xl border border-white/10 backdrop-blur-sm">
                            <div class="p-2 bg-indigo-500/20 rounded-lg text-indigo-400">
                                <i data-lucide="sparkles" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">{{ $insight['title'] }}</p>
                                <p class="text-sm text-slate-400">{{ $insight['suggestion'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-700 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white mb-2">Saúde da Automação</h3>
                <p class="text-sm text-slate-500 mb-6">Status dos motores de regras e triggers.</p>
            </div>
            <div class="space-y-4">
                @foreach($stats['health']['services'] as $service => $status)
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase">{{ $service }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold {{ $status === 'online' ? 'text-emerald-500' : 'text-rose-500' }} uppercase">{{ $status }}</span>
                            <div class="w-2 h-2 rounded-full {{ $status === 'online' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center text-indigo-600">
                    <i data-lucide="activity" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Workflows em Curso</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['active_workflows'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 dark:bg-amber-900/30 rounded-2xl flex items-center justify-center text-amber-600">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Aprovações Pendentes</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['pending_approvals'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i data-lucide="check-square" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tarefas Inteligentes</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $stats['pending_tasks'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chat Widget -->
    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-slate-800 dark:to-slate-900 rounded-3xl p-8 border border-purple-100 dark:border-slate-700" x-data="{ message: '', response: '', loading: false }">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-xl flex items-center justify-center">
                <i data-lucide="bot" class="w-5 h-5 text-white"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">Assistente IA (Groq)</h3>
                <p class="text-xs text-slate-500">Pergunte sobre workflows, tarefas e aprovações</p>
            </div>
        </div>
        <div class="flex gap-3">
            <input 
                x-model="message" 
                @keydown.enter="
                    if(message.trim()) {
                        loading = true;
                        fetch('{{ route('automation.ai.chat') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message: message })
                        })
                        .then(r => r.json())
                        .then(data => {
                            response = data.response;
                            loading = false;
                        })
                        .catch(() => loading = false);
                    }
                "
                type="text" 
                placeholder="Ex: Quantas tarefas críticas tenho pendentes?"
                class="flex-1 px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
            <button 
                @click="
                    if(message.trim()) {
                        loading = true;
                        fetch('{{ route('automation.ai.chat') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message: message })
                        })
                        .then(r => r.json())
                        .then(data => {
                            response = data.response;
                            loading = false;
                        })
                        .catch(() => loading = false);
                    }
                "
                :disabled="loading"
                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold rounded-xl hover:from-purple-700 hover:to-indigo-700 transition-all disabled:opacity-50"
            >
                <span x-show="!loading">Perguntar</span>
                <span x-show="loading">...</span>
            </button>
        </div>
        <div x-show="response" class="mt-4 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700">
            <p class="text-sm text-slate-700 dark:text-slate-300" x-text="response"></p>
        </div>
    </div>

    <!-- Recent Runs Table -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center">
            <h3 class="font-bold text-slate-800 dark:text-white">Execuções Recentes</h3>
            <a href="{{ route('automation.workflows') }}" class="text-xs font-bold text-indigo-600 hover:underline">Ver Histórico Global</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] uppercase font-bold text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Workflow / Definição</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Iniciado Em</th>
                        <th class="px-6 py-4 text-right">Acções</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($recentRuns as $run)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600">
                                        <i data-lucide="git-branch" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $run->definition->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <x-workflow.state :status="$run->status" />
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $run->created_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('automation.workflows.show', $run) }}" class="text-xs font-bold text-slate-400 hover:text-indigo-600 transition-colors">Detalhes</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
