@extends('layouts.app')

@section('title', 'Backup & Recuperação')

@section('header', 'Backup & Recuperação')

@section('content')
<div class="max-w-7xl">
    {{-- Estatísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600 mb-1">Total de Backups</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600 mb-1">Tamanho Total</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($stats['total_size'] / 1024 / 1024, 2) }} MB</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600 mb-1">Ações Rápidas</p>
                    <button onclick="document.getElementById('createBackupModal').classList.remove('hidden')" class="mt-2 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-white text-sm font-medium hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Criar Backup
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Filtros</h3>
        
        <form method="GET" action="{{ route('admin.backups.index') }}" class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-slate-700 mb-1">Empresa</label>
                <select name="company_id" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">Todas as Empresas</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ $companyId == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-lg text-white font-medium hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    {{-- Lista de Backups --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Backups Disponíveis</h3>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200">
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Empresa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Nome do Backup</th>
                        <th class="px-4 py-3 text-right text-xs font-bold text-slate-600 uppercase">Tamanho</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-slate-600 uppercase">Data de Criação</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-slate-600 uppercase">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $backup)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">
                            {{ $backup['company']->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 font-mono">{{ $backup['name'] }}</td>
                        <td class="px-4 py-3 text-sm text-right font-mono">{{ number_format($backup['size'] / 1024 / 1024, 2) }} MB</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ date('Y-m-d H:i:s', $backup['created_at']) }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Download --}}
                                <form method="POST" action="{{ route('admin.backups.download') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="backup_path" value="{{ $backup['path'] }}">
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Download
                                    </button>
                                </form>

                                {{-- Restaurar --}}
                                <button onclick="confirmRestore('{{ $backup['path'] }}', '{{ $backup['company']->name ?? 'N/A' }}')" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition-colors">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Restaurar
                                </button>

                                {{-- Excluir --}}
                                <button onclick="confirmDelete('{{ $backup['path'] }}', '{{ $backup['name'] }}')" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-lg hover:bg-red-700 transition-colors">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Excluir
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500 text-sm">
                            Nenhum backup encontrado
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal: Criar Backup --}}
<div id="createBackupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Criar Novo Backup</h3>
        
        <form method="POST" action="{{ route('admin.backups.create') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Selecionar Empresa</label>
                <select name="company_id" required class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Escolha uma empresa...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('createBackupModal').classList.add('hidden')" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition-colors">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Criar Backup
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Form oculto para restaurar --}}
<form id="restoreForm" method="POST" action="{{ route('admin.backups.restore') }}" class="hidden">
    @csrf
    <input type="hidden" name="backup_path" id="restoreBackupPath">
</form>

{{-- Form oculto para excluir --}}
<form id="deleteForm" method="POST" action="{{ route('admin.backups.destroy') }}" class="hidden">
    @csrf
    @method('DELETE')
    <input type="hidden" name="backup_path" id="deleteBackupPath">
</form>

@push('scripts')
<script>
function confirmRestore(path, companyName) {
    if (confirm(`Tem certeza que deseja restaurar o backup da empresa "${companyName}"?\n\nISTO IRÁ SUBSTITUIR TODOS OS DADOS ATUAIS!`)) {
        document.getElementById('restoreBackupPath').value = path;
        document.getElementById('restoreForm').submit();
    }
}

function confirmDelete(path, name) {
    if (confirm(`Tem certeza que deseja excluir o backup "${name}"?\n\nEsta ação não pode ser desfeita!`)) {
        document.getElementById('deleteBackupPath').value = path;
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endpush
@endsection
