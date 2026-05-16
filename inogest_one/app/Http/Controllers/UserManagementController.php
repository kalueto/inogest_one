<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Models\Area;
use App\Models\OperationalProfile;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasPermission('gerir_utilizadores')
                && !auth()->user()->isAdmin()) {
                abort(403, 'Sem permissão para gerir utilizadores.');
            }
            return $next($request);
        });
    }

    private function getCurrentCompanyId(): ?string
    {
        if (auth()->user()->isSuperAdmin()) {
            return session('selected_company_id');
        }
        return auth()->user()->company_id;
    }

    // ── INDEX: dashboard com tabs ─────────────────────────────────────
    public function index(Request $request)
    {
        $companyId = $this->getCurrentCompanyId();
        $tab = $request->get('tab', 'utilizadores');

        $users    = User::with(['profile', 'area', 'operationalProfile'])
                        ->when($companyId, fn($q) => $q->where('company_id', $companyId))
                        ->orderBy('name')
                        ->get();

        $profiles = Profile::with('users')
                           ->when($companyId, fn($q) => $q->where('company_id', $companyId))
                           ->orderBy('name')
                           ->get();

        $areas    = Area::withCount('users')
                        ->when($companyId, fn($q) => $q->where('company_id', $companyId))
                        ->orderBy('name')
                        ->get();

        $operationalProfiles = OperationalProfile::orderBy('name')->get();
        $allCompanies        = auth()->user()->isSuperAdmin() ? Company::orderBy('name')->get() : collect([]);

        // Stats
        $stats = [
            'total_users'    => $users->count(),
            'active_users'   => $users->where('is_active', true)->count(),
            'total_profiles' => $profiles->count(),
            'total_areas'    => $areas->count(),
        ];

        return view('users.index', compact(
            'users', 'profiles', 'areas', 'stats', 'tab', 'operationalProfiles', 'allCompanies'
        ));
    }

    // ══════════════════════════════════════════════════════════════════
    // UTILIZADORES
    // ══════════════════════════════════════════════════════════════════

    public function storeUser(Request $request)
    {
        $companyId = $this->getCurrentCompanyId();

        $rules = [
            'name'                   => 'required|string|max:100',
            'email'                  => [
                'required', 'email',
                $companyId
                    ? Rule::unique('users')->where(fn($q) => $q->where('company_id', $companyId))
                    : Rule::unique('users'),
            ],
            'role'                   => 'required|in:admin,gestor,operador,visualizador',
            'profile_id'             => 'nullable|uuid|exists:profiles,id',
            'area_id'                => 'nullable|uuid|exists:areas,id',
            'operational_profile_id' => 'nullable|uuid|exists:operational_profiles,id',
            'phone'                  => 'nullable|string|max:30',
            'position'               => 'nullable|string|max:100',
            'department'             => 'nullable|string|max:100',
            'permissions'            => 'nullable|array',
            'permissions.*'          => 'string|in:' . implode(',', array_keys(Profile::$availablePermissions)),
            'is_active'              => 'boolean',
            'password'               => 'nullable|string|min:6',
        ];

        if (auth()->user()->isSuperAdmin()) {
            $rules['company_id'] = 'required|exists:companies,id';
        }

        $validated = $request->validate($rules);

        // Se for Super Admin, o companyId vem do formulário, senão vem da sessão/user
        $targetCompanyId = auth()->user()->isSuperAdmin() ? $validated['company_id'] : $companyId;

        // Senha temporária baseada na empresa ou inserida manualmente
        $tempPassword = $request->filled('password') ? $request->password : 'Inogest@' . date('Y');

        DB::transaction(function () use ($validated, $targetCompanyId, $tempPassword) {
            if ($targetCompanyId) app()->instance('current_company_id', $targetCompanyId);

            User::create([
                'company_id'             => $targetCompanyId,
                'name'                   => $validated['name'],
                'email'                  => $validated['email'],
                'password'               => Hash::make($tempPassword),
                'role'                   => $validated['role'],
                'profile_id'             => $validated['profile_id'] ?? null,
                'area_id'                => $validated['area_id'] ?? null,
                'operational_profile_id' => $validated['operational_profile_id'] ?? null,
                'phone'                  => $validated['phone'] ?? null,
                'position'               => $validated['position'] ?? null,
                'department'             => $validated['department'] ?? null,
                'permissions'            => $validated['permissions'] ?? [],
                'is_active'              => $request->boolean('is_active', true),
            ]);
        });

        return redirect()
            ->route('users.index', ['tab' => 'utilizadores'])
            ->with('success', "✅ Utilizador {$validated['name']} criado com sucesso! | Email: {$validated['email']} | Senha temporária: {$tempPassword}");
    }

    public function updateUser(Request $request, User $user)
    {
        $companyId = $this->getCurrentCompanyId();

        $rules = [
            'name'                   => 'required|string|max:100',
            'email'                  => [
                'required', 'email',
                $companyId
                    ? Rule::unique('users')
                        ->where(fn($q) => $q->where('company_id', $companyId))
                        ->ignore($user->id)
                    : Rule::unique('users')->ignore($user->id),
            ],
            'role'                   => 'required|in:admin,gestor,operador,visualizador',
            'profile_id'             => 'nullable|uuid|exists:profiles,id',
            'area_id'                => 'nullable|uuid|exists:areas,id',
            'operational_profile_id' => 'nullable|uuid|exists:operational_profiles,id',
            'phone'                  => 'nullable|string|max:30',
            'position'               => 'nullable|string|max:100',
            'department'             => 'nullable|string|max:100',
            'permissions'            => 'nullable|array',
            'permissions.*'          => 'string|in:' . implode(',', array_keys(Profile::$availablePermissions)),
            'is_active'              => 'boolean',
        ];

        if (auth()->user()->isSuperAdmin()) {
            $rules['company_id'] = 'required|exists:companies,id';
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name'                   => $validated['name'],
            'email'                  => $validated['email'],
            'role'                   => $validated['role'],
            'profile_id'             => $validated['profile_id'] ?? null,
            'area_id'                => $validated['area_id'] ?? null,
            'operational_profile_id' => $validated['operational_profile_id'] ?? null,
            'phone'                  => $validated['phone'] ?? null,
            'position'               => $validated['position'] ?? null,
            'department'             => $validated['department'] ?? null,
            'permissions'            => $validated['permissions'] ?? [],
            'is_active'              => $request->boolean('is_active', true),
        ];

        if (auth()->user()->isSuperAdmin()) {
            $updateData['company_id'] = $validated['company_id'];
        }

        $user->update($updateData);

        return redirect()
            ->route('users.index', ['tab' => 'utilizadores'])
            ->with('success', 'Utilizador actualizado com sucesso!');
    }

    public function toggleUserStatus(User $user)
    {
        // Não permite desactivar o próprio utilizador
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' =>
                'Não podes desactivar a tua própria conta.']);
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activado' : 'desactivado';

        return back()->with('success',
            "Utilizador {$status} com sucesso!");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' =>
                'Não podes eliminar a tua própria conta.']);
        }
        $user->delete();
        return redirect()
            ->route('users.index', ['tab' => 'utilizadores'])
            ->with('success', 'Utilizador removido.');
    }

    // ══════════════════════════════════════════════════════════════════
    // PERFIS
    // ══════════════════════════════════════════════════════════════════

    public function storeProfile(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'role'        => 'required|in:admin,gestor,operador,visualizador',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|in:'
                . implode(',', array_keys(Profile::$availablePermissions)),
            'is_active'   => 'boolean',
        ]);

        $companyId = $this->getCurrentCompanyId();
        if ($companyId) app()->instance('current_company_id', $companyId);

        Profile::create([
            'company_id'  => $companyId,
            'created_by'  => auth()->id(),
            'name'        => $validated['name'],
            'role'        => $validated['role'],
            'description' => $validated['description'] ?? null,
            'permissions' => $validated['permissions'] ?? [],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index', ['tab' => 'perfis'])
            ->with('success', 'Perfil criado com sucesso!');
    }

    public function updateProfile(Request $request, Profile $profile)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'role'        => 'required|in:admin,gestor,operador,visualizador',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|in:'
                . implode(',', array_keys(Profile::$availablePermissions)),
            'is_active'   => 'boolean',
        ]);

        $profile->update([
            'name'        => $validated['name'],
            'role'        => $validated['role'],
            'description' => $validated['description'] ?? null,
            'permissions' => $validated['permissions'] ?? [],
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index', ['tab' => 'perfis'])
            ->with('success', 'Perfil actualizado com sucesso!');
    }

    public function destroyProfile(Profile $profile)
    {
        if ($profile->users()->count() > 0) {
            return back()->withErrors(['error' =>
                'Não é possível eliminar um perfil com utilizadores associados.']);
        }
        $profile->delete();
        return redirect()
            ->route('users.index', ['tab' => 'perfis'])
            ->with('success', 'Perfil removido.');
    }

    // ══════════════════════════════════════════════════════════════════
    // ÁREAS
    // ══════════════════════════════════════════════════════════════════

    public function storeArea(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'responsible' => 'nullable|string|max:200',
            'budget'      => 'nullable|numeric|min:0',
            'code'        => 'nullable|string|max:50',
            'is_active'   => 'boolean',
        ]);

        $companyId = $this->getCurrentCompanyId();
        if ($companyId) app()->instance('current_company_id', $companyId);

        Area::create([
            'company_id'  => $companyId,
            'created_by'  => auth()->id(),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'responsible' => $validated['responsible'] ?? null,
            'budget'      => $validated['budget'] ?? 0,
            'code'        => $validated['code'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index', ['tab' => 'areas'])
            ->with('success', 'Área criada com sucesso!');
    }

    public function updateArea(Request $request, Area $area)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'responsible' => 'nullable|string|max:200',
            'budget'      => 'nullable|numeric|min:0',
            'code'        => 'nullable|string|max:50',
            'is_active'   => 'boolean',
        ]);

        $area->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'responsible' => $validated['responsible'] ?? null,
            'budget'      => $validated['budget'] ?? 0,
            'code'        => $validated['code'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('users.index', ['tab' => 'areas'])
            ->with('success', 'Área actualizada com sucesso!');
    }

    public function destroyArea(Area $area)
    {
        if ($area->users()->count() > 0) {
            return back()->withErrors(['error' =>
                'Não é possível eliminar uma área com utilizadores associados.']);
        }
        $area->delete();
        return redirect()
            ->route('users.index', ['tab' => 'areas'])
            ->with('success', 'Área removida.');
    }
}
