@extends('layouts.app')
@section('title', 'Gestão de Caixa')

@section('header', 'Gestão de Caixa')

@section('content')
<div class="space-y-6 pb-20" x-data="{ showEntrada: false, showSaida: false }">

  {{-- Cabeçalho Premium --}}
  <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 md:p-10 shadow-sm border border-slate-100 dark:border-slate-800 relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 text-blue-700 dark:text-blue-400 text-[10px] font-bold mb-4 tracking-widest uppercase">
          <i data-lucide="landmark" class="w-3 h-3"></i>
          Módulo de Tesouraria Informal
        </div>
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight uppercase mb-2">Gestão de Caixa</h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium leading-relaxed">Controle absoluto sobre o fluxo de caixa informal, fretes e pequenas despesas operacionais.</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
        <button @click="showSaida = true" class="px-8 py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold rounded-2xl border border-slate-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-500/50 hover:bg-rose-50 dark:hover:bg-rose-900/20 transition-all flex items-center justify-center gap-3 shadow-sm">
          <i data-lucide="minus-circle" class="w-5 h-5 text-rose-500"></i>
          Registar Saída
        </button>
        <button @click="showEntrada = true" class="px-8 py-4 bg-accent text-white font-semibold rounded-2xl hover:bg-accent/90 transition-all shadow-xl shadow-accent/20 hover:shadow-accent/40 flex items-center justify-center gap-3">
          <i data-lucide="plus-circle" class="w-5 h-5"></i>
          Adicionar Fundos
        </button>
      </div>
    </div>
  </div>

  {{-- Cards de KPI Premium --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Saldo -->
    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-sm border border-slate-100 dark:border-slate-800 group hover:border-accent transition-all">
      <div class="flex items-center gap-6">
        <div class="w-16 h-16 rounded-2xl {{ $currentBalance >= 0 ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600' : 'bg-rose-50 dark:bg-rose-900/20 text-rose-600' }} flex items-center justify-center shrink-0 border {{ $currentBalance >= 0 ? 'border-emerald-100 dark:border-emerald-800' : 'border-rose-100 dark:border-rose-800' }}">
          <i data-lucide="wallet" class="w-8 h-8"></i>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Saldo em Caixa</p>
          <p class="text-3xl font-bold tracking-tight {{ $currentBalance >= 0 ? 'text-slate-900 dark:text-white' : 'text-rose-600' }}">
            {{ number_format($currentBalance, 2, ',', '.') }} <span class="text-sm font-medium text-slate-400">KZ</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Entradas -->
    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-sm border border-slate-100 dark:border-slate-800 group hover:border-blue-500 transition-all">
      <div class="flex items-center gap-6">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100 dark:border-blue-800">
          <i data-lucide="trending-up" class="w-8 h-8"></i>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Total Recebido</p>
          <p class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
            {{ number_format($totalEntradas, 2, ',', '.') }} <span class="text-sm font-medium text-slate-400">KZ</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Saídas -->
    <div class="bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-sm border border-slate-100 dark:border-slate-800 group hover:border-amber-500 transition-all">
      <div class="flex items-center gap-6">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 dark:bg-amber-900/20 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100 dark:border-amber-800">
          <i data-lucide="trending-down" class="w-8 h-8"></i>
        </div>
        <div>
          <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Total Gasto</p>
          <p class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
            {{ number_format($totalSaidas, 2, ',', '.') }} <span class="text-sm font-medium text-slate-400">KZ</span>
          </p>
        </div>
      </div>
    </div>
  </div>

  {{-- Tabela de Transacções --}}
  <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-50 dark:border-slate-800 flex items-center justify-between">
      <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest flex items-center gap-2">
        <i data-lucide="list" class="w-4 h-4 text-slate-400"></i>
        Histórico de Movimentações
      </h2>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-separate border-spacing-y-2 px-4">
        <thead>
          <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">
            <th class="pb-4 px-4">Data</th>
            <th class="pb-4 px-4">Descrição</th>
            <th class="pb-4 px-4">Fluxo</th>
            <th class="pb-4 px-4 text-right">Valor</th>
            <th class="pb-4 px-4">Responsável</th>
            @if(auth()->user()->isManager() || auth()->user()->isSuperAdmin())
            <th class="pb-4 px-4 text-center">Acções</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $tx)
          <tr class="bg-slate-50/50 dark:bg-slate-800/30 hover:bg-slate-100/50 dark:hover:bg-slate-800/50 transition-all group">
            <td class="py-4 px-4 rounded-l-2xl border-l border-y border-slate-100 dark:border-slate-800 font-medium text-slate-500 text-xs">
              {{ $tx->date->format('d/m/Y') }}
            </td>
            <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 font-semibold text-slate-800 dark:text-slate-200">
              {{ $tx->description }}
            </td>
            <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800">
              @if($tx->isEntrada())
                <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold rounded-full uppercase tracking-widest">Entrada</span>
              @else
                <span class="px-3 py-1 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-[10px] font-bold rounded-full uppercase tracking-widest">Saída</span>
              @endif
            </td>
            <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-right font-bold text-slate-900 dark:text-white font-mono">
              {{ $tx->isEntrada() ? '+' : '-' }}{{ number_format($tx->amount, 2, ',', '.') }} Kz
            </td>
            <td class="py-4 px-4 border-y border-slate-100 dark:border-slate-800 text-[10px] font-bold text-slate-400 uppercase">
              {{ $tx->responsible ?? '—' }}
            </td>
            @if(auth()->user()->isManager() || auth()->user()->isSuperAdmin())
            <td class="py-4 px-4 rounded-r-2xl border-r border-y border-slate-100 dark:border-slate-800 text-center">
              <form action="{{ route('cash-boxes.destroy', $tx) }}" method="POST" onsubmit="return confirm('Eliminar permanentemente?')">
                @csrf @method('DELETE')
                <button type="submit" class="p-2 text-slate-300 hover:text-rose-500 transition-colors">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
              </form>
            </td>
            @endif
          </tr>
          @empty
          <tr>
            <td colspan="6" class="py-20 text-center text-slate-400 italic font-medium">Nenhuma transação registada.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Modal: Entrada de Dinheiro --}}
  <div x-show="showEntrada" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-6">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-2xl w-full max-w-lg border border-slate-200 dark:border-slate-800 overflow-hidden" @click.away="showEntrada = false">
      <div class="px-8 py-6 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white uppercase tracking-tight">Adicionar Fundos</h3>
        <button @click="showEntrada = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white"><i data-lucide="x" class="w-6 h-6"></i></button>
      </div>

      <form method="POST" action="{{ route('cash-boxes.store') }}" class="p-10 space-y-8">
        @csrf

        @if(!empty($companies))
        <div class="space-y-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Empresa (Super Admin)</label>
            <select name="company_id" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-slate-900 dark:text-white py-3 font-semibold">
                <option value="">Seleccione...</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ session('selected_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="space-y-2">
          <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Valor do Depósito (KZ)</label>
          <input type="number" name="amount" step="0.01" min="0.01" placeholder="0,00" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-3xl font-bold text-slate-900 dark:text-white py-4 focus:ring-accent">
        </div>
        
        <div class="space-y-2">
          <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Justificativa / Origem</label>
          <input type="text" name="description" placeholder="Ex: Reforço Semanal" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-slate-900 dark:text-white py-3 font-semibold">
        </div>

        <div class="flex justify-end gap-4 pt-6">
          <button type="button" @click="showEntrada = false" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 uppercase tracking-widest">Cancelar</button>
          <button type="submit" class="px-8 py-3 bg-accent text-white font-bold rounded-2xl shadow-xl shadow-accent/20 hover:bg-accent/90 transition-all uppercase tracking-widest text-xs">Confirmar Entrada</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Modal: Saída de Dinheiro --}}
  <div x-show="showSaida" x-cloak class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-6">
    <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-2xl w-full max-w-lg border border-slate-200 dark:border-slate-800 overflow-hidden" @click.away="showSaida = false">
      <div class="px-8 py-6 bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white uppercase tracking-tight">Registar Saída</h3>
        <button @click="showSaida = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white"><i data-lucide="x" class="w-6 h-6"></i></button>
      </div>

      <form method="POST" action="{{ route('cash-boxes.exit') }}" class="p-10 space-y-8">
        @csrf

        @if(!empty($companies))
        <div class="space-y-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Empresa (Super Admin)</label>
            <select name="company_id" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-slate-900 dark:text-white py-3 font-semibold">
                <option value="">Seleccione...</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ session('selected_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="space-y-2">
          <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Valor do Pagamento (KZ)</label>
          <input type="number" name="amount" step="0.01" min="0.01" placeholder="0,00" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-3xl font-bold text-rose-600 py-4 focus:ring-rose-500">
          <p class="text-[9px] font-bold text-slate-400 uppercase">Saldo em Caixa: {{ number_format($currentBalance, 2, ',', '.') }} Kz</p>
        </div>
        
        <div class="space-y-2">
          <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Descrição da Despesa</label>
          <input type="text" name="description" placeholder="Ex: Pagamento Fornecedor Informal" required class="block w-full rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 text-slate-900 dark:text-white py-3 font-semibold">
        </div>

        <div class="flex justify-end gap-4 pt-6">
          <button type="button" @click="showSaida = false" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 uppercase tracking-widest">Cancelar</button>
          <button type="submit" class="px-8 py-3 bg-rose-600 text-white font-bold rounded-2xl shadow-xl shadow-rose-600/20 hover:bg-rose-700 transition-all uppercase tracking-widest text-xs">Confirmar Saída</button>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection
