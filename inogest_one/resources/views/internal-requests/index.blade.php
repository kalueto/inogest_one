@extends('layouts.app')

@section('title', 'Requisições Internas')

@section('header', 'Gestão de Requisições Internas')

@section('content')
<div class="space-y-8">
    
    {{-- Header de Acção --}}
    <div class="flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900 tracking-tight">Requisições Internas</h1>
            <p class="text-slate-500 font-medium mt-1">Gestão de pedidos de material para uso interno dos departamentos.</p>
        </div>
        <a href="{{ route('internal-requests.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-2xl shadow-lg shadow-blue-100 transition-all flex items-center gap-3 active:scale-95 text-sm">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Nova Requisição
        </a>
    </div>

    {{-- Filtros --}}
    <div class="flex flex-col md:flex-row gap-4 items-start md:items-center">
        {{-- Tabs de Filtro por Status --}}
        <div class="flex bg-slate-100 p-1 rounded-2xl w-fit">
            <a href="{{ route('internal-requests.index') }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ !request('status') && !request('area_id') ? 'bg-white shadow-sm text-slate-900' : 'text-slate-500 hover:text-slate-700' }}">
                Todas
            </a>
            <a href="{{ route('internal-requests.index', ['status' => 'pending']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ request('status') === 'pending' ? 'bg-amber-500 shadow-sm text-white' : 'text-slate-500 hover:text-slate-700' }}">
                Pendentes
            </a>
            <a href="{{ route('internal-requests.index', ['status' => 'approved']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ request('status') === 'approved' ? 'bg-emerald-500 shadow-sm text-white' : 'text-slate-500 hover:text-slate-700' }}">
                Aprovadas
            </a>
            <a href="{{ route('internal-requests.index', ['status' => 'delivered']) }}" 
               class="px-6 py-2 rounded-xl text-xs font-semibold uppercase tracking-widest transition-all {{ request('status') === 'delivered' ? 'bg-blue-500 shadow-sm text-white' : 'text-slate-500 hover:text-slate-700' }}">
                Entregues
            </a>
        </div>

        {{-- Filtro por Área --}}
        <form method="GET" class="flex gap-2 items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <select name="area_id" onchange="this.form.submit()" 
                    class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none">
                <option value="">Todas as áreas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>
                        {{ $area->name }}
                    </option>
                @endforeach
            </select>
            @if(request('area_id'))
                <a href="{{ route('internal-requests.index', ['status' => request('status')]) }}" 
                   class="text-xs text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
            @endif
        </form>
    </div>

    {{-- Tabela de Requisições --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest border-b border-slate-100 bg-slate-50/50">
                        <th class="px-8 py-5">Nº Requisição</th>
                        <th class="px-8 py-5">Área</th>
                        <th class="px-8 py-5">Solicitado por</th>
                        <th class="px-8 py-5">Data</th>
                        <th class="px-8 py-5 text-center">Itens</th>
                        <th class="px-8 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($requests as $req)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-5">
                            <span class="text-xs font-semibold text-slate-900 uppercase tracking-wider">REQ-{{ strtoupper(substr($req->id, 0, 8)) }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i>
                                <span class="text-sm font-semibold text-slate-700">{{ $req->area?->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-semibold text-slate-500 uppercase">
                                    {{ substr($req->requestedBy->name, 0, 1) }}
                                </div>
                                <span class="text-xs font-medium text-slate-600">{{ $req->requestedBy->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-xs font-medium text-slate-900">{{ $req->created_at->format('d/m/Y') }}</p>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="px-2 py-1 bg-slate-100 text-slate-600 text-[10px] font-semibold rounded-lg">
                                {{ $req->items->count() }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="px-3 py-1 bg-{{ $req->status_color }} text-white text-[10px] font-bold rounded-full uppercase tracking-widest">
                                {{ $req->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <a href="{{ route('internal-requests.show', $req) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-blue-600 hover:text-blue-700 transition-colors uppercase tracking-widest">
                                Ver Detalhes
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-20 text-center text-slate-400 italic">
                            Nenhuma requisição encontrada.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($requests->hasPages())
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/30">
            {{ $requests->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
