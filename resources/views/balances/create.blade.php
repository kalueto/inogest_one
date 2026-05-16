@extends('layouts.app')
@section('title', 'Novo Registo de Saldo')

@section('content')
<div class="max-w-2xl mx-auto space-y-6"
     x-data="balanceForm({{ $todayPurchases }}, {{ $previousBalance }})">

  <div>
    <a href="{{ route('balances.index') }}"
       class="text-slate-400 hover:text-slate-600 text-sm flex items-center gap-1 mb-4">
      ← Controlo de Saldos
    </a>
    <h1 class="text-2xl font-bold text-slate-800">Novo Registo de Saldo</h1>
  </div>

  <div class="card">
    <form method="POST" action="{{ route('balances.store') }}" class="space-y-5" enctype="multipart/form-data">
      @csrf

      @if(!empty($companies))
      <div class="space-y-1.5">
          <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 uppercase tracking-wide">Empresa (Super Admin)</label>
          <select name="company_id" required 
                  x-model="company_id"
                  @change="fetchPurchases()"
                  class="block w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white py-2.5">
              <option value="">Seleccione uma empresa...</option>
              @foreach($companies as $company)
                  <option value="{{ $company->id }}" {{ session('selected_company_id') == $company->id ? 'selected' : '' }}>
                      {{ $company->name }}
                  </option>
              @endforeach
          </select>
      </div>
      @endif

      {{-- Data --}}
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Data *</label>
        <input type="date" name="date"
               value="{{ old('date', date('Y-m-d')) }}"
               required
               @change="fetchPurchases($event.target.value)"
               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                      focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        @error('date')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Saldo Inicial --}}
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Saldo Inicial (KZ) *</label>
          <input type="number" name="initial_balance"
                 step="0.01" min="0"
                 :value="initialBalance"
                 @input="initialBalance = parseFloat($event.target.value) || 0; computeFinal()"
                 required
                 class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          @error('initial_balance')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Valor Transferido --}}
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Valor Transferido (KZ) *</label>
          <input type="number" name="transferred_amount"
                 step="0.01" min="0" value="0"
                 @input="transferred = parseFloat($event.target.value) || 0; computeFinal()"
                 required
                 class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent">
          @error('transferred_amount')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- Total Compras (read-only) --}}
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Total de Compras (KZ)</label>
        <input type="number" readonly :value="purchases"
               class="w-full border border-slate-100 rounded-xl px-4 py-2.5 text-sm
                      bg-slate-50 text-slate-500 cursor-not-allowed">
        <p class="text-xs text-slate-400 mt-1">Calculado automaticamente com base nas entradas do dia.</p>
      </div>

      {{-- Saldo Final Calculado --}}
      <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
        <div class="flex justify-between items-center">
          <span class="text-sm font-medium text-slate-700">Saldo Final Calculado:</span>
          <span class="text-xl font-bold text-blue-600"
                x-text="finalBalance.toLocaleString('pt-AO', {minimumFractionDigits: 2}) + ' KZ'">
          </span>
        </div>
        <p class="text-xs text-slate-400 mt-1">Fórmula: Saldo Inicial + Transferências − Compras</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Nº Comprovativo</label>
          <input type="text" name="voucher_number"
                 value="{{ old('voucher_number') }}"
                 placeholder="Ex: COMP-2024-001"
                 class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Aprovado Por</label>
          <input type="text" name="approved_by"
                 value="{{ old('approved_by') }}"
                 placeholder="Nome do responsável"
                 class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>

      {{-- Upload Comprovativo --}}
      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Comprovativo de Transferência</label>
        <input type="file" name="voucher_file" accept=".jpg,.jpeg,.png,.pdf"
               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                      focus:ring-2 focus:ring-blue-500 focus:border-transparent
                      file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0
                      file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600
                      hover:file:bg-blue-100">
        <p class="text-xs text-slate-400 mt-1">Formatos aceites: JPG, PNG, PDF. Máx: 5MB.</p>
        @error('voucher_file')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Descrição</label>
        <textarea name="description" rows="2"
                  placeholder="Descrição da movimentação financeira"
                  class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm
                         focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none">{{ old('description') }}</textarea>
      </div>

      <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('balances.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Registar Saldo</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function balanceForm(initialPurchases, previousBalance) {
  return {
    initialBalance: previousBalance,
    transferred: 0,
    company_id: '{{ session('selected_company_id') }}',
    purchases: initialPurchases,
    finalBalance: previousBalance - initialPurchases,

    init() {
      this.fetchPurchases();
      this.computeFinal();
    },

    computeFinal() {
      this.finalBalance = this.initialBalance + this.transferred - this.purchases;
    },

    async fetchPurchases(date) {
      const targetDate = date || document.getElementsByName('date')[0].value;
      if (!targetDate) return;

      try {
        const url = new URL('{{ route('balances.purchases-for-date') }}', window.location.origin);
        url.searchParams.append('date', targetDate);
        if (this.company_id) {
          url.searchParams.append('company_id', this.company_id);
        }

        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();

        this.purchases = data.total_purchases;
        if (data.previous_balance !== undefined) {
          this.initialBalance = data.previous_balance;
        }
        this.computeFinal();
      } catch(e) {
        console.error('Erro ao buscar compras:', e);
      }
    }
  }
}
</script>
@endpush
@endsection
