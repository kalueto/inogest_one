@extends('layouts.app')
@section('title', 'Bem-vindo ao Inogest-One')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[var(--bg-page)] -m-6">
  <div class="max-w-4xl w-full mx-auto p-8">
    
    <div class="text-center mb-12">
      <div class="inline-flex items-center justify-center w-20 h-20 bg-[var(--nexa-primary)] text-white mb-6" style="border-radius: var(--radius-card);">
        <i class="fas fa-building text-4xl"></i>
      </div>
      <h1 class="text-4xl font-bold text-[var(--text-primary)] mb-3">
        Bem-vindo ao Inogest-One
      </h1>
      <p class="text-lg text-[var(--text-secondary)]">
        Sistema de Gestão Industrial para Economatos e Centros de Produção
      </p>
    </div>

    <x-card padding="p-8" shadow="true">
      <div class="flex items-start gap-6 mb-8">
        <div class="flex-shrink-0">
          <div class="w-16 h-16 bg-gradient-to-br from-[var(--nexa-primary)] to-[var(--nexa-primary-dark)] flex items-center justify-center text-white" style="border-radius: var(--radius-card);">
            <i class="fas fa-bolt text-3xl"></i>
          </div>
        </div>
        <div class="flex-1">
          <h2 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
            Vamos começar a sua jornada
          </h2>
          <p class="text-[var(--text-secondary)] leading-relaxed">
            Como Super Administrador, você tem acesso total ao sistema. 
            Para começar a usar o Inogest-One, você precisa criar a sua primeira empresa.
          </p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="flex items-start gap-3 p-4 bg-[var(--nexa-primary-light)] border border-[var(--nexa-primary)]" style="border-radius: var(--radius-card);">
          <i class="fas fa-check-circle text-[var(--nexa-primary)] text-xl flex-shrink-0 mt-0.5"></i>
          <div>
            <h3 class="font-semibold text-[var(--text-primary)] mb-1">Gestão de Estoque</h3>
            <p class="text-sm text-[var(--text-secondary)]">Controle completo de produtos, lotes e movimentações</p>
          </div>
        </div>

        <div class="flex items-start gap-3 p-4 bg-[var(--nexa-success-light)] border border-[var(--nexa-success)]" style="border-radius: var(--radius-card);">
          <i class="fas fa-money-bill-wave text-[var(--nexa-success)] text-xl flex-shrink-0 mt-0.5"></i>
          <div>
            <h3 class="font-semibold text-[var(--text-primary)] mb-1">Controlo Financeiro</h3>
            <p class="text-sm text-[var(--text-secondary)]">Diário de saldos e gestão de caixa informal</p>
          </div>
        </div>

        <div class="flex items-start gap-3 p-4 bg-[var(--nexa-warning-light)] border border-[var(--nexa-warning)]" style="border-radius: var(--radius-card);">
          <i class="fas fa-file-invoice text-[var(--nexa-warning)] text-xl flex-shrink-0 mt-0.5"></i>
          <div>
            <h3 class="font-semibold text-[var(--text-primary)] mb-1">Faturas e Fornecedores</h3>
            <p class="text-sm text-[var(--text-secondary)]">Gestão completa de entradas e relacionamento com fornecedores</p>
          </div>
        </div>

        <div class="flex items-start gap-3 p-4 bg-[var(--nexa-primary-light)] border border-[var(--nexa-primary)]" style="border-radius: var(--radius-card);">
          <i class="fas fa-chart-bar text-[var(--nexa-primary)] text-xl flex-shrink-0 mt-0.5"></i>
          <div>
            <h3 class="font-semibold text-[var(--text-primary)] mb-1">Relatórios e Análises</h3>
            <p class="text-sm text-[var(--text-secondary)]">Dashboards inteligentes e exportações em PDF/Excel</p>
          </div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('onboarding.create') }}" class="flex-1">
          <x-button variant="primary" size="lg" icon="fas fa-plus" class="w-full justify-center">
            Criar Primeira Empresa
          </x-button>
        </a>
        <a href="{{ route('profile.edit') }}" class="flex-1">
          <x-button variant="secondary" size="lg" icon="fas fa-user" class="w-full justify-center">
            Configurar Perfil
          </x-button>
        </a>
      </div>
    </x-card>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center mt-8">
      <x-card padding="p-6">
        <div class="text-3xl font-bold text-[var(--nexa-primary)] mb-2">100%</div>
        <div class="text-sm text-[var(--text-secondary)]">Código Proprietário</div>
      </x-card>
      <x-card padding="p-6">
        <div class="text-3xl font-bold text-[var(--nexa-success)] mb-2">Multi-Tenant</div>
        <div class="text-sm text-[var(--text-secondary)]">Isolamento Total</div>
      </x-card>
      <x-card padding="p-6">
        <div class="text-3xl font-bold text-[var(--nexa-warning)] mb-2">IA Local</div>
        <div class="text-sm text-[var(--text-secondary)]">Custo Zero</div>
      </x-card>
    </div>

  </div>
</div>
@endsection
