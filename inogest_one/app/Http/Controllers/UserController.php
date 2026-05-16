<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Dashboard de Gestão com Abas
     */
    public function index(Request $request)
    {
        $currentTab = $request->get('tab', 'users');

        $users = User::with(['profile', 'area'])->orderBy('name', 'asc')->get();
        $profiles = Profile::orderBy('name', 'asc')->get();
        $areas = Area::with('responsible')->orderBy('name', 'asc')->get();

        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'total_profiles' => Profile::count(),
            'total_areas' => Area::count(),
        ];

        // Lista mestra de permissões para os formulários
        $allPermissions = [
            'create_products' => 'Criar Produtos',
            'edit_products' => 'Editar Produtos',
            'delete_products' => 'Eliminar Produtos',
            'manage_stock' => 'Gerir Stock',
            'approve_requisitions' => 'Aprovar Requisições',
            'manage_balances' => 'Gerir Balanços',
            'generate_reports' => 'Gerar Relatórios',
            'manage_users' => 'Gerir Utilizadores',
            'config_system' => 'Configuração do Sistema',
            'view_dashboard' => 'Ver Dashboard',
            'export_data' => 'Exportar Dados',
            'manage_profiles' => 'Gerir Perfis',
            'manage_areas' => 'Gerir Áreas',
        ];

        return view('users.index', compact('users', 'profiles', 'areas', 'stats', 'currentTab', 'allPermissions'));
    }

    /**
     * Criar/Convidar Utilizador
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'profile_id' => 'required|exists:profiles,id',
            'area_id' => 'required|exists:areas,id',
            'phone' => 'nullable|string',
            'job_title' => 'nullable|string',
            'department_name' => 'nullable|string',
            'permissions' => 'nullable|array',
        ]);

        // Senha temporária padrão
        $tempPassword = 'Inogest@2026';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($tempPassword),
            'profile_id' => $validated['profile_id'],
            'area_id' => $validated['area_id'],
            'phone' => $validated['phone'],
            'job_title' => $validated['job_title'],
            'department_name' => $validated['department_name'],
            'permissions' => $validated['permissions'] ?? [],
            'status' => 'active',
            'role' => Profile::find($validated['profile_id'])->access_level, // Sincroniza role antiga
            'company_id' => auth()->user()->company_id,
        ]);

        return redirect()->route('users.index')
            ->with('success', "Utilizador {$user->name} convidado com sucesso! Senha temporária: {$tempPassword}");
    }

    /**
     * Atualizar Utilizador
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'profile_id' => 'required|exists:profiles,id',
            'area_id' => 'required|exists:areas,id',
            'phone' => 'nullable|string',
            'job_title' => 'nullable|string',
            'department_name' => 'nullable|string',
            'permissions' => 'nullable|array',
            'status' => 'required|in:active,inactive',
        ]);

        $user->update($validated);
        
        // Atualiza role antiga para compatibilidade
        $user->role = $user->profile->access_level;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Utilizador atualizado com sucesso!');
    }

    /**
     * Ativar/Desativar Utilizador
     */
    public function toggleStatus(User $user)
    {
        $user->status = ($user->status === 'active') ? 'inactive' : 'active';
        $user->save();

        return back()->with('success', 'Estado do utilizador alterado com sucesso!');
    }

    /**
     * Formulário de Novo Utilizador
     */
    public function create()
    {
        $profiles = Profile::orderBy('name')->get();
        $areas = Area::orderBy('name')->get();
        $allPermissions = $this->getAllPermissions();
        return view('users.create', compact('profiles', 'areas', 'allPermissions'));
    }

    /**
     * Formulário de Edição de Utilizador
     */
    public function edit(User $user)
    {
        $profiles = Profile::orderBy('name')->get();
        $areas = Area::orderBy('name')->get();
        $allPermissions = $this->getAllPermissions();
        return view('users.edit', compact('user', 'profiles', 'areas', 'allPermissions'));
    }

    /**
     * Auxiliar para obter todas as permissões
     */
    private function getAllPermissions()
    {
        return [
            'create_products' => 'Criar Produtos',
            'edit_products' => 'Editar Produtos',
            'delete_products' => 'Eliminar Produtos',
            'manage_stock' => 'Gerir Stock',
            'approve_requisitions' => 'Aprovar Requisições',
            'manage_balances' => 'Gerir Balanços',
            'generate_reports' => 'Gerar Relatórios',
            'manage_users' => 'Gerir Utilizadores',
            'config_system' => 'Configuração do Sistema',
            'view_dashboard' => 'Ver Dashboard',
            'export_data' => 'Exportar Dados',
            'manage_profiles' => 'Gerir Perfis',
            'manage_areas' => 'Gerir Áreas',
        ];
    }

    /**
     * Eliminar Utilizador (Apenas se não for o próprio)
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Não pode eliminar o seu próprio utilizador.');
        }

        $user->delete();

        return back()->with('success', 'Utilizador eliminado com sucesso!');
    }
}
