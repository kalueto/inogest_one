{{-- resources/views/suppliers/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Fornecedores')

@section('content')
<div class="space-y-6">

  {{-- Cabeçalho Premium --}}
  <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100/60 relative overflow-hidden">
    
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50/80 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-3 tracking-wide uppercase">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          Módulo de Compras
        </div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Fornecedores</h1>
        <p class="text-slate-500 mt-2 font-medium max-w-xl">Gerencie o cadastro e os contactos das empresas parceiras e fornecedores.</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <a href="{{ route('suppliers.create') }}" class="group relative px-5 py-3 bg-blue-600 text-white font-semibold rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-md shadow-blue-500/25 hover:shadow-xl hover:shadow-blue-500/40 hover:-translate-y-0.5 flex items-center justify-center gap-2 overflow-hidden">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Novo Fornecedor
        </a>
      </div>
    </div>
  </div>

  {{-- Filtros e Busca --}}
  <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
    <form action="{{ route('suppliers.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center">
      <div class="relative w-full md:flex-1">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
          <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </div>
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nome, NIF ou email..." 
               class="w-full pl-12 pr-4 py-3 rounded-2xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm outline-none text-slate-700 font-medium">
      </div>
      <button type="submit" class="w-full md:w-auto px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-2xl transition-colors shadow-sm">
        Pesquisar
      </button>
    </form>
  </div>

  {{-- Alertas --}}
  @if(session()->has('success'))
    <x-alert type="success" :message="session('success')" />
  @endif
  @if(session()->has('error'))
    <x-alert type="error" :message="session('error')" />
  @endif

  {{-- Tabela de Fornecedores Premium --}}
  <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="p-2 bg-white rounded-lg shadow-sm border border-slate-200 text-slate-500">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
        <h2 class="text-lg font-bold text-slate-800">Diretório de Fornecedores</h2>
      </div>
    </div>

    @if($suppliers->isEmpty())
      <div class="text-center py-16 px-4">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 shadow-inner">
          <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
        </div>
        <h3 class="text-slate-800 font-semibold mb-1">Nenhum fornecedor encontrado</h3>
        <p class="text-slate-500 text-sm max-w-sm mx-auto mb-4">Adicione empresas parceiras para facilitar as suas requisições de compra.</p>
        <a href="{{ route('suppliers.create') }}" class="text-blue-600 hover:text-blue-800 font-medium">Cadastrar primeiro fornecedor &rarr;</a>
      </div>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-500 uppercase bg-slate-50/80">
          <tr>
            <th class="px-6 py-4 font-semibold tracking-wider">Fornecedor</th>
            <th class="px-6 py-4 font-semibold tracking-wider">NIF</th>
            <th class="px-6 py-4 font-semibold tracking-wider">Contacto</th>
            <th class="px-6 py-4 font-semibold tracking-wider">Status</th>
            <th class="px-6 py-4 font-semibold tracking-wider text-right">Acções</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($suppliers as $supplier)
          <tr class="hover:bg-slate-50/80 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-50 flex items-center justify-center text-blue-600 font-bold shadow-sm border border-blue-200/50 shrink-0">
                  {{ strtoupper(substr($supplier->company_name, 0, 1)) }}
                </div>
                <div>
                  <div class="font-bold text-slate-800">{{ $supplier->company_name }}</div>
                  @if($supplier->phone)
                    <div class="text-sm font-medium text-slate-500 flex items-center gap-1 mt-0.5">
                      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                      </svg>
                      {{ $supplier->phone }}
                    </div>
                  @endif
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-mono font-medium text-xs border border-slate-200">
                {{ $supplier->nif ?? 'N/D' }}
              </span>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm font-medium text-slate-700">{{ $supplier->email ?? 'Sem email' }}</div>
              @if($supplier->address)
                <div class="text-xs text-slate-500 truncate max-w-[200px] mt-1" title="{{ $supplier->address }}">{{ $supplier->address }}</div>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if($supplier->is_active)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium text-xs border border-emerald-100">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  Ativo
                </span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-medium text-xs border border-slate-200">
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                  Inativo
                </span>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('suppliers.edit', $supplier) }}" 
                   class="p-2 rounded-xl text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 tooltip" title="Editar">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </a>
                <a href="{{ route('suppliers.show', $supplier) }}" 
                   class="p-2 rounded-xl text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100 tooltip" title="Detalhes">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </a>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    
    @if($suppliers->hasPages())
      <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $suppliers->links() }}
      </div>
    @endif
    @endif
  </div>

  {{-- Resumo --}}
  <div class="flex items-center justify-between text-sm text-slate-500 px-2">
    <div>
      @if($suppliers->total() > 0)
        Mostrando {{ $suppliers->firstItem() }} a {{ $suppliers->lastItem() }} de {{ $suppliers->total() }} fornecedores
      @endif
    </div>
    <div class="font-medium">
      {{ $suppliers->getCollection()->where('is_active', true)->count() }} ativos
      <span class="mx-2 text-slate-300">•</span>
      {{ $suppliers->getCollection()->where('is_active', false)->count() }} inativos
    </div>
  </div>
</div>
@endsection

