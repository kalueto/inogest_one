@extends('layouts.app')

@section('title', 'Importar Dados')
@section('header', 'Importar Dados')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold text-slate-900 mb-8">Importar Dados</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($importOptions as $option)
            <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <i data-lucide="{{ $option['icon'] }}" class="w-8 h-8 text-accent"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $option['title'] }}</h3>
                <p class="text-sm text-slate-600 mb-6">{{ $option['description'] }}</p>
                
                <div class="space-y-2">
                    <form method="POST" action="{{ route('data-import.store') }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="type" value="{{ $option['id'] }}">
                        
                        <div class="border-2 border-dashed border-slate-300 rounded-lg p-4">
                            <input type="file" name="file" class="w-full text-sm" accept=".xlsx,.csv" required>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accent/90 transition-colors">
                                Importar
                            </button>
                            <a href="{{ route('data-import.template.download', $option['id']) }}" class="px-4 py-2 border border-accent text-accent rounded-lg text-sm font-semibold hover:bg-accent/5 transition-colors">
                                Template
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
