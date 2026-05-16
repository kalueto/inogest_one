@extends('layouts.app')

@section('title', 'Planos de Compra')
@section('header', 'Logística & Compras')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Histórico de Planos</h1>
        <p class="text-slate-500 font-medium">Consulte e gira todos os planos de aquisição gerados.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('purchase-plans.dashboard') }}" class="px-6 py-3 bg-accent text-white rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Novo Plano (Dashboard)
        </a>
    </div>
</div>

{{-- Filtros Rápidos --}}
<div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm mb-8">
    <form method="GET" action="{{ route('purchase-plans.index') }}" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <select name="status" class="w-full bg-slate-50 border-none rounded-2xl px-4 py-3 font-bold text-slate-700 focus:ring-2 focus:ring-accent transition-all">
                <option value="">Todos os Status</option>
                <option value="rascunho" {{ request('status') == 'rascunho' ? 'selected' : '' }}>Rascunho</option>
                <option value="aprovado" {{ request('status') == 'aprovado' ? 'selected' : '' }}>Aprovado</option>
                <option value="em_compra" {{ request('status') == 'em_compra' ? 'selected' : '' }}>Em Compra</option>
                <option value="concluido" {{ request('status') == 'concluido' ? 'selected' : '' }}>Concluído</option>
            </select>
        </div>
        <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-2xl font-black hover:bg-slate-800 transition-all">
            Filtrar
        </button>
    </form>
</div>

{{-- Tabela de Planos --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Código</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Responsável</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Data Criação</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Pedidos</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Total Estimado</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($plans as $plan)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="px-8 py-5 text-sm font-bold text-slate-900">{{ $plan->code }}</td>
                    <td class="px-8 py-5 text-sm font-medium text-slate-600">{{ $plan->manager->name }}</td>
                    <td class="px-8 py-5 text-sm text-slate-500 font-medium">{{ $plan->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-8 py-5 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-slate-100 text-slate-600">
                            {{ $plan->purchaseRequests->count() }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right text-sm font-black text-slate-900">
                        {{ number_format($plan->valor_total_plano, 2, ',', '.') }} Kz
                    </td>
                    <td class="px-8 py-5">
                        @php
                            $statusColors = [
                                'rascunho' => 'bg-amber-100 text-amber-700',
                                'aprovado' => 'bg-blue-100 text-blue-700',
                                'em_compra' => 'bg-purple-100 text-purple-700',
                                'concluido' => 'bg-emerald-100 text-emerald-700',
                            ];
                            $color = $statusColors[$plan->status] ?? 'bg-slate-100 text-slate-600';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $color }}">
                            {{ str_replace('_', ' ', $plan->status) }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('purchase-plans.show', $plan) }}" class="p-2 text-slate-400 hover:text-accent transition-colors" title="Ver Detalhes">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </a>
                            @if($plan->status === 'rascunho')
                            <form action="{{ route('purchase-plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja cancelar este plano?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 transition-colors" title="Remover">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-200">
                                <i data-lucide="search-x" class="w-10 h-10"></i>
                            </div>
                            <p class="text-slate-500 font-bold">Nenhum plano de compras encontrado.</p>
                            <a href="{{ route('purchase-plans.dashboard') }}" class="mt-4 text-accent font-black hover:underline">
                                Ir para o Dashboard e criar um plano
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($plans->hasPages())
    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
        {{ $plans->links() }}
    </div>
    @endif
</div>
@endsection
