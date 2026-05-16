@extends('layouts.app')
@section('title', 'Gestão de Utilizadores')

@section('content')
<div class="space-y-6" x-data="{
    tab: '{{ $tab }}',
    showUserForm: false,
    showProfileForm: false,
    showAreaForm: false,
    editingUser: null,
    editingProfile: null,
    editingArea: null,
    openUserForm(user = null) {
        this.editingUser = user;
        this.showUserForm = true;
    },
    openProfileForm(profile = null) {
        this.editingProfile = profile;
        this.showProfileForm = true;
    },
    openAreaForm(area = null) {
        this.editingArea = area;
        this.showAreaForm = true;
    }
}">

{{-- Cabeçalho --}}
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div>
        <h1 class="nx-h1">Gestão de Utilizadores</h1>
        <p class="nx-p">Gerencie utilizadores, perfis e áreas do sistema centralizado</p>
    </div>
</div>

{{-- Cards de Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="nx-card p-6 text-center">
        <p class="text-3xl font-bold tracking-tight">{{ $stats['total_users'] }}</p>
        <p class="nx-p-subtle font-semibold uppercase tracking-wider mt-1">Total Utilizadores</p>
    </div>
    <div class="nx-card p-6 text-center">
        <p class="text-3xl font-bold text-emerald-500 tracking-tight">{{ $stats['active_users'] }}</p>
        <p class="nx-p-subtle font-semibold uppercase tracking-wider mt-1">Utilizadores Activos</p>
    </div>
    <div class="nx-card p-6 text-center">
        <p class="text-3xl font-bold text-blue-500 tracking-tight">{{ $stats['total_profiles'] }}</p>
        <p class="nx-p-subtle font-semibold uppercase tracking-wider mt-1">Perfis Criados</p>
    </div>
    <div class="nx-card p-6 text-center">
        <p class="text-3xl font-bold text-purple-500 tracking-tight">{{ $stats['total_areas'] }}</p>
        <p class="nx-p-subtle font-semibold uppercase tracking-wider mt-1">Áreas Cadastradas</p>
    </div>
</div>

{{-- Tabs --}}
<div class="border-b border-slate-200/60 mt-4">
    <nav class="flex gap-2">
        @foreach(['utilizadores' => 'Utilizadores', 'perfis' => 'Perfis', 'areas' => 'Áreas'] as $key => $label)
        <button @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}'
                    ? 'border-accent text-accent font-bold'
                    : 'border-transparent text-slate-500 hover:text-slate-700'"
                class="px-6 py-4 border-b-2 text-sm transition-all duration-200">
            {{ $label }}
        </button>
        @endforeach
    </nav>
</div>

{{-- Alertas --}}
@if(session('success'))
@php
    $successMsg = session('success');
    $hasCredentials = str_contains($successMsg, 'Senha tempor');
    // Extract parts if it's a credential message (format: "✅ Name | Email: x | Senha: y")
    $parts = $hasCredentials ? array_map('trim', explode('|', $successMsg)) : [];
@endphp
@if($hasCredentials && count($parts) >= 3)
<div class="rounded-xl border-2 border-green-400 bg-green-50 p-4">
    <div class="flex items-center gap-2 mb-3">
        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="font-semibold text-green-800">{{ $parts[0] }}</span>
    </div>
    <div class="bg-white rounded-lg border border-green-200 p-3 space-y-2">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">🔑 Credenciais de Acesso — Partilhe com o utilizador</p>
        @foreach(array_slice($parts, 1) as $part)
        <div class="flex items-center gap-2 font-mono text-sm bg-slate-50 px-3 py-1.5 rounded-lg border">
            <span class="text-slate-700">{{ $part }}</span>
        </div>
        @endforeach
        <p class="text-xs text-amber-600 mt-2">⚠️ O utilizador deverá alterar a senha no primeiro login.</p>
    </div>
</div>
@else
<div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ $successMsg }}
</div>
@endif
@endif
@if($errors->has('error'))
<div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ $errors->first('error') }}
</div>
@endif

{{-- TAB: UTILIZADORES --}}
<div x-show="tab === 'utilizadores'" x-cloak class="space-y-4">
    <div class="flex justify-end">
        <button @click="openUserForm()" class="nx-btn nx-btn-primary">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Novo Utilizador
        </button>
    </div>

    <div class="nx-table-wrapper">
        <table class="nx-table">
            <thead>
                <tr>
                    <th>Utilizador</th>
                    <th>Email</th>
                    <th>Perfil</th>
                    <th>Área</th>
                    <th>Status</th>
                    <th class="text-center">Acções</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center text-accent font-bold text-xs">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-bold">{{ $user->name }}</p>
                                <p class="nx-p-subtle">{{ $user->position ?? 'Sem cargo' }}</p>
                            </div>
                        </div>
                    </td>
                    <td><span class="nx-p">{{ $user->email }}</span></td>
                    <td>
                        <span class="nx-badge nx-badge-info">
                            {{ $user->getRoleLabel() }}
                        </span>
                    </td>
                    <td><span class="nx-p">{{ $user->area?->name ?? '—' }}</span></td>
                    <td>
                        @if($user->is_active)
                            <span class="nx-badge nx-badge-success">
                                <span class="nx-badge-dot bg-emerald-500"></span>
                                Ativo
                            </span>
                        @else
                            <span class="nx-badge nx-badge-muted">
                                <span class="nx-badge-dot bg-slate-400"></span>
                                Inativo
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="flex justify-center gap-1">
                            <button @click="openUserForm({{ $user->toJson() }})" class="nx-btn-icon hover:text-accent">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.toggle', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="nx-btn-icon {{ $user->is_active ? 'text-emerald-500' : '' }}" title="{{ $user->is_active ? 'Desactivar' : 'Activar' }}">
                                    <i data-lucide="{{ $user->is_active ? 'user-check' : 'user-x' }}" class="w-4 h-4"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Eliminar o utilizador {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="nx-btn-icon hover:text-red-500">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-20 text-center">
                        <i data-lucide="users" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                        <p class="nx-p">Nenhum utilizador encontrado.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- TAB: PERFIS --}}
