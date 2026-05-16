@extends('layouts.app')
@section('title', 'Editar Rendimento')
@section('header', 'Gestão de Rendimentos')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 pb-10">

    <div class="nx-card p-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('production.yields.index') }}" class="nx-btn-icon">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <h1 class="nx-h1 !text-xl">Editar Rendimento</h1>
                <p class="nx-p-subtle">{{ $yield->product_name }} → {{ $yield->product_name_dosed }}</p>
            </div>
        </div>
    </div>

    <div class="nx-card">
        <div class="nx-card-header">
            <h2 class="nx-h2 !text-base">Dados do Rendimento</h2>
        </div>
        <div class="nx-card-body">
            <form action="{{ route('production.yields.update', $yield->id) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')

                {{-- Nome da matéria-prima — read-only (chave do unique constraint) --}}
                <div>
                    <label class="nx-label">Nome da Matéria-Prima</label>
                    <input type="text" class="nx-input opacity-60 cursor-not-allowed"
                           value="{{ $yield->product_name }}" disabled>
                    <p class="text-[10px] mt-1" style="color: var(--fg-subtle)">
                        O nome da matéria-prima não pode ser alterado (é a chave de integração com o economato).
                    </p>
                </div>

                <div>
                    <label class="nx-label">Nome da Dose/Produto Final *</label>
                    <input type="text" name="product_name_dosed" class="nx-input"
                           value="{{ old('product_name_dosed', $yield->product_name_dosed) }}" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="nx-label">Categoria *</label>
                        <select name="category" class="nx-input" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $yield->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="nx-label">Família</label>
                        <input type="text" name="family" class="nx-input"
                               value="{{ old('family', $yield->family) }}">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="nx-label">Rendimento (%) *</label>
                        <input type="number" name="yield_percentage" id="fieldYield"
                               class="nx-input"
                               value="{{ old('yield_percentage', $yield->yield_percentage) }}"
                               step="0.01" min="1" max="100" required>
                    </div>
                    <div>
                        <label class="nx-label">Porção por Dose (g)</label>
                        <input type="number" name="portion_grams" id="fieldPortion"
                               class="nx-input"
                               value="{{ old('portion_grams', $yield->portion_grams) }}"
                               step="1" min="0">
                    </div>
                    <div>
                        <label class="nx-label">Desperdício Extra (%)</label>
                        <input type="number" name="waste_percentage"
                               class="nx-input"
                               value="{{ old('waste_percentage', $yield->waste_percentage) }}"
                               step="0.01" min="0" max="100">
                    </div>
                </div>

                {{-- Preview --}}
                <div class="rounded-2xl border p-4" style="background-color: var(--bg-muted); border-color: var(--border)">
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color: var(--fg-muted)">
                        Exemplo (por 10 kg brutos)
                    </p>
                    <div class="grid grid-cols-3 gap-3 text-sm">
                        <div>
                            <p style="color: var(--fg-muted)">Peso Líquido</p>
                            <p id="calcNetKg" class="font-bold text-emerald-500">—</p>
                        </div>
                        <div>
                            <p style="color: var(--fg-muted)">Doses</p>
                            <p id="calcUnits" class="font-bold" style="color: var(--fg-base)">—</p>
                        </div>
                        <div>
                            <p style="color: var(--fg-muted)">Desperdício</p>
                            <p id="calcWaste" class="font-bold text-rose-500">—</p>
                        </div>
                    </div>
                </div>

                @if($yield->is_custom)
                    <div class="nx-alert" style="background-color: var(--info-subtle); border-color: var(--info); color: var(--info)">
                        <i data-lucide="info" class="w-4 h-4"></i>
                        Este rendimento foi personalizado em relação ao valor padrão do sistema.
                    </div>
                @endif

                <div class="flex gap-3 pt-2">
                    <a href="{{ route('production.yields.index') }}" class="nx-btn nx-btn-secondary flex-1 justify-center">
                        Cancelar
                    </a>
                    <button type="submit" class="nx-btn nx-btn-primary flex-1 justify-center">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateCalc() {
    const yieldPct = parseFloat(document.getElementById('fieldYield').value) || 0;
    const portion  = parseFloat(document.getElementById('fieldPortion').value) || 0;
    const rawKg    = 10;
    const netKg    = rawKg * (yieldPct / 100);
    const units    = portion > 0 ? Math.floor((netKg * 1000) / portion) : '—';
    const wasteKg  = rawKg - netKg;

    document.getElementById('calcNetKg').textContent  = netKg.toFixed(3) + ' kg';
    document.getElementById('calcUnits').textContent  = portion > 0 ? units + ' doses' : 'Por Peso';
    document.getElementById('calcWaste').textContent  = wasteKg.toFixed(3) + ' kg';
}

document.getElementById('fieldYield')?.addEventListener('input', updateCalc);
document.getElementById('fieldPortion')?.addEventListener('input', updateCalc);
updateCalc();
</script>
@endsection
