@extends('layouts.app')

@section('title', 'Inventário de Turno')
@section('header', 'Controlo de Produção')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Inventário de Turno</h1>
        <p class="text-slate-500 font-medium">Controlo de aberturas, fechos e consumos automáticos.</p>
    </div>
    <a href="{{ route('shift-inventory.create') }}" class="flex items-center gap-2 bg-accent text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-accent/20 hover:scale-105 transition-all">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Abrir Novo Turno
    </a>
</div>

<div class="grid grid-cols-1 gap-6">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Data / Turno</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Área</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Responsável</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Estado</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Vendas</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($shifts as $shift)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-900">{{ $shift->shift_date->format('d/m/Y') }}</span>
                                <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">{{ $shift->shift_name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-slate-500"></i>
                                </div>
                                <span class="font-bold text-slate-700">{{ $shift->area->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-600">
                            {{ $shift->responsible }}
                        </td>
                        <td class="px-6 py-4">
                            @if($shift->status === 'aberto')
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-100">Aberto</span>
                            @elseif($shift->status === 'fechado')
                                <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-100">Fechado</span>
                            @else
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">Validado</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-black text-slate-900">
                            {{ number_format($shift->total_sales_amount, 2, ',', '.') }}€
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('shift-inventory.show', $shift) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl hover:bg-accent hover:text-white transition-all text-slate-400">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <i data-lucide="clock" class="w-8 h-8 text-slate-200"></i>
                                </div>
                                <p class="text-slate-400 font-bold">Nenhum turno registado</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($shifts->hasPages())
        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
            {{ $shifts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
