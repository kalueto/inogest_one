<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        // O index será gerido pela tab de áreas no UserController
        return redirect()->route('users.index', ['tab' => 'areas']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsible_id' => 'nullable|exists:users,id',
            'budget' => 'required|numeric|min:0',
        ]);

        Area::create($validated);

        return back()->with('success', 'Área criada com sucesso!');
    }

    public function update(Request $request, Area $area)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsible_id' => 'nullable|exists:users,id',
            'budget' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $area->update($validated);

        return back()->with('success', 'Área atualizada com sucesso!');
    }

    public function destroy(Area $area)
    {
        if ($area->users()->count() > 0) {
            return back()->with('error', 'Não é possível eliminar uma área que contém utilizadores ativos.');
        }

        $area->delete();

        return back()->with('success', 'Área eliminada com sucesso!');
    }
}
