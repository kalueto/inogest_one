@extends('layouts.app')
@section('title', 'Central de Dosagem')
@section('header', 'Central de Dosagem')

@section('content')
<div class="space-y-6 pb-10">

    {{-- Header --}}
    <div class="nx-card p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center bg-orange-500/10">
                        <i data-lucide="scale" class="w-5 h-5 text-orange-500"></i>
                    </div>
                    <div>
                        <h1 class="nx-h1 !text-xl">Central de Dosagem</h1>
                        <p class="nx-p-subtle">Transforme matéria-prima (KG) em doses prontas (UN)</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('production.yields.index') }}" class="nx-btn nx-btn-secondary">
                    <i data-lucide="settings" class="w-4 h-4"></i>
                    Gerir Rendimentos
                </a>
                <a href="{{ route('production.map.index') }}" class="nx-btn nx-btn-secondary">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i>
                    Mapa de Produção
                </a>
            </div>
        </div>
    </div>

    {{-- Alertas --}}
    @if(session('success'))
        <div class="nx-alert nx-alert-success">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="nx-alert nx-alert-danger">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[2fr_3fr]">

        {{-- ═══ FORMULÁRIO DE DOSAGEM ═══ --}}
        <div class="nx-card">
            <div class="nx-card-header">
                <h2 class="nx-h2 !text-base flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-orange-500"></i>
                    Nova Dosagem
                </h2>
            </div>
            <div class="nx-card-body space-y-4">
                <form action="{{ route('production.dosing.store') }}" method="POST" id="dosingForm">
                    @csrf

                    {{-- Produto --}}
                    <div>
                        <label class="nx-label">Produto a Dosar *</label>
                        <select name="product_yield_id" id="productSelect"
                                class="nx-input" required
                                onchange="fetchPreview()">
                            <option value="">— Selecione o produto —</option>
                            @foreach($products->groupBy('category') as $category => $group)
                                <optgroup label="{{ ucfirst($category) }}">
                                    @foreach($group as $product)
                                        <option value="{{ $product->id }}"
                                                data-yield="{{ $product->yield_percentage }}"
                                                data-portion="{{ $product->portion_grams }}"
                                                data-stock="{{ $product->available_stock_kg }}"
                                                data-dosed="{{ $product->dosed_stock_units }}">
                                            {{ $product->product_name }}
                                            → {{ $product->product_name_dosed }}
                                            (Rend. {{ $product->yield_percentage }}%)
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    {{-- Stock disponível --}}
                    <div id="stockInfo" class="hidden rounded-2xl border p-4 space-y-2"
                         style="background-color: var(--bg-muted); border-color: var(--border);">
                        <div class="flex justify-between text-xs font-bold uppercase tracking-widest" style="color: var(--fg-muted)">
                            <span>Stock Matéria-Prima</span>
                            <span id="stockKg" class="text-emerald-500">0.000 kg</span>
                        </div>
                        <div class="flex justify-between text-xs font-bold uppercase tracking-widest" style="color: var(--fg-muted)">
                            <span>Doses Prontas em Stock</span>
                            <span id="stockDosed" class="text-blue-500">0 un</span>
                        </div>
                    </div>

                    {{-- Quantidade Bruta --}}
                    <div>
                        <label class="nx-label">Quantidade Bruta (KG) *</label>
                        <input type="number" name="raw_quantity_kg" id="rawQty"
                               class="nx-input" step="0.001" min="0.001"
                               placeholder="Ex: 25.000" required
                               oninput="fetchPreview()">
                    </div>

                    {{-- Preview calculado --}}
                    <div id="previewBox" class="hidden rounded-2xl border p-4 space-y-3"
                         style="background-color: var(--accent-subtle); border-color: var(--accent);">
                        <p class="text-xs font-bold uppercase tracking-widest" style="color: var(--accent)">
                            Cálculo Automático (Rendimento Padrão)
                        </p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px]" style="color: var(--fg-muted)">Doses Esperadas</p>
                                <p id="previewUnits" class="text-xl font-black" style="color: var(--accent)">—</p>
                            </div>
                            <div>
                                <p class="text-[10px]" style="color: var(--fg-muted)">Peso Líquido</p>
                                <p id="previewNetKg" class="text-xl font-black" style="color: var(--fg-base)">—</p>
                            </div>
                            <div>
                                <p class="text-[10px]" style="color: var(--fg-muted)">Desperdício Previsto</p>
                                <p id="previewWaste" class="text-xl font-black text-amber-500">—</p>
                            </div>
                            <div>
                                <p class="text-[10px]" style="color: var(--fg-muted)">Custo por Dose</p>
                                <p id="previewCostUnit" class="text-xl font-black text-emerald-500">—</p>
                            </div>
                        </div>
                    </div>

                    {{-- Ajuste Manual (opcional) --}}
                    <details class="rounded-2xl border p-4" style="border-color: var(--border)">
                        <summary class="text-sm font-bold cursor-pointer" style="color: var(--fg-muted)">
                            Ajuste Manual (se diferente do calculado)
                        </summary>
                        <div class="mt-4 space-y-3">
                            <div>
                                <label class="nx-label">Doses Realmente Obtidas (UN)</label>
                                <input type="number" name="dosed_quantity_units" class="nx-input"
                                       step="1" min="0" placeholder="Preencher apenas se diferente">
                            </div>
                            <div>
                                <label class="nx-label">Peso Líquido Real (KG)</label>
                                <input type="number" name="dosed_quantity_kg" class="nx-input"
                                       step="0.001" min="0" placeholder="Preencher apenas se diferente">
                            </div>
                        </div>
                    </details>

                    {{-- Área de Destino --}}
                    <div>
                        <label class="nx-label">Área de Destino</label>
                        <select name="operational_area_id" class="nx-input">
                            <option value="">— Sem área específica —</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" @selected(isset($currentOperationalArea) && $currentOperationalArea && $currentOperationalArea->id === $area->id)>
                                    {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Observações --}}
                    <div>
                        <label class="nx-label">Observações</label>
                        <textarea name="notes" class="nx-input" rows="2"
                                  placeholder="Opcional — turno, lote fornecedor, etc."></textarea>
                    </div>

                    <button type="submit" class="nx-btn nx-btn-primary w-full !py-3">
                        <i data-lucide="scale" class="w-5 h-5"></i>
                        Processar Dosagem
                    </button>
                </form>
            </div>
        </div>

        {{-- ═══ HISTÓRICO DE LOTES ═══ --}}
        <div class="nx-card">
            <div class="nx-card-header flex items-center justify-between">
                <h2 class="nx-h2 !text-base flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-slate-400"></i>
                    Histórico de Dosagens
                </h2>
                <span class="nx-badge nx-badge-muted">Últimos 15 lotes</span>
            </div>
            <div class="p-4">
                @forelse($recentBatches as $batch)
                    <div class="mb-3 p-4 rounded-2xl border hover:shadow-sm transition-all"
                         style="background-color: var(--bg-muted); border-color: var(--border);">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-sm" style="color: var(--fg-base)">
                                        {{ $batch->batch_number }}
                                    </span>
                                    <span class="nx-badge nx-badge-success !text-[10px]">
                                        {{ number_format($batch->dosed_quantity_units, 0) }} doses
                                    </span>
                                </div>
                                <p class="text-xs truncate" style="color: var(--fg-muted)">
                                    {{ $batch->productYield?->product_name }} → {{ $batch->productYield?->product_name_dosed }}
                                </p>
                                <p class="text-[10px] mt-1" style="color: var(--fg-subtle)">
                                    {{ $batch->processed_at?->format('d/m/Y H:i') ?? $batch->created_at->format('d/m/Y H:i') }}
                                    @if($batch->processedBy)
                                        — {{ $batch->processedBy->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="grid grid-cols-3 gap-2 text-[10px] font-bold uppercase">
                                    <div>
                                        <p style="color: var(--fg-muted)">Entrada</p>
                                        <p style="color: var(--fg-base)">{{ number_format($batch->raw_quantity_kg, 2) }} kg</p>
                                    </div>
                                    <div>
                                        <p style="color: var(--fg-muted)">Saída</p>
                                        <p style="color: var(--fg-base)">{{ number_format($batch->dosed_quantity_kg, 2) }} kg</p>
                                    </div>
                                    <div>
                                        <p style="color: var(--fg-muted)">Rend.</p>
                                        <p class="{{ $batch->actual_yield >= 65 ? 'text-emerald-500' : 'text-amber-500' }}">
                                            {{ number_format($batch->actual_yield, 1) }}%
                                        </p>
                                    </div>
                                </div>
                                @if($batch->waste_kg > 0)
                                    <p class="text-[10px] text-rose-500 mt-1">
                                        ↳ {{ number_format($batch->waste_kg, 3) }} kg perdidos
                                    </p>
                                @endif
                            </div>
                        </div>
                        @if($batch->cost_per_unit > 0)
                            <div class="mt-2 pt-2 border-t flex justify-between text-[10px]"
                                 style="border-color: var(--border); color: var(--fg-muted)">
                                <span>Custo/Dose: <strong style="color: var(--fg-base)">{{ number_format($batch->cost_per_unit, 2) }} Kz</strong></span>
                                <span>Custo Total: <strong class="text-amber-500">{{ number_format($batch->total_cost, 2) }} Kz</strong></span>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 rounded-3xl bg-orange-500/10 flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="scale" class="w-8 h-8 text-orange-500 opacity-50"></i>
                        </div>
                        <p class="font-semibold" style="color: var(--fg-muted)">Nenhuma dosagem registada</p>
                        <p class="text-sm mt-1" style="color: var(--fg-subtle)">Use o formulário ao lado para iniciar.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══ STOCK DE DOSES PRONTAS (por produto) ═══ --}}
    <div class="nx-card">
        <div class="nx-card-header">
            <h2 class="nx-h2 !text-base flex items-center gap-2">
                <i data-lucide="package-check" class="w-5 h-5 text-blue-500"></i>
                Stock de Doses Prontas
            </h2>
        </div>
        <div class="nx-card-body">
            <div class="nx-table-wrapper">
                <table class="nx-table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Porção</th>
                            <th>Stock Matéria-Prima</th>
                            <th>Doses Prontas</th>
                            <th>Rendimento Padrão</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                            <tr>
                                <td>
                                    <p class="font-semibold">{{ $p->product_name }}</p>
                                    <p class="text-xs" style="color: var(--fg-muted)">→ {{ $p->product_name_dosed }}</p>
                                </td>
                                <td>
                                    <span class="nx-badge nx-badge-muted">{{ ucfirst($p->category) }}</span>
                                </td>
                                <td>{{ $p->portion_grams > 0 ? number_format($p->portion_grams, 0) . ' g' : '—' }}</td>
                                <td>
                                    <span class="{{ $p->available_stock_kg > 0 ? 'text-emerald-500' : 'text-rose-500' }} font-bold">
                                        {{ number_format($p->available_stock_kg, 3) }} kg
                                    </span>
                                </td>
                                <td>
                                    <span class="{{ $p->dosed_stock_units > 0 ? 'text-blue-500' : 'text-slate-400' }} font-bold">
                                        {{ number_format($p->dosed_stock_units, 0) }} un
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-20 rounded-full overflow-hidden" style="background-color: var(--bg-muted)">
                                            <div class="h-full rounded-full {{ $p->yield_percentage >= 80 ? 'bg-emerald-500' : ($p->yield_percentage >= 60 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                                 style="width: {{ $p->yield_percentage . '%' }}">
                                            </div>
                                        </div>
                                        <span class="text-sm font-bold">{{ $p->yield_percentage }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
let previewTimeout = null;

function fetchPreview() {
    const productId = document.getElementById('productSelect').value;
    const rawQty    = document.getElementById('rawQty').value;

    // Actualizar info do stock
    const sel    = document.getElementById('productSelect');
    const opt    = sel.options[sel.selectedIndex];
    const stockInfo = document.getElementById('stockInfo');

    if (productId) {
        stockInfo.classList.remove('hidden');
        document.getElementById('stockKg').textContent    = parseFloat(opt.dataset.stock || 0).toFixed(3) + ' kg';
        document.getElementById('stockDosed').textContent = parseInt(opt.dataset.dosed || 0) + ' un';
    } else {
        stockInfo.classList.add('hidden');
    }

    if (!productId || !rawQty || parseFloat(rawQty) <= 0) {
        document.getElementById('previewBox').classList.add('hidden');
        return;
    }

    clearTimeout(previewTimeout);
    previewTimeout = setTimeout(() => {
        fetch(`{{ route('production.dosing.api.preview') }}?product_yield_id=${productId}&raw_quantity_kg=${rawQty}`)
            .then(r => r.json())
            .then(data => {
                document.getElementById('previewBox').classList.remove('hidden');
                document.getElementById('previewUnits').textContent    = data.expected_units + ' un';
                document.getElementById('previewNetKg').textContent    = data.expected_net_kg.toFixed(3) + ' kg';
                document.getElementById('previewWaste').textContent    = data.waste_kg.toFixed(3) + ' kg';
                document.getElementById('previewCostUnit').textContent = data.cost_per_unit > 0
                    ? data.cost_per_unit.toFixed(2) + ' Kz'
                    : 'Sem custo';
            })
            .catch(() => {
                // Calcular localmente como fallback
                const yieldPct   = parseFloat(opt.dataset.yield || 65) / 100;
                const portion    = parseFloat(opt.dataset.portion || 250);
                const netKg      = parseFloat(rawQty) * yieldPct;
                const units      = portion > 0 ? Math.floor((netKg * 1000) / portion) : 0;
                const wasteKg    = parseFloat(rawQty) - netKg;

                document.getElementById('previewBox').classList.remove('hidden');
                document.getElementById('previewUnits').textContent    = units + ' un';
                document.getElementById('previewNetKg').textContent    = netKg.toFixed(3) + ' kg';
                document.getElementById('previewWaste').textContent    = wasteKg.toFixed(3) + ' kg';
                document.getElementById('previewCostUnit').textContent = 'Calcular após guardar';
            });
    }, 400);
}
</script>
@endsection
