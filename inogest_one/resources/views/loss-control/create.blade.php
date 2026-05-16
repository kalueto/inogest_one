@extends('layouts.app')
@section('title', 'Lançar Nova Perda')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  {{-- Cabeçalho --}}
  <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex items-center justify-between">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-red-600">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <div>
        <h1 class="text-xl font-bold text-slate-800">Lançamento de Nova Perda</h1>
        <p class="text-sm text-slate-500">Registe os produtos e a quantidade que saíram do inventário.</p>
      </div>
    </div>
    <a href="{{ route('loss-control.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-xl transition-colors">
      Voltar
    </a>
  </div>

  @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-sm">
      <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Formulário --}}
  <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <form method="POST" action="{{ route('loss-control.store') }}" class="p-6 md:p-8 space-y-6" id="lossForm">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Data -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Data do Evento <span class="text-red-500">*</span></label>
          <input type="date" name="date_occurrence" value="{{ date('Y-m-d') }}" required
                 class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all outline-none">
        </div>

        <!-- Motivo -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Motivo da Perda <span class="text-red-500">*</span></label>
          <select name="reason" required
                  class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all outline-none bg-white">
            <option value="">Selecione o motivo...</option>
            <option value="Estrago" {{ old('reason') == 'Estrago' ? 'selected' : '' }}>Estrago (Quebra, Danos)</option>
            <option value="Validade" {{ old('reason') == 'Validade' ? 'selected' : '' }}>Validade Expirada</option>
            <option value="Roubo/Furto" {{ old('reason') == 'Roubo/Furto' ? 'selected' : '' }}>Roubo / Furto</option>
            <option value="Qualidade" {{ old('reason') == 'Qualidade' ? 'selected' : '' }}>Baixa Qualidade (Rejeição)</option>
            <option value="Outro" {{ old('reason') == 'Outro' ? 'selected' : '' }}>Outro</option>
          </select>
        </div>

        <!-- Produto -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Produto <span class="text-red-500">*</span></label>
          <select name="product_id" id="product_id" required
                  class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all outline-none bg-white">
            <option value="" data-stock="0" data-cost="0">Selecione um produto</option>
            @foreach($products as $product)
              <option value="{{ $product->id }}" 
                      data-stock="{{ $product->current_stock }}"
                      data-cost="{{ $product->cost_price ?? 0 }}"
                      {{ old('product_id') == $product->id ? 'selected' : '' }}>
                {{ $product->name }} (Disp: {{ number_format($product->current_stock, 2, ',', '.') }})
              </option>
            @endforeach
          </select>
          <p class="text-xs text-slate-500 mt-1.5 ml-1">Apenas são listados produtos com stock disponível.</p>
        </div>

        <!-- Quantidade -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Quantidade Perdida <span class="text-red-500">*</span></label>
          <input type="number" name="quantity" id="quantity" step="0.01" min="0.01" value="{{ old('quantity') }}" required placeholder="0.00"
                 class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-800 font-bold focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all outline-none">
          <p class="text-xs text-red-500 mt-1.5 ml-1 hidden" id="qtyError">A quantidade não pode exceder o stock disponível.</p>
        </div>

        <!-- Resumo Financeiro Estimado -->
        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 flex flex-col justify-center h-full">
          <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Valor Estimado da Perda</p>
          <p class="text-2xl font-black text-red-600" id="calculatedValue">0,00 <span class="text-sm font-semibold text-red-400">KZ</span></p>
        </div>

        <!-- Observações -->
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Observações Adicionais</label>
          <textarea name="notes" rows="3" placeholder="Detalhes adicionais sobre a perda (ex: nome do funcionário, lote específico...)"
                    class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-red-500/10 focus:border-red-500 transition-all outline-none">{{ old('notes') }}</textarea>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
        <a href="{{ route('loss-control.index') }}" class="px-6 py-3 text-sm font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
          Cancelar
        </a>
        <button type="submit" id="submitBtn" class="px-8 py-3 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm hover:shadow-md transition-all">
          Lançar Perda e Abater Stock
        </button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const calculatedValue = document.getElementById('calculatedValue');
    const qtyError = document.getElementById('qtyError');
    const submitBtn = document.getElementById('submitBtn');

    function calculateLoss() {
      const selectedOption = productSelect.options[productSelect.selectedIndex];
      const stock = parseFloat(selectedOption.getAttribute('data-stock')) || 0;
      const cost = parseFloat(selectedOption.getAttribute('data-cost')) || 0;
      const quantity = parseFloat(quantityInput.value) || 0;

      // Update Value
      const total = quantity * cost;
      calculatedValue.innerHTML = total.toLocaleString('pt-PT', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' <span class="text-sm font-semibold text-red-400">KZ</span>';

      // Validation
      if (quantity > stock) {
        qtyError.classList.remove('hidden');
        quantityInput.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
      } else {
        qtyError.classList.add('hidden');
        quantityInput.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      }
    }

    productSelect.addEventListener('change', calculateLoss);
    quantityInput.addEventListener('input', calculateLoss);
    
    // Calcular no onload caso existam old inputs
    calculateLoss();
  });
</script>
@endpush
@endsection
