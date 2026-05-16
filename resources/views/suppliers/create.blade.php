{{-- resources/views/suppliers/create.blade.php --}}
{{-- Formulário de Criação de Fornecedor --}}

@extends('layouts.app')

@section('title', 'Novo Fornecedor')

@section('header', 'Novo Fornecedor')

@section('content')
<div class="max-w-4xl">

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 mb-6 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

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

    <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Campo de seleção de empresa para Super Admin --}}
        @if(auth()->user()->isSuperAdmin())
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
            <label class="block text-sm font-medium text-blue-900 mb-2">
                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                Super Admin: Selecione a Empresa *
            </label>
            <select name="company_id" id="company_id" class="w-full rounded-lg border-blue-300 focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                <option value="">Selecione a empresa...</option>
                @foreach(\App\Models\Company::orderBy('name')->get() as $company)
                    <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->name }} ({{ $company->nif }})
                    </option>
                @endforeach
            </select>
            @error('company_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        @endif

        {{-- Dados Principais --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Dados Principais</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Razão Social / Nome da Empresa *</label>
                    <input type="text" name="company_name" placeholder="Ex: OKAL Solutions, Lda"
                           value="{{ old('company_name') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           required>
                    @error('company_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">NIF</label>
                    <input type="text" name="nif" placeholder="Ex: 123456789"
                           value="{{ old('nif') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           maxlength="50">
                    @error('nif')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                    <input type="email" name="email" placeholder="Ex: contato@empresa.com"
                           value="{{ old('email') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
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

        {{-- Dados Bancários --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Dados Bancários (Opcional)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Banco</label>
                    <input type="text" name="bank_name" placeholder="Ex: BAI, BFA, Standard Bank"
                           value="{{ old('bank_name') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('bank_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Agência</label>
                    <input type="text" name="agency" placeholder="Ex: 0001"
                           value="{{ old('agency') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('agency')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Conta Corrente</label>
                    <input type="text" name="account" placeholder="Ex: 1234567890"
                           value="{{ old('account') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @error('account')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Dígito da Conta</label>
                    <input type="text" name="account_digit" placeholder="Ex: 12"
                           value="{{ old('account_digit') }}"
                           class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                           maxlength="10">
                    @error('account_digit')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Observações --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Observações</h3>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Observações</label>
                <textarea name="notes" placeholder="Informações adicionais sobre o fornecedor..." rows="3"
                          class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Botões de Ação --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-50 transition-colors">
                Cancelar
            </a>
            
            <button type="submit" class="inline-flex items-center px-8 py-3 bg-green-600 border border-transparent rounded-lg text-white font-bold hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Cadastrar Fornecedor
            </button>
        </div>
    </form>
</div>
@endsection
