@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="animate-in fade-in slide-in-from-bottom-4 duration-700">
    
    {{-- Header Contextual --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Olá, {{ auth()->user()->name }} 👋
            </h2>
            <p class="mt-2 text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400">
                    {{ $operationalProfile->name ?? 'Membro da Equipa' }}
                </span>
                <span>•</span>
                <span>{{ now()->translatedFormat('d \d\e F, Y') }}</span>
            </p>
        </div>

        {{-- Atalhos Rápidos --}}
        @if(!empty($shortcuts))
        <div class="flex flex-wrap gap-3">
            @foreach($shortcuts as $shortcut)
                <a href="{{ route($shortcut['route']) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                    <i data-lucide="{{ $shortcut['icon'] }}" class="w-4 h-4 text-indigo-500"></i>
                    {{ $shortcut['label'] }}
                </a>
            @endforeach
        </div>
        @endif
    </div>

    {{-- KPIs Region --}}
    @if(!empty($kpis))
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        @foreach($kpis as $kpi)
            @include('dashboard.widgets.kpi-card', ['kpi' => $kpi])
        @endforeach
    </div>
    @endif

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Dinamicamente incluímos a view do perfil --}}
        @include($profileView)
    </div>

</div>
@endsection
