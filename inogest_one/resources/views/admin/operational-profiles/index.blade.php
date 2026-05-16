<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Perfis Operacionais</h2>
                    <p class="mt-2 text-slate-500 dark:text-slate-400">Gerencie como o sistema se adapta a cada utilizador.</p>
                </div>
            </div>

            {{-- Grid de Perfis --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($profiles as $profile)
                    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg" style="background-color: {{ $profile->color ?? '#6366f1' }}">
                                <i data-lucide="{{ $profile->icon ?? 'user' }}" class="w-6 h-6"></i>
                            </div>
                            <span class="bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-full text-xs font-bold">
                                {{ $profile->users_count }} utilizadores
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">{{ $profile->name }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2">{{ $profile->description }}</p>

                        <div class="flex items-center gap-3">
                            <button 
                                onclick="openEditModal('{{ $profile->id }}', '{{ $profile->name }}', '{{ $profile->description }}', '{{ $profile->icon }}', '{{ $profile->color }}', '{{ $profile->dashboard_type }}')"
                                class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 font-bold text-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                            >
                                Configurar Perfil
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Atribuição de Perfis --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 p-8 shadow-sm">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">Atribuir Perfil a Utilizador</h3>
                
                <form action="{{ route('admin.operational-profiles.assign') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Utilizador</label>
                        <select name="user_id" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Selecione um utilizador...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }}) — Perfil Atual: {{ $user->operationalProfile?->name ?? 'Padrão (Fallback)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Novo Perfil Operacional</label>
                        <select name="operational_profile_id" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Padrão do Sistema (Baseado no Role)</option>
                            @foreach($profiles as $profile)
                                <option value="{{ $profile->id }}">{{ $profile->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg shadow-indigo-200 dark:shadow-none">
                        Atualizar Atribuição
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal de Edição (Simplificado com JS puro para não precisar de Alpine extra aqui se não necessário) --}}
    <div id="editModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-lg shadow-2xl p-8 border border-slate-100 dark:border-slate-700">
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">Editar Perfil Operacional</h3>
            
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Nome</label>
                        <input type="text" name="name" id="editName" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Descrição</label>
                        <textarea name="description" id="editDescription" rows="3" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Ícone (Lucide)</label>
                            <input type="text" name="icon" id="editIcon" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Cor (Hex)</label>
                            <input type="text" name="color" id="editColor" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Dashboard</label>
                        <input type="text" name="dashboard_type" id="editDashboard" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 rounded-xl border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 font-bold">Cancelar</button>
                    <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-100 dark:shadow-none">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, desc, icon, color, dashboard) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            
            form.action = `/admin/operational-profiles/${id}`;
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = desc;
            document.getElementById('editIcon').value = icon;
            document.getElementById('editColor').value = color;
            document.getElementById('editDashboard').value = dashboard;
            
            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
