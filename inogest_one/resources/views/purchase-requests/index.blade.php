@extends('layouts.app')

@section('title', 'Requisições de Compra')
@section('header', 'Área de Requisições')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Requisições de Compra</h1>
            <p class="text-slate-500 font-medium">Faça o acompanhamento e gestão dos pedidos das áreas.</p>
        </div>
        <a href="{{ route('purchase-requests.create') }}" class="px-6 py-3 bg-accent text-white rounded-2xl font-black shadow-xl shadow-accent/20 hover:scale-105 transition-all flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Novo Pedido
        </a>
    </div>

    {{-- Estatísticas Rápidas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Aguardando Validação</p>
            <p class="text-3xl font-black text-amber-500">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Validados (Prontos)</p>
            <p class="text-3xl font-black text-emerald-500">{{ $stats['validated'] }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-sm">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total este Mês</p>
            <p class="text-3xl font-black text-slate-900">{{ number_format($stats['total_month'], 2, ',', '.') }} <span class="text-sm font-bold text-slate-400 text-xs">Kz</span></p>
        </div>
    </div>

    {{-- Filtros e Tabela --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/30 flex flex-wrap gap-4">
            <form method="GET" action="{{ route('purchase-requests.index') }}" class="flex flex-wrap items-center gap-4 flex-1">
                <select name="status" class="bg-white border-none rounded-2xl px-4 py-2.5 font-bold text-slate-700 text-sm focus:ring-2 focus:ring-accent shadow-sm min-w-[180px]">
                    <option value="">Todos os Status</option>
                    <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="validado" {{ request('status') == 'validado' ? 'selected' : '' }}>Validado</option>
                    <option value="consolidado" {{ request('status') == 'consolidado' ? 'selected' : '' }}>No Plano de Compra</option>
                    <option value="rejeitado" {{ request('status') == 'rejeitado' ? 'selected' : '' }}>Rejeitado</option>
                </select>

                <select name="area_id" class="bg-white border-none rounded-2xl px-4 py-2.5 font-bold text-slate-700 text-sm focus:ring-2 focus:ring-accent shadow-sm min-w-[180px]">
                    <option value="">Todas as Áreas</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="bg-slate-900 text-white px-6 py-2.5 rounded-2xl font-black hover:bg-slate-800 transition-all text-sm">
                    Filtrar
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Código</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Área</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Solicitante</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Total Est.</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($requests as $req)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-5 text-sm font-bold text-slate-900">{{ $req->code }}</td>
                        <td class="px-8 py-5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-black bg-slate-100 text-slate-600 uppercase tracking-wider">
                                {{ $req->area->name }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600">{{ $req->user->name }}</td>
                        <td class="px-8 py-5 text-right text-sm font-black text-slate-900">
                            {{ number_format($req->total_estimado, 2, ',', '.') }} Kz
                        </td>
                        <td class="px-8 py-5">
                            @php
                                $statusColors = [
                                    'pendente' => 'bg-amber-100 text-amber-700',
                                    'validado' => 'bg-emerald-100 text-emerald-700',
                                    'consolidado' => 'bg-blue-100 text-blue-700',
                                    'rejeitado' => 'bg-rose-100 text-rose-700',
                                ];
                                $color = $statusColors[$req->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $color }}">
                                {{ $req->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('purchase-requests.show', $req) }}" class="p-2 text-slate-400 hover:text-accent transition-colors" title="Ver Detalhes">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                @if($req->status === 'pendente' && $req->user_id === auth()->id())
                                <form action="{{ route('purchase-requests.destroy', $req) }}" method="POST" onsubmit="return confirm('Deletar esta requisição?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 transition-colors">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <i data-lucide="clipboard-list" class="w-12 h-12 text-slate-200 mb-4"></i>
                                <p class="text-slate-500 font-bold">Nenhuma requisição encontrada.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
            {{ $requests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
