@extends('layouts.app')
@section('title', 'Editar Registo de Saldo')

@section('content')
<div class="max-w-3xl mx-auto space-y-10" x-data="balanceEditForm()">

    <div>
        <x-button variant="ghost" size="sm" rounded="xl" href="{{ route('balances.index') }}">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </x-slot:icon>
            Voltar ao Controlo de Saldos
        </x-button>
        <h1 class="text-4xl font-medium text-slate-900 tracking-tight mt-4">Editar Registo</h1>
        <p class="text-slate-500 font-medium">Actualize os dados do registo seleccionado</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-8">
        <form method="POST" action="{{ route('balances.update', $balance) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input 
                    name="date" 
                    type="date" 
                    label="Data do Registo" 
                    required 
                    value="{{ old('date', $balance->date->format('Y-m-d')) }}"
                    x-on:change="updateDate($event.target.value)"
                />
                
                <x-input 
                    name="initial_balance" 
                    type="number" 
                    step="0.01" 
                    label="Saldo Inicial (KZ)" 
                    required 
                    x-model.number="form.initial_balance"
                    x-on:input="calculateFinal()"
                />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input 
                    name="transferred_amount" 
                    type="number" 
                    step="0.01" 
                    label="Valor Transferido (KZ)" 
                    required 
                    x-model.number="form.transferred"
                    x-on:input="calculateFinal()"
                />

                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-slate-700 uppercase tracking-wide">Total de Compras (KZ)</label>
                    <div class="relative">
                        <input type="number" readonly x-model="form.purchases" 
                               class="block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 py-2.5 font-medium cursor-not-allowed">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none" x-show="loadingPurchases">
                            <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue-600 rounded-3xl p-6 text-white shadow-lg shadow-blue-200 overflow-hidden relative group">
                <div class="relative z-10">
                    <p class="text-xs font-medium uppercase tracking-widest opacity-80 mb-1">Saldo Final Calculado</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-medium tracking-tight" x-text="formatCurrency(form.final_balance)"></span>
                        <span class="text-sm font-medium opacity-80">KZ</span>
                    </div>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input name="voucher_number" label="Nº Comprovativo" placeholder="Ex: MCX-998877" value="{{ old('voucher_number', $balance->voucher_number) }}" />
                <x-input name="approved_by" label="Aprovado Por" placeholder="Nome do Responsável" value="{{ old('approved_by', $balance->approved_by) }}" />
            </div>

            <div class="space-y-3">
                <label class="block text-sm font-medium text-slate-700 uppercase tracking-wide">Comprovativo</label>
                @if($balance->voucher_file)
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 mb-3">
                        <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-700">Documento Actual</p>
                            <a href="{{ Storage::url($balance->voucher_file) }}" target="_blank" class="text-xs text-blue-600 hover:underline">Ver ficheiro</a>
                        </div>
                    </div>
                @endif
                <input type="file" name="voucher_file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                <p class="text-xs text-slate-400">Seleccione um novo ficheiro apenas se desejar substituir o actual.</p>
            </div>

            <x-textarea name="description" label="Descrição / Notas" rows="3" placeholder="Informações adicionais..." value="{{ old('description', $balance->description) }}" />

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <x-button type="button" variant="ghost" href="{{ route('balances.index') }}">Cancelar</x-button>
                <x-button type="submit" variant="primary" rounded="xl">Guardar Alterações</x-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function balanceEditForm() {
    return {
        loadingPurchases: false,
        form: {
            initial_balance: {{ $balance->initial_balance }},
            transferred: {{ $balance->transferred_amount }},
            purchases: {{ $balance->total_purchases }},
            final_balance: {{ $balance->final_balance }}
        },

        init() {
            this.calculateFinal();
        },

        calculateFinal() {
            this.form.final_balance = (this.form.initial_balance + this.form.transferred) - this.form.purchases;
        },

        async updateDate(date) {
            if (!date) return;
            
            this.loadingPurchases = true;
            try {
                const response = await fetch(`{{ route('balances.purchases-for-date') }}?date=${date}`);
                const data = await response.json();
                
                this.form.purchases = data.total_purchases;
                if (data.previous_balance !== undefined) {
                    this.form.initial_balance = data.previous_balance;
                }
                
                this.calculateFinal();
            } catch (error) {
                console.error("Erro ao procurar compras:", error);
            } finally {
                this.loadingPurchases = false;
            }
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('pt-AO', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
        }
    }
}
</script>
@endpush

@endsection
