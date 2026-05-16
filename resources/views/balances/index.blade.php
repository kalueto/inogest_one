@extends('layouts.app')
@section('title', 'Controlo de Saldos')

@section('content')
    <div class="space-y-10" x-data="balanceDashboard()">

        {{-- Cabeçalho --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Controlo de Saldos</h1>
                <p class="text-slate-500 font-medium mt-1">Gestão financeira e controlo de gastos</p>
            </div>
            <div class="flex items-center gap-3">
                <x-button variant="outline" size="sm" rounded="xl"
                    href="{{ route('balances.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </x-slot:icon>
                    PDF
                </x-button>

                <x-button variant="outline" size="sm" rounded="xl"
                    href="{{ route('balances.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </x-slot:icon>
                    Excel
                </x-button>

                @if (in_array(auth()->user()->role, ['admin', 'gestor', 'super_admin']))
                    <x-button variant="primary" size="md" rounded="xl"
                        x-on:click="$dispatch('open-modal', { name: 'new-balance-record' })">
                        <x-slot:icon>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                            </svg>
                        </x-slot:icon>
                        Novo Registo
                    </x-button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-kpi-card title="Saldo inicial" value="{{ number_format($periodInitialBalance, 2, ',', '.') }} KZ" color="blue">
                <x-slot:icon>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card title="Total Transferido" value="{{ number_format($totals['total_transferred'], 2, ',', '.') }} KZ"
                color="green">
                <x-slot:icon>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card title="Total Compras" value="{{ number_format($totals['total_purchases'], 2, ',', '.') }} KZ"
                color="red">
                <x-slot:icon>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card title="Saldo Final" value="{{ number_format($periodFinalBalance, 2, ',', '.') }} KZ"
                :color="$periodFinalBalance >= 0 ? 'purple' : 'orange'">
                <x-slot:icon>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M12 7h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>
        </div>

        {{-- Filtros e Tabela --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div
                class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <h2 class="text-xl font-medium text-slate-900 tracking-tight">Histórico de Saldos</h2>

                <form method="GET" action="{{ route('balances.index') }}" class="flex items-center gap-3">
                    <div class="flex items-center bg-white border border-slate-200 rounded-xl px-3 py-1.5 shadow-sm">
                        <span class="text-xs font-medium text-slate-400 uppercase mr-2">De</span>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="text-sm font-semibold text-slate-700 border-none p-0 focus:ring-0">
                        <span class="mx-3 text-slate-300">|</span>
                        <span class="text-xs font-medium text-slate-400 uppercase mr-2">Até</span>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="text-sm font-semibold text-slate-700 border-none p-0 focus:ring-0">
                    </div>
                    <x-button type="submit" variant="secondary" size="sm" rounded="xl">Filtrar</x-button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="text-left py-4 px-8 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Data</th>
                            <th class="text-right py-4 px-4 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Saldo Inicial</th>
                            <th class="text-right py-4 px-4 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Transferido</th>
                            <th class="text-right py-4 px-4 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Compras</th>
                            <th class="text-right py-4 px-4 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Saldo Final</th>
                            <th class="text-left py-4 px-4 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Comprovativo</th>
                            <th class="text-center py-4 px-8 text-xs font-medium text-slate-400 uppercase tracking-wider">
                                Acções</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($balances as $balance)
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="py-4 px-8 font-medium text-slate-700">{{ $balance->date->format('d/m/Y') }}</td>
                                <td class="py-4 px-4 text-right text-slate-500 font-medium">
                                    {{ number_format($balance->initial_balance, 2, ',', '.') }}</td>
                                <td class="py-4 px-4 text-right text-green-600 font-medium">
                                    +{{ number_format($balance->transferred_amount, 2, ',', '.') }}</td>
                                <td class="py-4 px-4 text-right text-red-600 font-medium">
                                    -{{ number_format($balance->total_purchases, 2, ',', '.') }}</td>
                                <td class="py-4 px-4 text-right">
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-medium">
                                        {{ number_format($balance->final_balance, 2, ',', '.') }} KZ
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    @if ($balance->voucher_file)
                                        <a href="{{ Storage::url($balance->voucher_file) }}" target="_blank"
                                            class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                            </svg>
                                            {{ $balance->voucher_number ?? 'Ver Doc' }}
                                        </a>
                                    @else
                                        <span class="text-slate-400 italic">N/A</span>
                                    @endif
                                </td>
                                <td class="py-4 px-8">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('balances.edit', $balance) }}"
                                            class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('balances.destroy', $balance) }}" method="POST"
                                            onsubmit="return confirm('Confirmar eliminação deste registo?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-16 h-16 mb-4 opacity-20" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 008.586 13H6" />
                                        </svg>
                                        <p class="text-lg font-medium">Nenhum registo encontrado</p>
                                        <p class="text-sm">Experimente ajustar os filtros de data.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal de Novo Registo --}}
        <x-modal name="new-balance-record" title="Novo Registo de Saldo">
            <form method="POST" action="{{ route('balances.store') }}" enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                @if(!empty($companies))
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 uppercase tracking-wide">Empresa (Super Admin)</label>
                    <select name="company_id" required 
                            x-model="form.company_id"
                            @change="updateDate()"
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input name="date" type="date" label="Data do Registo" required value="{{ date('Y-m-d') }}"
                        x-on:change="updateDate($event.target.value)" />

                    <x-input name="initial_balance" type="number" step="0.01" label="Saldo Inicial (KZ)" required
                        x-model.number="form.initial_balance" x-on:input="calculateFinal()" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input name="transferred_amount" type="number" step="0.01" label="Valor Transferido (KZ)"
                        required x-model.number="form.transferred" x-on:input="calculateFinal()" />

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700 uppercase tracking-wide">Total de Compras
                            (KZ)</label>
                        <div class="relative">
                            <input type="number" readonly x-model="form.purchases"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 py-2.5 font-medium cursor-not-allowed">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"
                                x-show="loadingPurchases">
                                <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-blue-600 rounded-3xl p-6 text-white shadow-lg shadow-blue-200 overflow-hidden relative group">
                    <div class="relative z-10">
                        <p class="text-xs font-medium uppercase tracking-widest opacity-80 mb-1">Saldo Final Calculado</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-medium tracking-tight"
                                x-text="formatCurrency(form.final_balance)"></span>
                            <span class="text-sm font-medium opacity-80">KZ</span>
                        </div>
                    </div>
                    <div
                        class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-input name="voucher_number" label="Nº Comprovativo" placeholder="Ex: MCX-998877" />
                    <x-input name="approved_by" label="Aprovado Por" placeholder="Nome do Responsável" />
                </div>

                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-slate-700 uppercase tracking-wide">Comprovativo
                        (Upload)</label>
                    <input type="file" name="voucher_file"
                        class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                </div>

                <x-textarea name="description" label="Descrição / Notas" rows="2"
                    placeholder="Informações adicionais sobre este registo..." />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <x-button type="button" variant="ghost" x-on:click="$dispatch('close-modal')">Cancelar</x-button>
                    <x-button type="submit" variant="primary" rounded="xl">Registar Saldo</x-button>
                </div>
            </form>
        </x-modal>
    </div>

    @push('scripts')
        <script>
            function balanceDashboard() {
                return {
                    loadingPurchases: false,
                    form: {
                        initial_balance: {{ $currentBalance }},
                        transferred: 0,
                        company_id: '{{ session('selected_company_id') }}',
                        purchases: {{ \App\Models\Balance::calculatePurchasesForDate($companyId, date('Y-m-d')) }},
                        final_balance: 0
                    },

                    init() {
                        this.updateDate();
                        this.calculateFinal();
                    },

                    calculateFinal() {
                        this.form.final_balance = (this.form.initial_balance + this.form.transferred) - this.form.purchases;
                    },

                    async updateDate(date) {
                        const targetDate = date || document.getElementsByName('date')[0].value;
                        if (!targetDate) return;

                        this.loadingPurchases = true;
                        try {
                            const url = new URL('{{ route('balances.purchases-for-date') }}', window.location.origin);
                            url.searchParams.append('date', targetDate);
                            if (this.form.company_id) {
                                url.searchParams.append('company_id', this.form.company_id);
                            }

                            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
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
