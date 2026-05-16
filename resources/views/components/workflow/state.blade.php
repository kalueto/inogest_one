@props(['status'])

@php
    $config = match($status) {
        'pending' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'label' => 'Pendente', 'dot' => 'bg-slate-400'],
        'running' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Executando', 'dot' => 'bg-blue-500 animate-pulse'],
        'waiting', 'waiting_approval' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'label' => 'Aguardando', 'dot' => 'bg-amber-500'],
        'completed' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Concluído', 'dot' => 'bg-emerald-500'],
        'failed' => ['bg' => 'bg-rose-100', 'text' => 'text-rose-700', 'label' => 'Falhou', 'dot' => 'bg-rose-500'],
        'cancelled' => ['bg' => 'bg-slate-200', 'text' => 'text-slate-600', 'label' => 'Cancelado', 'dot' => 'bg-slate-500'],
        default => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'label' => $status, 'dot' => 'bg-slate-400'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {$config['bg']} {$config['text']}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    {{ $config['label'] }}
</span>
