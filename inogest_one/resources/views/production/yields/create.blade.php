@extends('layouts.app')
@section('title', 'Novo Rendimento')
@section('header', 'Gestão de Rendimentos')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 pb-10">

    <div class="nx-card p-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('production.yields.index') }}" class="nx-btn-icon">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <h1 class="nx-h1 !text-xl">Novo Rendimento</h1>
                <p class="nx-p-subtle">Defina o rendimento para um novo produto</p>
            </div>
        </div>
    </div>

    {{-- Importar do Padrão do Sistema --}}
    @if(isset($baseProducts) && $baseProducts->isNotEmpty())
    <div class="nx-card">
        <div class="nx-card-header">
            <h2 class="nx-h2 !text-sm font-bold uppercase tracking-widest flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4 text-indigo-500"></i>
                Importar Valores Padrão (opcional)
            </h2>
        </div>
        <div class="nx-card-body">
            <div class="flex gap-3">
                <select id="baseSelect" class="nx-input" onchange="fillFromBase(this.value)">
                    <option value="">— Selecionar produto padrão para pré-preencher —</option>
                    @foreach($baseProducts as $cat => $group)
                        <optgroup label="{{ ucfirst($cat) }}">
                            @foreach($group as $base)
                                <option value="{{ $base->id }}"
                                        data-name="{{ $base->product_name }}"
                                        data-dosed="{{ $base->product_name_dosed }}"
                                        data-category="{{ $base->category }}"
                                        data-family="{{ $base->family }}"
                                        data-yield="{{ $base->default_yield }}"
                                        data-portion="{{ $base->default_portion_grams }}"
                                        data-waste="{{ $base->default_waste_percentage }}"
                                        data-baseid="{{ $base->id }}">
                                    {{ $base->product_name }} → {{ $base->product_name_dosed }}
                                    ({{ $base->default_yield }}%)
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    @endif

    {{-- Formulário --}}
    <div class="nx-card">
        <div class="nx-card-header">
            <h2 class="nx-h2 !text-base">Dados do Rendimento</h2>
        </div>
        <div class="nx-card-body">
            <form action="{{ route('production.yields.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="base_id" id="baseId">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="nx-label">Nome da Matéria-Prima *</label>
                        <input type="text" name="product_name" id="fieldName"
                               class="nx-input @error('product_name') border-red-500 @enderror"
                               value="{{ old('product_name') }}"
                               placeholder="Ex: Alcatra com osso" required>
                        @error('product_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="nx-label">Nome da Dose/Produto Final *</label>
                        <input type="text" name="product_name_dosed" id="fieldDosed"
                               class="nx-input @error('product_name_dosed') border-red-500 @enderror"
                               value="{{ old('product_name_dosed') }}"
                               placeholder="Ex: Bife de Alcatra" required>
                        @error('product_name_dosed')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="nx-label">Categoria *</label>
                        <select name="category" id="fieldCategory" class="nx-input" required>
                            <option value="">— Selecione —</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="nx-label">Família</label>
                        <input type="text" name="family" id="fieldFamily" class="nx-input"
                               value="{{ old('family') }}"
                               placeholder="Ex: carnes, aves, frutos_mar">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="nx-label">Rendimento (%) *</label>
                        <input type="number" name="yield_percentage" id="fieldYield"
                               class="nx-input @error('yield_percentage') border-red-500 @enderror"
                               value="{{ old('yield_percentage') }}"
                               step="0.01" min="1" max="100" required>
                        @error('yield_percentage')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="nx-label">Porção por Dose (g)</label>
                        <input type="number" name="portion_grams" id="fieldPortion"
                               class="nx-input"
                               value="{{ old('portion_grams', 0) }}"
                               step="1" min="0">
                        <p class="text-[10px] mt-1" style="color: var(--fg-subtle)">
                            0 = venda por kg
                        </p>
                    </div>
                    <div>
                        <label class="nx-label">Desperdício Extra (%)</label>
                        <input type="number" name="waste_percentage" id="fieldWaste"
                               class="nx-input"
                               value="{{ old('waste_percentage', 0) }}"
                               step="0.01" min="0" max="100">
                    </div>
                </div>

                {{-- Preview do cálculo --}}
                <div class="rounded-2xl border p-4" style="background-color: var(--bg-muted); border-color: var(--border)">
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color: var(--fg-muted)">
                        Exemplo de Cálculo (por 10 kg brutos)
                    </p>
                    <div class="grid grid-cols-3 gap-3 text-sm">
                        <div>
                            <p style="color: var(--fg-muted)">Peso Líquido</p>
                            <p id="calcNetKg" class="font-bold text-emerald-500">—</p>
                        </div>
                        <div>
                            <p style="color: var(--fg-muted)">Doses Obtidas</p>
                            <p id="calcUnits" class="font-bold" style="color: var(--fg-base)">—</p>
                        </div>
                        <div>
                            <p style="color: var(--fg-muted)">Desperdício</p>
                            <p id="calcWaste" class="font-bold text-rose-500">—</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <a href="{{ route('production.yields.index') }}" class="nx-btn nx-btn-secondary flex-1 justify-center">
                        Cancelar
                    </a>
                    <button type="submit" class="nx-btn nx-btn-primary flex-1 justify-center">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Guardar Rendimento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function fillFromBase(id) {
    if (!id) return;
    const sel = document.getElementById('baseSelect');
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('fieldName').value     = opt.dataset.name     || '';
    document.getElementById('fieldDosed').value    = opt.dataset.dosed    || '';
    document.getElementById('fieldFamily').value   = opt.dataset.family   || '';
    document.getElementById('fieldYield').value    = opt.dataset.yield    || '';
    document.getElementById('fieldPortion').value  = opt.dataset.portion  || '0';
    document.getElementById('fieldWaste').value    = opt.dataset.waste    || '0';
    document.getElementById('baseId').value        = opt.dataset.baseid   || '';

    // Selecionar categoria
    const catSel = document.getElementById('fieldCategory');
    for (let o of catSel.options) {
        if (o.value === opt.dataset.category) { o.selected = true; break; }
    }
    updateCalc();
}

function updateCalc() {
    const yieldPct  = parseFloat(document.getElementById('fieldYield').value) || 0;
    const portion   = parseFloat(document.getElementById('fieldPortion').value) || 0;
    const rawKg     = 10;
    const netKg     = rawKg * (yieldPct / 100);
    const units     = portion > 0 ? Math.floor((netKg * 1000) / portion) : '—';
    const wasteKg   = rawKg - netKg;

    document.getElementById('calcNetKg').textContent  = netKg.toFixed(3) + ' kg';
    document.getElementById('calcUnits').textContent  = portion > 0 ? units + ' doses' : 'Por Peso';
    document.getElementById('calcWaste').textContent  = wasteKg.toFixed(3) + ' kg';
}

document.getElementById('fieldYield')?.addEventListener('input', updateCalc);
document.getElementById('fieldPortion')?.addEventListener('input', updateCalc);
updateCalc();
</script>
@endsection