<div x-show="tab === 'perfis'" x-cloak class="space-y-4">
    <div class="flex justify-end">
        <button @click="openProfileForm()" class="nx-btn nx-btn-primary">
            <i data-lucide="shield-plus" class="w-4 h-4"></i>
            Novo Perfil
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($profiles as $profile)
        <div class="nx-card p-6 flex flex-col h-full">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="nx-h2">{{ $profile->name }}</h3>
                    <div class="mt-1.5">
                        <span class="nx-badge {{ $profile->role === 'admin' ? 'nx-badge-danger' : ($profile->role === 'gestor' ? 'nx-badge-info' : 'nx-badge-muted') }}">
                            {{ $profile->getRoleLabel() }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-1">
                    <button @click="openProfileForm({{ $profile->toJson() }})" class="nx-btn-icon hover:text-accent">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>
                    <form method="POST" action="{{ route('users.profiles.destroy', $profile) }}" onsubmit="return confirm('Eliminar perfil?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="nx-btn-icon hover:text-red-500">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($profile->description)
            <p class="nx-p text-xs mb-4">{{ $profile->description }}</p>
            @endif

            @if($profile->permissions)
            <div class="mt-auto">
                <p class="nx-p-subtle font-bold uppercase tracking-widest mb-2">Permissões:</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($profile->permissions_preview as $perm)
                    <span class="px-2 py-0.5 bg-accent/5 text-accent border border-accent/10 rounded text-[10px] font-bold">
                        {{ \App\Models\Profile::$availablePermissions[$perm] ?? $perm }}
                    </span>
                    @endforeach
                    @if($profile->extra_permissions_count > 0)
                    <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded text-[10px] font-bold">
                        +{{ $profile->extra_permissions_count }}
                    </span>
                    @endif
                </div>
            </div>
            @endif

            <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center">
                <span class="nx-p-subtle font-medium">
                    {{ $profile->users_count ?? $profile->users->count() }} utilizadores
                </span>
                <span class="nx-badge {{ $profile->is_active ? 'nx-badge-success' : 'nx-badge-muted' }}">
                    <span class="nx-badge-dot {{ $profile->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                    {{ $profile->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12 text-slate-400">Nenhum perfil criado.</div>
        @endforelse
    </div>
</div>

{{-- TAB: ÁREAS --}}
<div x-show="tab === 'areas'" x-cloak class="space-y-4">
    <div class="flex justify-end">
        <button @click="openAreaForm()" class="nx-btn nx-btn-primary">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            Nova Área
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($areas as $area)
        <div class="nx-card p-6 flex flex-col h-full">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="nx-h2">{{ $area->name }}</h3>
                    <div class="mt-1.5">
                        <span class="nx-badge {{ $area->is_active ? 'nx-badge-success' : 'nx-badge-muted' }}">
                            <span class="nx-badge-dot {{ $area->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                            {{ $area->is_active ? 'Ativa' : 'Inativa' }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-1">
                    <button @click="openAreaForm({{ $area->toJson() }})" class="nx-btn-icon hover:text-accent">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>
                    <form method="POST" action="{{ route('users.areas.destroy', $area) }}" onsubmit="return confirm('Eliminar área?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="nx-btn-icon hover:text-red-500">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($area->description)
            <p class="nx-p text-xs mb-3">{{ $area->description }}</p>
            @endif

            <div class="mt-auto space-y-2">
                @if($area->responsible)
                <div class="flex items-center gap-2 text-xs">
                    <i data-lucide="user" class="w-3.5 h-3.5 text-accent"></i>
                    <span class="nx-p-subtle font-medium"><span class="font-bold">Responsável:</span> {{ $area->responsible }}</span>
                </div>
                @endif

                <div class="flex items-center gap-2 text-xs">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span class="nx-p-subtle">{{ $area->users_count }} utilizadores alocados</span>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center">
                <span class="nx-badge nx-badge-muted">ID: {{ substr($area->id, 0, 8) }}</span>
                @if($area->budget > 0)
                <span class="text-sm font-bold text-accent">{{ number_format($area->budget, 0, ',', '.') }} <span class="text-[10px]">KZ</span></span>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-20">
            <i data-lucide="map" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
            <p class="nx-p">Nenhuma área criada.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- MODAIS: Devido ao limite de espaço, os modais serão criados em arquivo separado --}}
@include('users.modals')

</div>
@endsection
