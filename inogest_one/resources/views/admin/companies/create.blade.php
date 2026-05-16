@extends('layouts.app')

@section('title', 'Nova Empresa')

@section('header', 'Nova Empresa')

@section('content')
<div class="max-w-4xl">

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">Erros de validação:</span>
            </div>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.companies.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Dados Principais --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Dados Principais</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nome da Empresa *</label>
                    <input type="text" name="name" placeholder="Ex: OKAL Solutions, Lda"
                           value="{{ old('name') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Slug (URL) *</label>
                    <input type="text" name="slug" placeholder="Ex: okal-solutions"
                           value="{{ old('slug') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm font-mono"
                           required
                           pattern="[a-z0-9-]+"
                           title="Apenas letras minúsculas, números e hífens">
                    <p class="text-xs text-slate-500 mt-1">Apenas letras minúsculas, números e hífens</p>
                    @error('slug')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">NIF *</label>
                    <input type="text" name="nif" placeholder="Ex: 123456789"
                           value="{{ old('nif') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           required>
                    @error('nif')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">E-mail *</label>
                    <input type="email" name="email" placeholder="Ex: contato@empresa.com"
                           value="{{ old('email') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Telefone</label>
                    <input type="tel" name="phone" placeholder="Ex: +244 923 000 000"
                           value="{{ old('phone') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Endereço</label>
                <textarea name="address" placeholder="Ex: Rua Rainha Ginga, 123, Luanda" rows="2"
                          class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Configuração do Plano --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Configuração do Plano</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Plano *</label>
                    <select name="plan_name" id="planSelect" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                        <option value="">Selecione...</option>
                        <option value="free" {{ old('plan_name') === 'free' ? 'selected' : '' }}>Free (20 itens)</option>
                        <option value="basic" {{ old('plan_name') === 'basic' ? 'selected' : '' }}>Basic (50 itens)</option>
                        <option value="premium" {{ old('plan_name') === 'premium' ? 'selected' : '' }}>Premium (200 itens)</option>
                        <option value="enterprise" {{ old('plan_name') === 'enterprise' ? 'selected' : '' }}>Enterprise (ilimitado)</option>
                    </select>
                    @error('plan_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Limite de Itens por Fatura *</label>
                    <input type="number" name="plan_item_limit" id="itemLimit" placeholder="Ex: 20"
                           value="{{ old('plan_item_limit', 20) }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           min="1" max="1000" required>
                    @error('plan_item_limit')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <span class="text-sm font-medium text-slate-700">Empresa Ativa</span>
                </label>
            </div>
        </div>

        {{-- Botões de Ação --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.companies.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-50 transition-colors">
                Cancelar
            </a>
            
            <button type="submit" class="inline-flex items-center px-8 py-3 bg-blue-600 border border-transparent rounded-lg text-white font-bold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Cadastrar Empresa
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const planSelect = document.getElementById('planSelect');
    const itemLimit = document.getElementById('itemLimit');

    const planLimits = {
        'free': 20,
        'basic': 50,
        'premium': 200,
        'enterprise': 1000
    };

    planSelect.addEventListener('change', function() {
        if (this.value && planLimits[this.value]) {
            itemLimit.value = planLimits[this.value];
        }
    });
});
</script>
@endpush
@endsection
