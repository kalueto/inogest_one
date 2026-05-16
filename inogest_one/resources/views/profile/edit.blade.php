@extends('layouts.app')

@section('title', 'Perfil do Utilizador')

@section('header', 'Configurações de Perfil')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    {{-- Informações do Perfil --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Informações de Conta</h3>
            <p class="text-xs text-slate-500 mt-1">Actualize o seu nome e endereço de email principal.</p>
        </div>
        <div class="p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>

    {{-- Segurança / Senha --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Segurança da Conta</h3>
                <p class="text-xs text-slate-500 mt-1">Garanta que a sua palavra-passe é forte e segura.</p>
            </div>
        </div>
        <div class="p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>

    {{-- Eliminar Conta --}}
    <div class="bg-rose-50 rounded-3xl border border-rose-100 overflow-hidden">
        <div class="p-8 border-b border-rose-100 bg-rose-100/30">
            <h3 class="text-sm font-black text-rose-900 uppercase tracking-tight">Zona de Perigo</h3>
            <p class="text-xs text-rose-600 mt-1">Uma vez eliminada, todos os dados serão permanentemente removidos.</p>
        </div>
        <div class="p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

</div>
@endsection
