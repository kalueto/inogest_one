@extends('layouts.app')

@section('title', 'Faturas Registadas')

@section('header', 'Faturas Registadas')

@section('content')
<div class="space-y-6 pb-20">

  <x-card padding="p-8 md:p-10" shadow="true">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)] text-xs font-bold mb-4 tracking-wider uppercase" style="border-radius: var(--radius-tag);">
          <i class="fas fa-file-invoice"></i>
          Módulo de Compras
        </div>
        <h1 class="text-2xl font-bold text-[var(--text-primary)] tracking-tight uppercase mb-2">Faturas Registadas</h1>
        <p class="text-[var(--text-secondary)] leading-relaxed">Acompanhe as entradas de estoque registadas via fatura e consulte os detalhes de cada produto comprado.</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
        <a href="{{ route('invoices.create') }}">
          <x-button variant="primary" icon="fas fa-plus-circle" size="lg" class="w-full justify-center">
            Nova Entrada
          </x-button>
        </a>
      </div>
    </div>
  </x-card>

  @if(session('success'))
    <x-alert type="success" dismissible>
      {{ session('success') }}
    </x-alert>
  @endif

  <x-card>
    <div class="px-8 py-6 border-b border-[var(--border-card)] flex items-center justify-between">
      <h2 class="text-sm font-bold text-[var(--text-primary)] uppercase tracking-wider flex items-center gap-2">
        <i class="fas fa-list text-[var(--text-muted)]"></i>
        Histórico de Faturas
      </h2>
    </div>

    @if($invoices->isEmpty())
      <div class="text-center py-20 px-4">
        <i class="fas fa-file-excel text-6xl text-[var(--text-muted)] opacity-30 mb-4"></i>
        <h3 class="text-[var(--text-primary)] font-semibold mb-1">Nenhuma fatura encontrada</h3>
        <p class="text-[var(--text-secondary)] text-sm">Ainda não foram lançadas faturas no sistema.</p>
      </div>
    @else
    <div class="overflow-x-auto px-4">
      <table class="w-full text-left border-separate border-spacing-y-2">
        <thead>
          <tr class="text-xs font-medium text-[var(--text-muted)] uppercase tracking-wider">
            <th class="pb-4 px-6">Nº Fatura / Data</th>
            <th class="pb-4 px-6">Fornecedor</th>
            <th class="pb-4 px-6 text-center">Itens</th>
            <th class="pb-4 px-6 text-right">Valor Total</th>
            <th class="pb-4 px-6 text-center">Status</th>
            <th class="pb-4 px-6 text-right">Acções</th>
          </tr>
        </thead>
        <tbody>
          @foreach($invoices as $invoice)
          <tr class="bg-[var(--bg-input)] hover:bg-[var(--bg-hover)] transition-all group">
            <td class="py-5 px-6 border-l border-y border-[var(--border-card)] whitespace-nowrap" style="border-top-left-radius: var(--radius-card); border-bottom-left-radius: var(--radius-card);">
              <div class="font-bold text-[var(--text-primary)]">{{ $invoice->invoice_number }}</div>
              <div class="text-xs text-[var(--text-muted)] uppercase tracking-wider">{{ $invoice->issue_date->format('d/m/Y') }}</div>
            </td>
            <td class="py-5 px-6 border-y border-[var(--border-card)] whitespace-nowrap">
              <div class="font-semibold text-[var(--text-primary)] flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-[var(--nexa-primary-light)] text-[var(--nexa-primary)] font-bold text-xs flex items-center justify-center shrink-0">
                  {{ strtoupper(substr($invoice->supplier->company_name ?? 'N', 0, 1)) }}
                </div>
                {{ $invoice->supplier->company_name ?? 'N/A' }}
              </div>
            </td>
            <td class="py-5 px-6 border-y border-[var(--border-card)] text-center whitespace-nowrap">
              <x-badge variant="default">
                {{ $invoice->items->count() }} Itens
              </x-badge>
            </td>
            <td class="py-5 px-6 border-y border-[var(--border-card)] text-right font-bold text-[var(--text-primary)] font-mono whitespace-nowrap">
              {{ number_format($invoice->total_amount, 2, ',', '.') }} <span class="text-xs font-medium opacity-50">KZ</span>
            </td>
            <td class="py-5 px-6 border-y border-[var(--border-card)] text-center whitespace-nowrap">
              @if($invoice->status === 'FINALIZED')
                <x-badge variant="success">Finalizada</x-badge>
              @else
                <x-badge variant="warning">Rascunho</x-badge>
              @endif
            </td>
            <td class="py-5 px-6 border-r border-y border-[var(--border-card)] text-right whitespace-nowrap" style="border-top-right-radius: var(--radius-card); border-bottom-right-radius: var(--radius-card);">
              <a href="{{ route('invoices.show', $invoice) }}">
                <x-button variant="ghost" icon="fas fa-eye" size="sm">
                  Visualizar
                </x-button>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    
    @if($invoices->hasPages())
      <div class="px-8 py-6 border-t border-[var(--border-card)]">
        {{ $invoices->links() }}
      </div>
    @endif
    @endif
  </x-card>
</div>
@endsection
