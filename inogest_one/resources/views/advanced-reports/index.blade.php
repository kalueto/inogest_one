@extends('layouts.app')

@section('title', 'Relatórios Avançados')
@section('header', 'Relatórios Avançados')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-slate-900 mb-8">Relatórios Avançados</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($reports as $report)
            <div class="bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800 p-8 hover:shadow-2xl hover:shadow-accent/10 transition-all group">
                <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-accent group-hover:text-white transition-all mb-6 shadow-sm">
                    <i data-lucide="{{ $report['icon'] }}" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 dark:text-white mb-3 tracking-tighter">{{ $report['title'] }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-8 font-medium leading-relaxed">{{ $report['description'] }}</p>
                
                <div class="grid grid-cols-1 gap-3">
                    <a href="{{ route($report['route']) }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-accent text-white rounded-xl text-sm font-bold shadow-lg shadow-accent/20 hover:bg-accent/90 transition-all">
                        <i data-lucide="eye" class="w-4 h-4"></i> Visualizar
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
