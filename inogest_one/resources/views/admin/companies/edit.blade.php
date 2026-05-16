@extends('layouts.app')

@section('title', 'Editar Empresa')

@section('header', 'Editar Empresa')

@section('content')
<div class="max-w-4xl">

    @if($errors->any())
        <div class="nx-alert nx-alert-danger mb-6">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    <span class="font-bold">Erros de validação:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.companies.update', $company) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Dados Principais --}}
        <div class="nx-card p-8">
            <h3 class="nx-h2 mb-6">Dados da Empresa</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="md:col-span-2">
                    <label class="nx-label">Nome da Empresa *</label>
                    <input type="text" name="name" placeholder="Ex: OKAL Solutions, Lda"
                           value="{{ old('name', $company->name) }}"
                           class="nx-input" required>
                    @error('name')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="nx-label">Slug (URL de Acesso) *</label>
                    <input type="text" name="slug" placeholder="Ex: okal-solutions"
                           value="{{ old('slug', $company->slug) }}"
                           class="nx-input font-mono" required
                           pattern="[a-z0-9-]+"
                           title="Apenas letras minúsculas, números e hífens">
                    <p class="nx-p-subtle mt-1.5 ml-1">Apenas letras minúsculas, números e hífens</p>
                    @error('slug')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="nx-label">Número de Identificação Fiscal (NIF) *</label>
                    <input type="text" name="nif" placeholder="Ex: 123456789"
                           value="{{ old('nif', $company->nif) }}"
                           class="nx-input" required>
                    @error('nif')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="nx-label">E-mail Institucional *</label>
                    <input type="email" name="email" placeholder="Ex: contato@empresa.com"
                           value="{{ old('email', $company->email) }}"
                           class="nx-input" required>
                    @error('email')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="nx-label">Telefone / Contacto</label>
                    <input type="tel" name="phone" placeholder="Ex: +244 923 000 000"
                           value="{{ old('phone', $company->phone) }}"
                           class="nx-input">
                    @error('phone')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6">
                <label class="nx-label">Endereço da Sede / Filial</label>
                <textarea name="address" placeholder="Ex: Rua Rainha Ginga, 123, Luanda" rows="3"
                          class="nx-input">{{ old('address', $company->address) }}</textarea>
                @error('address')
                    <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Configuração do Plano --}}
        <div class="nx-card p-8">
            <h3 class="nx-h2 mb-6">Configuração do Plano SaaS</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div>
                    <label class="nx-label">Selecione o Plano *</label>
                    <select name="plan_name" id="planSelect" class="nx-input" required>
                        <option value="">Selecione...</option>
                        <option value="free" {{ old('plan_name', $company->plan_name) === 'free' ? 'selected' : '' }}>Free (20 itens)</option>
                        <option value="basic" {{ old('plan_name', $company->plan_name) === 'basic' ? 'selected' : '' }}>Basic (50 itens)</option>
                        <option value="premium" {{ old('plan_name', $company->plan_name) === 'premium' ? 'selected' : '' }}>Premium (200 itens)</option>
                        <option value="enterprise" {{ old('plan_name', $company->plan_name) === 'enterprise' ? 'selected' : '' }}>Enterprise (ilimitado)</option>
                    </select>
                    @error('plan_name')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="nx-label">Limite de Itens por Documento *</label>
                    <input type="number" name="plan_item_limit" id="itemLimit" placeholder="Ex: 20"
                           value="{{ old('plan_item_limit', $company->plan_item_limit) }}"
                           class="nx-input"
                           min="1" max="10000" required>
                    @error('plan_item_limit')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $company->is_active) ? 'checked' : '' }}
                           class="w-5 h-5 text-accent rounded-xl focus:ring-2 focus:ring-accent/20 transition-all">
                    <span class="text-sm font-bold text-slate-600 group-hover:text-accent transition-colors">Empresa Activa e Habilitada para Acesso</span>
                </label>
            </div>
        </div>

        {{-- Botões de Ação --}}
        <div class="flex items-center justify-between mt-8">
            <a href="{{ route('admin.companies.index') }}" class="nx-btn nx-btn-secondary">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Cancelar
            </a>
            
            <button type="submit" class="nx-btn nx-btn-primary min-w-[200px]">
                <i data-lucide="save" class="w-5 h-5"></i>
                Actualizar Registo
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const planSelect = document.getElementById('planSelect');
    const itemLimit  = document.getElementById('itemLimit');
    const itemLimitWrapper = itemLimit?.closest('div');

    const planLimits = {
        'free':       20,
        'basic':      50,
        'premium':    200,
        'enterprise': 9999
    };

    const planLabels = {
        'free':       'Free — 20 itens',
        'basic':      'Basic — 50 itens',
        'premium':    'Premium — 200 itens',
        'enterprise': 'Enterprise — Ilimitado (9 999)'
    };

    function applyPlan(plan) {
        if (!plan) return;
        if (planLimits[plan] !== undefined) {
            itemLimit.value = planLimits[plan];
        }
        // Desabilitar o campo de limite para Enterprise (é fixo)
        if (plan === 'enterprise') {
            itemLimit.setAttribute('readonly', 'readonly');
            itemLimit.classList.add('bg-slate-100', 'cursor-not-allowed');
        } else {
            itemLimit.removeAttribute('readonly');
            itemLimit.classList.remove('bg-slate-100', 'cursor-not-allowed');
        }
    }

    if (planSelect) {
        planSelect.addEventListener('change', function() {
            applyPlan(this.value);
        });

        // Aplica no carregamento inicial
        applyPlan(planSelect.value);
    }
});
</script>
@endpush
@endsection
