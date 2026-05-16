{{-- MODAL: UTILIZADOR --}}
<div x-show="showUserForm" x-cloak class="nx-modal-backdrop flex items-center justify-center px-4" style="display: none;">
    <div class="nx-modal-container">
        <div class="nx-modal-header">
            <h2 class="nx-h2" x-text="editingUser ? 'Editar Utilizador' : 'Convidar Utilizador'"></h2>
            <button @click="showUserForm = false" class="nx-btn-icon">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

            <form :action="editingUser ? '{{ url('users') }}/' + editingUser.id : '{{ route('users.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="editingUser ? 'PUT' : 'POST'">

                <div class="nx-modal-body grid grid-cols-2 gap-x-4 gap-y-5">
                    @if(auth()->user()->isSuperAdmin())
                    <div class="col-span-2">
                        <label class="nx-label">Empresa Pertencente *</label>
                        <select name="company_id" required class="nx-input">
                            <option value="">Selecione a empresa...</option>
                            @foreach($allCompanies as $comp)
                            <option value="{{ $comp->id }}" :selected="editingUser?.company_id == '{{ $comp->id }}'">{{ $comp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-span-2">
                        <label class="nx-label">Nome Completo *</label>
                        <input type="text" name="name" :value="editingUser?.name" required class="nx-input">
                    </div>

                    <div>
                        <label class="nx-label">Email *</label>
                        <input type="email" name="email" :value="editingUser?.email" required class="nx-input">
                    </div>

                    <div>
                        <label class="nx-label">Telefone</label>
                        <input type="text" name="phone" :value="editingUser?.phone" class="nx-input">
                    </div>

                    <div>
                        <label class="nx-label">Nível de Acesso *</label>
                        <select name="role" required class="nx-input">
                            <option value="">Selecione...</option>
                            <option value="admin" :selected="editingUser?.role === 'admin'">Administrador</option>
                            <option value="gestor" :selected="editingUser?.role === 'gestor'">Gestor</option>
                            <option value="operador" :selected="editingUser?.role === 'operador'">Operador</option>
                            <option value="visualizador" :selected="editingUser?.role === 'visualizador'">Visualizador</option>
                        </select>
                    </div>

                    <div>
                        <label class="nx-label">Área de Trabalho</label>
                        <select name="area_id" class="nx-input">
                            <option value="">Sem área</option>
                            @foreach($areas as $area)
                            <option value="{{ $area->id }}" :selected="editingUser?.area_id == '{{ $area->id }}'">{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="nx-label">Dashboard / Perfil Operacional</label>
                        <select name="operational_profile_id" class="nx-input">
                            <option value="">Sem perfil operacional</option>
                            @foreach($operationalProfiles as $op)
                            <option value="{{ $op->id }}" :selected="editingUser?.operational_profile_id == '{{ $op->id }}'">{{ $op->name }}</option>
                            @endforeach
                        </select>
                        <p class="nx-p-subtle mt-1.5 ml-1">Define os widgets e gráficos iniciais</p>
                    </div>

                    <div>
                        <label class="nx-label">Cargo / Posição</label>
                        <input type="text" name="position" :value="editingUser?.position" class="nx-input">
                    </div>

                    <div class="col-span-2" x-show="!editingUser">
                        <label class="nx-label">Senha de Acesso</label>
                        <input type="text" name="password" placeholder="Deixe vazio para gerar automaticamente" class="nx-input">
                        <p class="nx-p-subtle mt-1.5 ml-1">Padrão: Inogest@{{ date('Y') }}</p>
                    </div>
                </div>

                <div class="nx-modal-footer">
                    <button type="button" @click="showUserForm = false" class="nx-btn nx-btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" class="nx-btn nx-btn-primary min-w-[120px]">
                        <span x-text="editingUser ? 'Actualizar' : 'Criar Utilizador'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: PERFIL --}}
<div x-show="showProfileForm" x-cloak class="nx-modal-backdrop flex items-center justify-center px-4" style="display: none;">
    <div class="nx-modal-container !max-w-3xl">
        <div class="nx-modal-header">
            <h2 class="nx-h2" x-text="editingProfile ? 'Editar Perfil' : 'Novo Perfil'"></h2>
            <button @click="showProfileForm = false" class="nx-btn-icon">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

            <form :action="editingProfile ? '{{ url('users/profiles') }}/' + editingProfile.id : '{{ route('users.profiles.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="editingProfile ? 'PUT' : 'POST'">

                <div class="nx-modal-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="nx-label">Nome do Perfil *</label>
                            <input type="text" name="name" :value="editingProfile?.name" required class="nx-input">
                        </div>

                        <div>
                            <label class="nx-label">Nível de Acesso *</label>
                            <select name="role" required class="nx-input">
                                <option value="">Selecione...</option>
                                <option value="admin" :selected="editingProfile?.role === 'admin'">Administrador</option>
                                <option value="gestor" :selected="editingProfile?.role === 'gestor'">Gestor</option>
                                <option value="operador" :selected="editingProfile?.role === 'operador'">Operador</option>
                                <option value="visualizador" :selected="editingProfile?.role === 'visualizador'">Visualizador</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="nx-label">Descrição</label>
                        <textarea name="description" rows="2" :value="editingProfile?.description" class="nx-input"></textarea>
                    </div>

                    <div>
                        <label class="nx-label">Permissões do Sistema</label>
                        <div class="grid grid-cols-2 gap-3 max-h-64 overflow-y-auto p-5 bg-slate-50 border rounded-2xl">
                            @foreach(\App\Models\Profile::$availablePermissions as $key => $label)
                            <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2.5 rounded-xl transition-all group">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                       :checked="editingProfile?.permissions?.includes('{{ $key }}')"
                                       class="mt-1 w-4 h-4 text-accent rounded-lg focus:ring-2 focus:ring-accent/20 transition-all">
                                <span class="text-sm font-medium text-slate-600 group-hover:text-accent transition-colors">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="is_active" value="1" :checked="editingProfile ? editingProfile.is_active : true"
                                   class="w-5 h-5 text-accent rounded-xl focus:ring-2 focus:ring-accent/20 transition-all">
                            <span class="text-sm font-bold text-slate-600 group-hover:text-accent transition-colors">Perfil Activo para atribuição</span>
                        </label>
                    </div>
                </div>

                <div class="nx-modal-footer">
                    <button type="button" @click="showProfileForm = false" class="nx-btn nx-btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" class="nx-btn nx-btn-primary min-w-[140px]">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span x-text="editingProfile ? 'Actualizar' : 'Criar Perfil'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: ÁREA --}}
<div x-show="showAreaForm" x-cloak class="nx-modal-backdrop flex items-center justify-center px-4" style="display: none;">
    <div class="nx-modal-container">
        <div class="nx-modal-header">
            <h2 class="nx-h2" x-text="editingArea ? 'Editar Área' : 'Nova Área'"></h2>
            <button @click="showAreaForm = false" class="nx-btn-icon">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

            <form :action="editingArea ? '{{ url('users/areas') }}/' + editingArea.id : '{{ route('users.areas.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="editingArea ? 'PUT' : 'POST'">

                <div class="nx-modal-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="nx-label">Nome da Área *</label>
                            <input type="text" name="name" :value="editingArea?.name" required class="nx-input">
                        </div>

                        <div>
                            <label class="nx-label">Responsável</label>
                            <input type="text" name="responsible" :value="editingArea?.responsible" class="nx-input">
                        </div>
                    </div>

                    <div>
                        <label class="nx-label">Descrição da Área</label>
                        <textarea name="description" rows="3" :value="editingArea?.description" class="nx-input"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="nx-label">Orçamento Alocado (KZ)</label>
                            <input type="number" name="budget" step="0.01" :value="editingArea?.budget" class="nx-input">
                        </div>

                        <div>
                            <label class="nx-label">Código Interno</label>
                            <input type="text" name="code" :value="editingArea?.code" class="nx-input">
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" name="is_active" value="1" :checked="editingArea ? editingArea.is_active : true"
                                   class="w-5 h-5 text-accent rounded-xl focus:ring-2 focus:ring-accent/20 transition-all">
                            <span class="text-sm font-bold text-slate-600 group-hover:text-accent transition-colors">Área Activa para alocação</span>
                        </label>
                    </div>
                </div>

                <div class="nx-modal-footer">
                    <button type="button" @click="showAreaForm = false" class="nx-btn nx-btn-secondary">
                        Cancelar
                    </button>
                    <button type="submit" class="nx-btn nx-btn-primary min-w-[120px]">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span x-text="editingArea ? 'Actualizar' : 'Criar Área'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
