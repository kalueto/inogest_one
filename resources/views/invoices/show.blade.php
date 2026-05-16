@extends('layouts.app')

@section('title', 'Detalhes da Fatura: ' . $invoice->invoice_number)

@section('header', 'Faturas / Detalhes')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 pb-20">
    
    {{-- Mensagens de Feedback --}}
    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 p-6 rounded-2xl flex items-center gap-4 shadow-sm animate-in fade-in slide-in-from-top-4 duration-500">
            <i data-lucide="check-circle" class="w-6 h-6 text-emerald-500"></i>
            <p class="text-sm font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Header Principal --}}
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden">
        <div class="p-10 md:p-14 flex flex-col md:flex-row justify-between items-start md:items-center gap-10 bg-slate-50/50 dark:bg-slate-800/30 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-accent rounded-3xl flex items-center justify-center text-white shadow-xl shadow-accent/20">
                    <i data-lucide="file-text" class="w-10 h-10"></i>
                </div>
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <h2 class="text-4xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $invoice->invoice_number }}</h2>
                        @if($invoice->status === 'DRAFT')
                            <span class="px-3 py-1 bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400 text-[10px] font-bold rounded-full uppercase tracking-widest border border-amber-200/50">Rascunho</span>
                        @elseif($invoice->status === 'FINALIZED')
                            <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-full uppercase tracking-widest border border-emerald-200/50">Finalizada</span>
                        @else
                            <span class="px-3 py-1 bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400 text-[10px] font-bold rounded-full uppercase tracking-widest border border-rose-200/50">Cancelada</span>
                        @endif
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 font-bold flex items-center gap-2 uppercase text-[10px] tracking-widest">
                        <i data-lucide="truck" class="w-4 h-4 text-accent"></i>
                        {{ $invoice->supplier->company_name ?? 'Fornecedor não especificado' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col items-end">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Valor Total da Fatura</p>
                <h3 class="text-4xl font-bold text-slate-900 dark:text-white tracking-tighter font-mono">{{ number_format($invoice->total_amount, 2, ',', '.') }} <span class="text-xl text-slate-400">AKZ</span></h3>
            </div>
        </div>

        <div class="p-10 md:p-14">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-14">
                
                {{-- Coluna de Itens (Esquerda) --}}
                <div class="lg:col-span-2 space-y-10">
                    <div class="border border-slate-100 dark:border-slate-800 rounded-[2rem] overflow-hidden bg-white dark:bg-slate-900 shadow-sm">
                        <div class="px-8 py-6 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 flex items-center gap-3">
                            <i data-lucide="package" class="w-5 h-5 text-accent"></i>
                            <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-widest">Produtos na Fatura ({{ $invoice->items->count() }})</h3>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 dark:border-slate-800/50">
                                        <th class="py-5 px-8">Produto / Categoria</th>
                                        <th class="py-5 px-6 text-center">Qtd</th>
                                        <th class="py-5 px-6 text-right">Preço Unit.</th>
                                        <th class="py-5 px-8 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50 dark:divide-slate-800/50">
                                    @foreach($invoice->items as $item)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-all">
                                        <td class="py-6 px-8">
                                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $item->product_name }}</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">{{ $item->category ?? 'Geral' }}</p>
                                        </td>
                                        <td class="py-6 px-6 text-center">
                                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ number_format($item->quantity, 0) }}</span>
                                            <span class="text-[9px] font-bold text-slate-400 uppercase ml-1">{{ $item->unit }}</span>
                                        </td>
                                        <td class="py-6 px-6 text-right text-sm font-semibold text-slate-500 font-mono">
                                            {{ number_format($item->unit_price, 2, ',', '.') }}
                                        </td>
                                        <td class="py-6 px-8 text-right font-bold text-slate-900 dark:text-white font-mono">
                                            {{ number_format($item->total_price, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Notas --}}
                    @if($invoice->notes)
                    <div class="p-8 bg-slate-50 dark:bg-slate-800/30 rounded-3xl border border-slate-100 dark:border-slate-800">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Observações</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400 italic leading-relaxed">"{{ $invoice->notes }}"</p>
                    </div>
                    @endif
                </div>

                {{-- Coluna de Ações (Direita) --}}
                <div class="space-y-10">
                    @if($invoice->status === 'DRAFT')
                    <div class="p-10 bg-accent rounded-[2.5rem] shadow-xl shadow-accent/20 text-white relative overflow-hidden">
                        <i data-lucide="credit-card" class="absolute -right-8 -top-8 w-32 h-32 opacity-10 rotate-12"></i>
                        
                        <h3 class="text-xl font-bold mb-8 flex items-center gap-3">
                            Liquidação
                        </h3>
                        
                        <form action="{{ route('invoices.finalize', $invoice) }}" method="POST" class="space-y-8">
                            @csrf
                            <input type="hidden" name="payment_source" value="BALANCE">
                            
                            <div class="p-5 bg-white/10 rounded-2xl border border-white/20">
                                <p class="text-[10px] font-bold uppercase tracking-widest opacity-60 mb-2">Método de Débito</p>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="wallet" class="w-5 h-5 opacity-80"></i>
                                    <span class="text-sm font-semibold">Controlo de Saldos</span>
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-white text-accent font-bold py-5 rounded-2xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-3 uppercase text-xs tracking-widest">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                                Finalizar e Pagar
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('invoices.cancel', $invoice) }}" method="POST" onsubmit="return confirm('Cancelar esta fatura?')">
                        @csrf
                        <button type="submit" class="w-full py-4 text-slate-400 dark:text-slate-500 font-bold text-[10px] uppercase tracking-widest hover:text-rose-600 transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            Anular Documento
                        </button>
                    </form>
                    @endif

                    <div class="p-8 bg-white dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800">
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">Metadados</h3>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Emissão</span>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $invoice->issue_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Registado em</span>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $invoice->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Operador</span>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $invoice->creator->name ?? '---' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
