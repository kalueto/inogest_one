@extends('layouts.app')

@section('title', 'Minhas Tarefas Inteligentes')
@section('header', 'Operações & Tarefas')

@section('content')
<div class="space-y-8 pb-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($tasks as $task)
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 shadow-sm p-8 group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-6">
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest 
                        {{ $task->priority === 'critical' ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'bg-indigo-50 text-indigo-600 border border-indigo-100' }}">
                        {{ $task->priority }}
                    </span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ $task->created_at->diffForHumans() }}</span>
                </div>
                <h3 class="font-bold text-lg text-slate-800 dark:text-white mb-3 group-hover:text-indigo-600 transition-colors">{{ $task->title }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-8 leading-relaxed line-clamp-3 italic">"{{ $task->description }}"</p>
                
                <div class="flex items-center justify-between pt-6 border-t border-slate-50 dark:border-slate-700">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-900 flex items-center justify-center border border-slate-100 dark:border-slate-800">
                            <i data-lucide="clock" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none">Prazo</span>
                            <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ $task->due_at ? $task->due_at->format('d M, H:i') : 'Sem prazo' }}</span>
                        </div>
                    </div>
                    <form action="{{ route('automation.tasks.complete', $task) }}" method="POST">
                        @csrf
                        <button class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 dark:shadow-none transition-all flex items-center gap-2">
                            Concluir
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
        
        @if($tasks->isEmpty())
            <div class="col-span-full py-32 text-center bg-white dark:bg-slate-800 rounded-[3rem] border-2 border-dashed border-slate-100 dark:border-slate-800">
                <div class="w-20 h-20 bg-emerald-50 dark:bg-emerald-900/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="check-circle-2" class="w-10 h-10 text-emerald-500"></i>
                </div>
                <h4 class="text-xl text-slate-800 dark:text-white font-bold mb-2">Excelente! Todas as tarefas concluídas.</h4>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs mx-auto">Não existem acções pendentes que requeiram a sua intervenção directa neste momento.</p>
            </div>
        @endif
    </div>
</div>
@endsection
