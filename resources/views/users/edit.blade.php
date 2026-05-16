@extends('layouts.app')
@section('title', 'Editar Utilizador')

@section('content')
<div class="max-w-4xl mx-auto space-y-10 animate-in slide-in-from-bottom-4 duration-500">
    
    <div>
        <a href="{{ route('users.index') }}" class="text-[10px] font-bold text-slate-400 hover:text-blue-600 flex items-center transition-all mb-4 uppercase tracking-[0.2em] group">
            <i data-lucide="arrow-left" class="w-3 h-3 mr-2 transition-transform group-hover:-translate-x-1"></i>
            Voltar à Administração
        </a>
        <h1 class="text-4xl font-medium text-slate-900 tracking-tight">Editar Colaborador</h1>
        <p class="text-slate-500 font-medium mt-1 italic opacity-80">
            Actualização de perfil e permissões de <span class="text-slate-900 font-bold">{{ $user->name }}</span>
        </p>
    </div>

    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-10" id="editForm">
        @csrf
        @method('PUT')
        
        {{-- Dados Pessoais e Profissionais --}}
        <div class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm space-y-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nome Completo</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required 
                           class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email Corporativo</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                           class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Telemóvel</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Cargo / Função</label>
                    <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}"
                           class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100 relative z-10">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Área Operacional</label>
                    <select name="area_id" required 
                            class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all cursor-pointer">
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ $user->area_id == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Perfil de Acesso</label>
                    <select name="profile_id" id="profile_id" required 
                            class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all cursor-pointer">
                        @foreach($profiles as $profile)
                            <option value="{{ $profile->id }}" {{ $user->profile_id == $profile->id ? 'selected' : '' }}>{{ $profile->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Estado da Conta</label>
                    <select name="status" required 
                            class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 font-medium text-slate-700 transition-all cursor-pointer">
                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Ativo</option>
                        <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Permissões Customizadas --}}
        <div class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm space-y-8">
            <div>
                <h3 class="text-xl font-medium text-slate-900 tracking-tight">Permissões Específicas</h3>
                <p class="text-xs text-slate-400 font-medium mt-1 italic">Modifique as permissões individuais deste utilizador.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 p-6 bg-slate-50 rounded-3xl border border-slate-100">
                @foreach($allPermissions as $key => $label)
                <label class="flex flex-col gap-2 p-4 bg-white rounded-2xl border border-slate-100 cursor-pointer hover:border-blue-400 transition-all group relative overflow-hidden">
                    <input type="checkbox" name="permissions[]" value="{{ $key }}" 
                           {{ in_array($key, $user->permissions ?? []) ? 'checked' : '' }}
                           class="permission-checkbox absolute top-4 right-4 w-5 h-5 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500 transition-all">
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-4">{{ explode('_', $key)[0] }}</span>
                    <span class="text-[10px] font-bold text-slate-900 uppercase tracking-tight leading-tight pr-6 group-hover:text-blue-600 transition-colors">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-4">
            <x-button type="submit" variant="primary" size="lg" rounded="xl" class="flex-1 py-5 uppercase tracking-widest shadow-2xl shadow-blue-500/20">
                <x-slot:icon><i data-lucide="save" class="w-5 h-5"></i></x-slot:icon>
                Guardar Alterações
            </x-button>
            <x-button type="button" variant="ghost" size="lg" rounded="xl" href="{{ route('users.index') }}" class="flex-1 py-5 text-slate-400 hover:text-slate-600">
                Cancelar
            </x-button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('profile_id').addEventListener('change', function() {
        const profileId = this.value;
        if (!profileId) return;

        // Limpar todas as checkboxes primeiro
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);

        // Buscar permissões do perfil via API
        fetch(`/api/user-profiles/${profileId}/permissions`)
            .then(response => response.json())
            .then(data => {
                if (data.permissions) {
                    data.permissions.forEach(perm => {
                        const checkbox = document.querySelector(`.permission-checkbox[value="${perm}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            })
            .catch(error => console.error('Erro ao buscar permissões:', error));
    });
</script>
@endpush
@endsection
