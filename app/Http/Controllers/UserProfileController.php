<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        return redirect()->route('users.index', ['tab' => 'profiles']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'access_level' => 'required|in:user,manager',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
        ]);

        Profile::create($validated);

        return back()->with('success', 'Perfil de acesso criado com sucesso!');
    }

    public function update(Request $request, Profile $user_profile)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'access_level' => 'required|in:user,manager',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'is_active' => 'required|boolean',
        ]);

        $user_profile->update($validated);

        return back()->with('success', 'Perfil atualizado com sucesso!');
    }

    public function permissions(Profile $profile)
    {
        return response()->json([
            'permissions' => $profile->permissions ?? []
        ]);
    }

    public function destroy(Profile $user_profile)
    {
        if ($user_profile->users()->count() > 0) {
            return back()->with('error', 'Não é possível eliminar um perfil que possui utilizadores associados.');
        }

        $user_profile->delete();

        return back()->with('success', 'Perfil eliminado com sucesso!');
    }
}
