@extends('layouts.app')

@section('title', 'Perfil da Empresa')

@section('content')
<div class="space-y-6">

  {{-- Cabeçalho Premium --}}
  <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100/60 relative overflow-hidden">
    <div class="absolute -right-24 -top-24 w-96 h-96 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50/80 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-3 tracking-wide uppercase">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          Configurações do Sistema
        </div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Perfil da Empresa</h1>
        <p class="text-slate-500 mt-2 font-medium max-w-xl">Faça a gestão dos dados da sua empresa e configure a sua identidade visual para relatórios (Exclusivo Planos Premium).</p>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl text-sm font-medium flex items-center gap-3 shadow-sm">
      <div class="bg-green-100 p-1.5 rounded-full">
        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-sm shadow-sm">
      <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('company.settings.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @method('PUT')

    {{-- Coluna Principal: Dados Base --}}
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Dados Base da Empresa
          </h2>
        </div>
        <div class="p-6 md:p-8 space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nome -->
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nome da Empresa <span class="text-red-500">*</span></label>
              <input type="text" name="name" value="{{ old('name', $company->name) }}" required
                     class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
            </div>
            
            <!-- NIF -->
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIF</label>
              <input type="text" name="nif" value="{{ old('nif', $company->nif) }}"
                     class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
            </div>

            <!-- Email -->
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email de Contacto</label>
              <input type="email" name="email" value="{{ old('email', $company->email) }}"
                     class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
            </div>

            <!-- Telefone -->
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Telefone</label>
              <input type="text" name="phone" value="{{ old('phone', $company->phone) }}"
                     class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
            </div>

            <!-- Morada -->
            <div class="md:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sede / Morada Completa</label>
              <textarea name="address" rows="3"
                        class="w-full border border-slate-200 rounded-2xl px-4 py-3 text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">{{ old('address', $company->address) }}</textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Coluna Lateral: Branding e Logos --}}
    <div class="space-y-6">
      
      @if(!$hasPremiumBranding)
      {{-- Card de Lock / Upsell para Planos Base --}}
      <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-6 shadow-lg text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-5 rounded-full blur-xl"></div>
        <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-24 h-24 bg-blue-500 opacity-10 rounded-full blur-xl"></div>
        
        <div class="relative z-10">
          <div class="w-16 h-16 bg-white/10 rounded-2xl mx-auto flex items-center justify-center mb-4 border border-white/20 backdrop-blur-md">
            <svg class="w-8 h-8 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </div>
          <h3 class="text-white font-bold text-lg mb-2">Identidade Visual Premium</h3>
          <p class="text-slate-300 text-sm mb-5 leading-relaxed">
            Faça upgrade para os planos <span class="text-amber-400 font-bold">Prata, Ouro ou Diamante</span> e desbloqueie a opção de anexar o seu logótipo aos relatórios em PDF.
          </p>
          <button type="button" disabled class="w-full py-3 rounded-xl bg-white/10 text-white font-semibold cursor-not-allowed border border-white/10 text-sm">
            Recurso Bloqueado
          </button>
        </div>
      </div>
      @endif

      {{-- Card de Branding --}}
      <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden {{ !$hasPremiumBranding ? 'opacity-60 pointer-events-none grayscale' : '' }}">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
            </svg>
            Branding da Empresa
          </h2>
        </div>
        <div class="p-6 space-y-6">
          
          <!-- Logótipo -->
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Logótipo Oficial</label>
            @if($company->logo)
              <div class="mb-4 p-4 border border-slate-100 rounded-2xl bg-slate-50 flex items-center justify-center">
                <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo da Empresa" class="max-h-24 max-w-full object-contain">
              </div>
            @endif
            <div class="relative">
              <input type="file" name="logo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors">
            </div>
            <p class="text-xs text-slate-400 mt-2">Formatos permitidos: JPG, PNG. Máximo 2MB. Usado no cabeçalho de PDFs.</p>
          </div>

          <!-- Cores -->
          <div class="pt-4 border-t border-slate-100 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Cor Primária (Principal)</label>
              <div class="flex items-center gap-3">
                <input type="color" name="primary_color" value="{{ old('primary_color', $company->settings['primary_color'] ?? '#4f46e5') }}"
                       class="h-10 w-14 rounded cursor-pointer border-0 bg-transparent p-0">
                <span class="text-xs text-slate-500">Usada nos títulos dos relatórios.</span>
              </div>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Cor Secundária</label>
              <div class="flex items-center gap-3">
                <input type="color" name="secondary_color" value="{{ old('secondary_color', $company->settings['secondary_color'] ?? '#64748b') }}"
                       class="h-10 w-14 rounded cursor-pointer border-0 bg-transparent p-0">
                <span class="text-xs text-slate-500">Usada em realces e tabelas.</span>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    {{-- Acções --}}
    <div class="lg:col-span-3 flex items-center justify-end gap-3 pt-6 border-t border-slate-200 mt-4">
      <button type="submit" class="px-8 py-3 text-sm font-bold text-white bg-slate-800 hover:bg-slate-900 rounded-2xl shadow-sm hover:shadow-md transition-all flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Guardar Configurações
      </button>
    </div>
  </form>

</div>
@endsection
