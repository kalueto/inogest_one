@extends('layouts.app')

@section('title', 'Aprovações Pendentes')
@section('header', 'Centro de Decisão')

@section('content')
<div class="space-y-8 pb-12">
    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-xl text-slate-800 dark:text-white">Fluxos Aguardando Decisão</h3>
                <p class="text-xs text-slate-500 mt-1">Aprovação requerida para prosseguir com a execução do workflow.</p>
            </div>
            <div class="px-4 py-2 bg-amber-100 text-amber-700 rounded-2xl text-xs font-bold flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                {{ $approvals->count() }} Pendentes
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-[10px] uppercase font-bold text-slate-400">
                    <tr>
                        <th class="px-10 py-5">Workflow / Origem</th>
                        <th class="px-10 py-5">Etapa de Aprovação</th>
                        <th class="px-10 py-5">Data de Solicitação</th>
                        <th class="px-10 py-5 text-right">Acções Decisivas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($approvals as $flow)
                        <tr class="hover:bg-slate-50/20 dark:hover:bg-slate-700/10 transition-colors">
                            <td class="px-10 py-6">
                                <div class="flex flex-col">
                                    <span class="text-sm font-extrabold text-slate-800 dark:text-slate-200">
                                        {{ $flow->run ? $flow->run->definition->name : 'Operação Directa' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono tracking-tighter mt-0.5">UID: {{ $flow->id }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="flex -space-x-2">
                                        @for($i=1; $i<=$flow->total_levels; $i++)
                                            <div class="w-6 h-6 rounded-full border-2 border-white dark:border-slate-800 {{ $i <= $flow->current_level ? 'bg-amber-500' : 'bg-slate-200 dark:bg-slate-700' }} flex items-center justify-center text-[8px] text-white font-bold">
                                                {{ $i }}
                                            </div>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400">Nível {{ $flow->current_level }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-xs text-slate-500 font-medium italic">
                                {{ $flow->created_at->diffForHumans() }}
                            </td>
                            <td class="px-10 py-6 text-right space-x-3">
                                <form action="{{ route('automation.approvals.approve', $flow) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="px-4 py-2 text-xs font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl hover:bg-emerald-100 transition-all">Aprovar</button>
                                </form>
                                <form action="{{ route('automation.approvals.reject', $flow) }}" method="POST" class="inline" x-data @submit.prevent="if(confirm('Tem a certeza que deseja rejeitar?')) $el.submit()">
                                    @csrf
                                    <button class="px-4 py-2 text-xs font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/30 rounded-xl hover:bg-rose-100 transition-all">Rejeitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($approvals->isEmpty())
                        <tr>
                            <td colspan="4" class="px-10 py-24 text-center">
                                <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 dark:border-slate-800">
                                    <i data-lucide="inbox" class="w-8 h-8 text-slate-300"></i>
                                </div>
                                <p class="text-slate-400 text-sm font-medium">Caixa de entrada vazia. Bom trabalho!</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
