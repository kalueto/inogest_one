<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperationalProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OperationalProfileController extends Controller
{
    /**
     * Listagem dos Perfis Operacionais.
     */
    public function index()
    {
        $profiles = OperationalProfile::withCount('users')->orderBy('name')->get();
        $users = User::orderBy('name')->get(['id', 'name', 'email', 'operational_profile_id']);

        return view('admin.operational-profiles.index', compact('profiles', 'users'));
    }

    /**
     * Atualizar um Perfil Operacional.
     */
    public function update(Request $request, OperationalProfile $operational_profile)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:150',
            'description'    => 'nullable|string',
            'icon'           => 'nullable|string|max:50',
            'color'          => 'nullable|string|max:20',
            'dashboard_type' => 'required|string|max:50',
        ]);

        $operational_profile->update($validated);

        Log::info('OperationalProfile atualizado', [
            'admin_id'   => auth()->id(),
            'profile_id' => $operational_profile->id,
            'slug'       => $operational_profile->slug,
        ]);

        return redirect()->back()->with('success', 'Perfil operacional atualizado com sucesso.');
    }

    /**
     * Atribuir um perfil a um utilizador.
     */
    public function assignUser(Request $request)
    {
        $request->validate([
            'user_id'                => 'required|exists:users,id',
            'operational_profile_id' => 'nullable|exists:operational_profiles,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->operational_profile_id = $request->operational_profile_id;
        $user->save();

        Log::info('Perfil operacional atribuído a utilizador', [
            'admin_id'   => auth()->id(),
            'user_id'    => $user->id,
            'profile_id' => $request->operational_profile_id,
        ]);

        return redirect()->back()->with('success', "Perfil operacional de {$user->name} atualizado.");
    }
}
