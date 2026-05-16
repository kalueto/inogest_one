@extends('layouts.app')

@section('title', 'Abrir Turno')
@section('header', 'Controlo de Produção')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('shift-inventory.index') }}" class="w-12 h-12 bg-white rounded-2xl border border-slate-100 flex items-center justify-center text-slate-400 hover:text-accent transition-all shadow-sm">
        <i data-lucide="arrow-left" class="w-6 h-6"></i>
    </a>
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Abrir Novo Turno</h1>
        <p class="text-slate-500 font-medium">Inicie o registo de operações para uma área de produção.</p>
    </div>
</div>

<div class="max-w-2xl">
    <form action="{{ route('shift-inventory.store') }}" method="POST" class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        @csrf
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Área de Produção</label>
                    <select name="area_id" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" required>
                        <option value="">Selecione a área...</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nome do Turno</label>
                    <select name="shift_name" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" required>
                        @foreach(\App\Models\ShiftInventory::SHIFTS as $name => $hours)
                            <option value="{{ $name }}">{{ $name }} ({{ $hours }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Data do Turno</label>
                    <input type="date" name="shift_date" value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Responsável</label>
                    <input type="text" name="responsible" value="{{ auth()->user()->name }}" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" placeholder="Nome do responsável" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Notas de Abertura</label>
                <textarea name="notes" rows="4" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3.5 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all" placeholder="Observações relevantes para o início do turno..."></textarea>
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end">
            <button type="submit" class="bg-accent text-white px-8 py-3.5 rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all">
                Abrir Turno & Iniciar Registo
            </button>
        </div>
    </form>
</div>
@endsection
