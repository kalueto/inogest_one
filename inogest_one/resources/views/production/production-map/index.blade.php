@extends('layouts.app')
@section('title', 'Mapa de Produção')
@section('header', 'Mapa de Produção')

@section('content')
<div class="space-y-6 pb-10">

    {{-- Header com selectors de data/turno --}}
    <div class="nx-card p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center bg-indigo-500/10">
                    <i data-lucide="calendar-days" class="w-5 h-5 text-indigo-500"></i>
                </div>
                <div>
                    <h1 class="nx-h1 !text-xl">Mapa de Produção</h1>
                    <p class="nx-p-subtle">Planeamento diário por turno</p>
                </div>
            </div>
            <form method="GET" action="{{ route('production.map.index') }}" class="flex gap-2 flex-wrap">
                <input type="date" name="date" value="{{ $date }}"
                       class="nx-input !w-auto" onchange="this.form.submit()">
                <select name="shift" class="nx-input !w-auto" onchange="this.form.submit()">
                    @foreach($shifts as $key => $label)
                        <option value="{{ $key }}" @selected($key === $shift)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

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

        {{-- ═══ ADICIONAR AO MAPA ═══ --}}
        <div class="nx-card">
            <div class="nx-card-header">
                <h2 class="nx-h2 !text-base flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-indigo-500"></i>
                    Planear Produção
                </h2>
            </div>
            <div class="nx-card-body space-y-4">
                <form action="{{ route('production.map.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="production_date" value="{{ $date }}">

                    <div>
                        <label class="nx-label">Turno</label>
                        <select name="shift" class="nx-input">
                            @foreach($shifts as $key => $label)
                                <option value="{{ $key }}" @selected($key === $shift)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="nx-label">Produto *</label>
                        <select name="product_yield_id" class="nx-input" required>
                            <option value="">— Selecione —</option>
                            @foreach($products->groupBy('category') as $cat => $group)
                                <optgroup label="{{ ucfirst($cat) }}">
                                    @foreach($group as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->product_name }} → {{ $p->product_name_dosed }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="nx-label">Doses Planeadas *</label>
                        <input type="number" name="planned_units" class="nx-input"
                               min="1" placeholder="Ex: 80" required>
                    </div>

                    <div>
                        <label class="nx-label">Área Operacional</label>
                        <select name="operational_area_id" class="nx-input">
                            <option value="">— Todas as áreas —</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" @selected(isset($currentOperationalArea) && $currentOperationalArea && $currentOperationalArea->id === $area->id)>
                                    {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="nx-label">Observações</label>
                        <textarea name="observations" class="nx-input" rows="2"></textarea>
                    </div>

                    <button type="submit" class="nx-btn nx-btn-primary w-full !py-3">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        Adicionar ao Mapa
                    </button>
                </form>
            </div>
        </div>

        {{-- ═══ MAPA DO DIA ═══ --}}
        <div class="space-y-4">

            {{-- Cabeçalho do turno --}}
            <div class="flex items-center gap-3 px-1">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-indigo-500/10">
                    <i data-lucide="clock" class="w-4 h-4 text-indigo-500"></i>
                </div>
                <div>
                    <p class="font-bold" style="color: var(--fg-base)">
                        {{ \Carbon\Carbon::parse($date)->locale('pt_PT')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                    </p>
                    <p class="text-xs font-bold uppercase tracking-widest" style="color: var(--fg-muted)">
                        Turno: {{ $shifts[$shift] ?? $shift }}
                    </p>
                </div>
            </div>

            @forelse($maps as $map)
                <div class="nx-card">
                    <div class="nx-card-body space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <p class="font-bold text-base" style="color: var(--fg-base)">
                                    {{ $map->productYield?->product_name ?? '—' }}
                                    <span style="color: var(--fg-muted)">→</span>
                                    {{ $map->productYield?->product_name_dosed ?? '—' }}
                                </p>
                                <div class="flex gap-3 mt-2 flex-wrap">
                                    @php
                                        $statusColors = [
                                            'planned'     => 'nx-badge-info',
                                            'in_progress' => 'nx-badge-warning',
                                            'completed'   => 'nx-badge-success',
                                            'cancelled'   => 'nx-badge-danger',
                                        ];
                                        $statusLabels = [
                                            'planned'     => 'Planeado',
                                            'in_progress' => 'Em Curso',
                                            'completed'   => 'Concluído',
                                            'cancelled'   => 'Cancelado',
                                        ];
                                    @endphp
                                    <span class="nx-badge {{ $statusColors[$map->status] ?? 'nx-badge-muted' }}">
                                        {{ $statusLabels[$map->status] ?? $map->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- KPIs do plano --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="p-3 rounded-2xl text-center" style="background-color: var(--bg-muted)">
                                <p class="text-[10px] font-bold uppercase tracking-widest" style="color: var(--fg-muted)">Planeado</p>
                                <p class="text-xl font-black" style="color: var(--fg-base)">{{ $map->planned_units }}</p>
                            </div>
                            <div class="p-3 rounded-2xl text-center" style="background-color: var(--bg-muted)">
                                <p class="text-[10px] font-bold uppercase tracking-widest" style="color: var(--fg-muted)">Em Stock</p>
                                <p class="text-xl font-black text-emerald-500">{{ $map->stock_available_units }}</p>
                            </div>
                            <div class="p-3 rounded-2xl text-center" style="background-color: var(--bg-muted)">
                                <p class="text-[10px] font-bold uppercase tracking-widest" style="color: var(--fg-muted)">A Dosar</p>
                                <p class="text-xl font-black text-amber-500">{{ $map->units_to_dose }}</p>
                            </div>
                            <div class="p-3 rounded-2xl text-center" style="background-color: var(--bg-muted)">
                                <p class="text-[10px] font-bold uppercase tracking-widest" style="color: var(--fg-muted)">KG a Req.</p>
                                <p class="text-xl font-black text-rose-500">{{ number_format($map->raw_kg_to_request, 2) }}</p>
                            </div>
                        </div>

                        {{-- Encerramento de turno (se não concluído) --}}
                        @if($map->status !== 'completed' && $map->status !== 'cancelled')
                            <details class="rounded-2xl border p-4" style="border-color: var(--border)">
                                <summary class="text-sm font-bold cursor-pointer text-indigo-500">
                                    Registar Execução do Turno
                                </summary>
                                <form action="{{ route('production.map.close', $map->id) }}" method="POST"
                                      class="mt-4 space-y-3">
                                    @csrf
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="nx-label">Doses Reais (UN) *</label>
                                            <input type="number" name="actual_units" class="nx-input"
                                                   value="{{ $map->planned_units }}" min="0" required>
                                        </div>
                                        <div>
                                            <label class="nx-label">Doses Desperdiçadas</label>
                                            <input type="number" name="waste_units" class="nx-input" value="0" min="0">
                                        </div>
                                        <div>
                                            <label class="nx-label">Peso Desperdício (KG)</label>
                                            <input type="number" name="waste_kg" class="nx-input" step="0.001" value="0" min="0">
                                        </div>
                                        <div>
                                            <label class="nx-label">Motivo Desperdício</label>
                                            <input type="text" name="waste_reason" class="nx-input" placeholder="Validade, acidente...">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="nx-label">Observações</label>
                                        <textarea name="observations" class="nx-input" rows="1"></textarea>
                                    </div>
                                    <button type="submit" class="nx-btn nx-btn-primary w-full">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                        Encerrar Turno
                                    </button>
                                </form>
                            </details>
                        @elseif($map->status === 'completed')
                            <div class="rounded-2xl border p-4 space-y-2"
                                 style="border-color: var(--success); background-color: var(--success-subtle)">
                                <p class="text-xs font-bold uppercase tracking-widest text-emerald-600">Turno Encerrado</p>
                                <div class="grid grid-cols-3 gap-2 text-sm">
                                    <div>
                                        <span style="color: var(--fg-muted)">Produzido:</span>
                                        <strong class="ml-1">{{ $map->actual_units }} un</strong>
                                    </div>
                                    <div>
                                        <span style="color: var(--fg-muted)">Desperdício:</span>
                                        <strong class="ml-1 text-rose-500">{{ $map->waste_units }} un</strong>
                                    </div>
                                    <div>
                                        <span style="color: var(--fg-muted)">Peso:</span>
                                        <strong class="ml-1 text-rose-500">{{ number_format($map->waste_kg, 2) }} kg</strong>
                                    </div>
                                </div>
                                @if($map->waste_reason)
                                    <p class="text-xs italic" style="color: var(--fg-muted)">
                                        Motivo: {{ $map->waste_reason }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="nx-card p-12 text-center">
                    <div class="w-16 h-16 rounded-3xl bg-indigo-500/10 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="calendar-x" class="w-8 h-8 text-indigo-500 opacity-50"></i>
                    </div>
                    <p class="font-semibold" style="color: var(--fg-muted)">Sem plano para este turno</p>
                    <p class="text-sm mt-1" style="color: var(--fg-subtle)">Use o formulário para planear a produção.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ═══ HISTÓRICO RECENTE ═══ --}}
    @if($recentMaps->isNotEmpty())
    <div class="nx-card">
        <div class="nx-card-header">
            <h2 class="nx-h2 !text-base flex items-center gap-2">
                <i data-lucide="history" class="w-5 h-5 text-slate-400"></i>
                Últimos 7 Dias
            </h2>
        </div>
        <div class="nx-card-body">
            <div class="nx-table-wrapper">
                <table class="nx-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Turno</th>
                            <th>Produto</th>
                            <th>Planeado</th>
                            <th>Realizado</th>
                            <th>Desperdício</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMaps as $m)
                            @php
                                $statusBadge = ['planned' => 'nx-badge-info', 'completed' => 'nx-badge-success', 'cancelled' => 'nx-badge-danger', 'in_progress' => 'nx-badge-warning'];
                                $statusLabel = ['planned' => 'Planeado', 'completed' => 'Concluído', 'cancelled' => 'Cancelado', 'in_progress' => 'Em Curso'];
                            @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($m->production_date)->format('d/m/Y') }}</td>
                                <td>{{ $shifts[$m->shift] ?? $m->shift }}</td>
                                <td>
                                    <p class="font-semibold">{{ $m->productYield?->product_name_dosed }}</p>
                                </td>
                                <td>{{ $m->planned_units }} un</td>
                                <td>{{ $m->actual_units !== null ? $m->actual_units . ' un' : '—' }}</td>
                                <td class="{{ $m->waste_units > 0 ? 'text-rose-500 font-bold' : '' }}">
                                    {{ $m->waste_units > 0 ? $m->waste_units . ' un / ' . number_format($m->waste_kg, 2) . ' kg' : '—' }}
                                </td>
                                <td>
                                    <span class="nx-badge {{ $statusBadge[$m->status] ?? 'nx-badge-muted' }}">
                                        {{ $statusLabel[$m->status] ?? $m->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
