@extends('layouts.app')

@section('title', 'Detalhes da Requisição: REQ-' . strtoupper(substr($internalRequest->id, 0, 8)))

@section('header', 'Análise de Requisição')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    
    
    {{-- Alertas de Feedback --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-6 rounded-2xl flex items-center gap-4 shadow-sm mb-6">
            <i data-lucide="check-circle" class="w-6 h-6 text-emerald-500"></i>
            <p class="text-sm font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-6 rounded-2xl flex items-center gap-4 shadow-sm mb-6">
            <i data-lucide="alert-octagon" class="w-6 h-6 text-rose-500"></i>
            <p class="text-sm font-bold">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Header de Estado --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 md:p-12 flex flex-col md:flex-row justify-between items-start md:items-center gap-8 bg-slate-50/50 border-b border-slate-100">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 bg-{{ $internalRequest->status_color }} rounded-3xl flex items-center justify-center text-white shadow-lg">
                    <i data-lucide="file-check" class="w-10 h-10"></i>
                </div>
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <h2 class="text-3xl font-medium text-slate-900 tracking-tight">REQ-{{ strtoupper(substr($internalRequest->id, 0, 8)) }}</h2>
                        <span class="px-4 py-1 bg-{{ $internalRequest->status_color }} text-white text-[10px] font-semibold rounded-full uppercase tracking-widest shadow-sm">
                            {{ $internalRequest->status }}
                        </span>
                    </div>
                    <p class="text-slate-500 font-medium flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        {{ $internalRequest->area?->name ?? 'N/A' }} • Solicitado por {{ $internalRequest->requestedBy->name }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col items-end">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-1">Data do Pedido</p>
                <h3 class="text-xl font-medium text-slate-900 tracking-tight">{{ $internalRequest->created_at->format('d/m/Y H:i') }}</h3>
            </div>
        </div>

        <div class="p-8 md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                {{-- Conteúdo da Requisição (Esquerda) --}}
                <div class="lg:col-span-2 space-y-8">
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-[0.2em] mb-6">Itens Solicitados</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                        <th class="py-4 pr-4">Produto</th>
                                        <th class="py-4 px-4 text-right">Qtd Solicitada</th>
                                        @if($internalRequest->isApproved() || $internalRequest->status === 'delivered')
                                        <th class="py-4 px-4 text-right text-emerald-600">Qtd Aprovada</th>
                                        @endif
                                        <th class="py-4 pl-4 text-right">Stock Atual</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($internalRequest->items as $item)
                                    <tr class="group hover:bg-slate-50/50 transition-colors">
                                        <td class="py-5 pr-4">
                                            <p class="text-sm font-semibold text-slate-900">{{ $item->product->name }}</p>
                                            @if($item->notes)
                                            <p class="text-[10px] text-slate-400 italic">"{{ $item->notes }}"</p>
                                            @endif
                                        </td>
                                        <td class="py-5 px-4 text-right font-medium text-slate-700">
                                            {{ number_format($item->quantity_requested, 0) }} {{ $item->product->unit }}
                                        </td>
                                        @if($internalRequest->isApproved() || $internalRequest->status === 'delivered')
                                        <td class="py-5 px-4 text-right font-semibold text-emerald-600">
                                            {{ number_format($item->quantity_approved, 0) }} {{ $item->product->unit }}
                                        </td>
                                        @endif
                                        <td class="py-5 pl-4 text-right">
                                            <span class="text-xs font-medium {{ $item->product->stock < $item->quantity_requested ? 'text-rose-500' : 'text-slate-400' }}">
                                                {{ number_format($item->product->stock, 0) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($internalRequest->notes)
                    <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-3">Observações Adicionais</p>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line font-medium">{{ $internalRequest->notes }}</p>
                    </div>
                    @endif
                </div>

                {{-- Painel de Ações (Direita) --}}
                <div class="space-y-6">
                    
                    {{-- Acções de Aprovação (Apenas Manager/Admin e Status Pending) --}}
                    @if($internalRequest->isPending() && in_array(Auth::user()->role, ['admin', 'manager']))
                    <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-100">
                        <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-widest mb-6">Controlo de Gestão</h3>
                        <div class="space-y-4">
                            <form action="{{ route('internal-requests.approve', $internalRequest) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-emerald-100 transition-all flex items-center justify-center gap-3 active:scale-95">
                                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                                    Aprovar e Abater Stock
                                </button>
                            </form>
                            
                            <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                    class="w-full bg-white border border-rose-200 text-rose-500 font-semibold py-4 rounded-2xl hover:bg-rose-50 transition-all flex items-center justify-center gap-3">
                                <i data-lucide="x-circle" class="w-5 h-5"></i>
                                Rejeitar Pedido
                            </button>
                        </div>
                    </div>
                    @endif

                    {{-- Acção de Entrega (Apenas Approved) --}}
                    @if($internalRequest->isApproved() && in_array(Auth::user()->role, ['admin', 'manager']))
                    <div class="bg-blue-600 p-8 rounded-[2rem] shadow-lg text-white">
                        <h3 class="text-xs font-semibold uppercase tracking-widest mb-6 opacity-70">Logística de Saída</h3>
                        <form action="{{ route('internal-requests.deliver', $internalRequest) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-white text-blue-600 font-bold py-4 rounded-2xl shadow-lg hover:bg-slate-50 transition-all flex items-center justify-center gap-3 active:scale-95">
                                <i data-lucide="package" class="w-5 h-5"></i>
                                Confirmar Entrega
                            </button>
                        </form>
                    </div>
                    @endif

                    {{-- Timeline/Info --}}
                    <div class="bg-white p-8 rounded-[2rem] border border-slate-200">
                        <h3 class="text-xs font-semibold text-slate-900 uppercase tracking-widest mb-6">Rastreabilidade</h3>
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="w-1.5 bg-emerald-500 rounded-full"></div>
                                <div>
                                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Solicitado em</p>
                                    <p class="text-xs font-semibold text-slate-700">{{ $internalRequest->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            @if($internalRequest->approved_at)
                            <div class="flex gap-4">
                                <div class="w-2 bg-blue-500 rounded-full"></div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Aprovado por</p>
                                    <p class="text-xs font-bold text-slate-700">{{ $internalRequest->approvedBy->name }}</p>
                                    <p class="text-[9px] text-slate-400">{{ $internalRequest->approved_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            @endif
                            @if($internalRequest->delivered_at)
                            <div class="flex gap-4">
                                <div class="w-2 bg-slate-900 rounded-full"></div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Entregue em</p>
                                    <p class="text-xs font-bold text-slate-700">{{ $internalRequest->delivered_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal de Rejeição --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-[2.5rem] w-full max-w-md p-10 shadow-2xl animate-in zoom-in-95 duration-200">
            <h3 class="text-2xl font-semibold text-slate-900 mb-2">Rejeitar Requisição</h3>
            <p class="text-slate-500 text-sm mb-8">Por favor, indique o motivo da rejeição para informar o solicitante.</p>
            
            <form action="{{ route('internal-requests.reject', $internalRequest) }}" method="POST" class="space-y-6">
                @csrf
                <textarea name="rejection_reason" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:border-rose-500 font-semibold text-slate-700" rows="4" placeholder="Ex: Stock reservado para outra prioridade..."></textarea>
                
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-rose-500 text-white font-bold py-4 rounded-2xl hover:bg-rose-600 transition-all">Rejeitar</button>
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-500 font-bold py-4 rounded-2xl hover:bg-slate-200 transition-all">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
