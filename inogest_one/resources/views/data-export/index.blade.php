@extends('layouts.app')

@section('title', 'Exportar Dados')
@section('header', 'Exportar Dados')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-slate-900 mb-8">Exportar Dados</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($exportOptions as $option)
            <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <i data-lucide="{{ $option['icon'] }}" class="w-8 h-8 text-accent"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $option['title'] }}</h3>
                <p class="text-sm text-slate-600 mb-6">{{ $option['description'] }}</p>
                
                <div class="space-y-2">
                    <form method="POST" action="{{ route('data-export.export') }}" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="type" value="{{ $option['id'] }}">
                        <select name="format" class="flex-1 px-4 py-2 border border-slate-200 rounded-lg text-sm">
                            <option value="excel">Excel</option>
                            <option value="csv">CSV</option>
                            <option value="pdf">PDF</option>
                        </select>
                        <button type="submit" class="px-6 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accent/90 transition-colors">
                            Exportar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
