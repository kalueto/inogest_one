@extends('layouts.app')
@section('title', 'Gestão de Rendimentos')
@section('header', 'Gestão de Rendimentos')

@section('content')
<div class="space-y-6 pb-10">

    {{-- Header --}}
    <div class="nx-card p-6">
        <div class="flex justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center bg-purple-500/10">
                    <i data-lucide="pie-chart" class="w-5 h-5 text-purple-500"></i>
                </div>
                <div>
                    <h1 class="nx-h1 !text-xl">Gestão de Rendimentos</h1>
                    <p class="nx-p-subtle">Defina a percentagem de rendimento e porção por produto</p>
                </div>
            </div>
            <a href="{{ route('production.yields.create') }}" class="nx-btn nx-btn-primary">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Novo Rendimento
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="nx-alert nx-alert-success">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    @php
        $categoryLabels = [
            'bovino'   => ['label' => 'Bovino',   'color' => 'text-red-500',    'bg' => 'bg-red-50 dark:bg-red-900/20'],
            'suino'    => ['label' => 'Suíno',    'color' => 'text-pink-500',   'bg' => 'bg-pink-50 dark:bg-pink-900/20'],
            'ave'      => ['label' => 'Ave',      'color' => 'text-amber-500',  'bg' => 'bg-amber-50 dark:bg-amber-900/20'],
            'peixe'    => ['label' => 'Peixe',    'color' => 'text-blue-500',   'bg' => 'bg-blue-50 dark:bg-blue-900/20'],
            'marisco'  => ['label' => 'Marisco',  'color' => 'text-cyan-500',   'bg' => 'bg-cyan-50 dark:bg-cyan-900/20'],
            'legume'   => ['label' => 'Legume',   'color' => 'text-green-500',  'bg' => 'bg-green-50 dark:bg-green-900/20'],
            'verdura'  => ['label' => 'Verdura',  'color' => 'text-emerald-500','bg' => 'bg-emerald-50 dark:bg-emerald-900/20'],
        ];
    @endphp

    @forelse($yields as $category => $group)
        @php $meta = $categoryLabels[$category] ?? ['label' => ucfirst($category), 'color' => 'text-slate-500', 'bg' => 'bg-slate-50']; @endphp
        <div class="nx-card">
            <div class="nx-card-header flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ $meta['bg'] }}">
                    <i data-lucide="tag" class="w-4 h-4 {{ $meta['color'] }}"></i>
                </div>
                <h2 class="nx-h2 !text-sm font-bold uppercase tracking-widest {{ $meta['color'] }}">
                    {{ $meta['label'] }}
                </h2>
                <span class="nx-badge nx-badge-muted">{{ $group->count() }} produtos</span>
            </div>
            <div class="nx-card-body">
                <div class="nx-table-wrapper">
                    <table class="nx-table">
                        <thead>
                            <tr>
                                <th>Matéria-Prima</th>
                                <th>Produto Doseado</th>
                                <th>Rendimento</th>
                                <th>Porção</th>
                                <th>Desperdício</th>
                                <th>Personalizado</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group as $y)
                                <tr>
                                    <td class="font-semibold">{{ $y->product_name }}</td>
                                    <td>{{ $y->product_name_dosed }}</td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-16 rounded-full overflow-hidden" style="background-color: var(--bg-muted)">
                                                <div class="h-full rounded-full {{ $y->yield_percentage >= 80 ? 'bg-emerald-500' : ($y->yield_percentage >= 60 ? 'bg-amber-500' : 'bg-rose-500') }}"
                                                     style="width: {{ $y->yield_percentage . '%' }}"></div>
                                            </div>
                                            <span class="font-bold {{ $y->yield_percentage >= 80 ? 'text-emerald-500' : ($y->yield_percentage >= 60 ? 'text-amber-500' : 'text-rose-500') }}">
                                                {{ $y->yield_percentage }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $y->portion_grams > 0 ? number_format($y->portion_grams, 0) . ' g' : '—' }}
                                    </td>
                                    <td>
                                        {{ $y->waste_percentage > 0 ? $y->waste_percentage . '%' : '—' }}
                                    </td>
                                    <td>
                                        @if($y->is_custom)
                                            <span class="nx-badge nx-badge-warning">Personalizado</span>
                                        @else
                                            <span class="nx-badge nx-badge-muted">Padrão</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex gap-2">
                                            <a href="{{ route('production.yields.edit', $y->id) }}"
                                               class="nx-btn-icon" title="Editar">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                            <form action="{{ route('production.yields.destroy', $y->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Remover este rendimento?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="nx-btn-icon text-rose-500" title="Remover">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="nx-card p-16 text-center">
            <div class="w-20 h-20 rounded-3xl bg-purple-500/10 flex items-center justify-center mx-auto mb-6">
                <i data-lucide="pie-chart" class="w-10 h-10 text-purple-500 opacity-50"></i>
            </div>
            <p class="font-semibold text-lg" style="color: var(--fg-muted)">Nenhum rendimento configurado</p>
            <p class="text-sm mt-1 mb-6" style="color: var(--fg-subtle)">
                Execute o seeder para importar os valores padrão ou crie manualmente.
            </p>
            <a href="{{ route('production.yields.create') }}" class="nx-btn nx-btn-primary">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Criar Primeiro Rendimento
            </a>
        </div>
    @endforelse

</div>
@endsection
