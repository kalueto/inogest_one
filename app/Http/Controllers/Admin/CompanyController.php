<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    /**
     * Listar todas as empresas
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $plan = $request->get('plan', '');

        $companies = Company::query()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('nif', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->when($status === 'active', fn($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn($q) => $q->where('is_active', false))
            ->when($plan, fn($q) => $q->where('plan_name', $plan))
            ->withCount(['users', 'invoices', 'products'])
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Company::count(),
            'active' => Company::where('is_active', true)->count(),
            'inactive' => Company::where('is_active', false)->count(),
        ];

        return view('admin.companies.index', compact('companies', 'stats', 'search', 'status', 'plan'));
    }

    /**
     * Exibir detalhes da empresa
     */
    public function show(Company $company)
    {
        $company->load(['users' => function($q) {
            $q->orderBy('created_at', 'desc');
        }]);

        $stats = [
            'users' => $company->users()->count(),
            'invoices' => $company->invoices()->count(),
            'products' => $company->products()->count(),
            'movements' => $company->movements()->count(),
            'suppliers' => $company->suppliers()->count(),
        ];

        return view('admin.companies.show', compact('company', 'stats'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        return view('admin.companies.create');
    }

    /**
     * Armazenar nova empresa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'slug'           => 'required|string|max:255|unique:companies,slug|regex:/^[a-z0-9-]+$/',
            'nif'            => 'required|string|max:50|unique:companies,nif',
            'email'          => 'required|email|max:255|unique:companies,email',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'plan_name'      => 'required|in:free,basic,premium,enterprise',
            'plan_item_limit'=> 'required|integer|min:1|max:99999',
            'is_active'      => 'boolean',
        ]);

        // Sincronizar campo plan com plan_name
        $validated['plan'] = $validated['plan_name'];

        // Auto-definir limite padrão por plano se não especificado
        $validated['plan_item_limit'] = $this->resolvePlanLimit(
            $validated['plan_name'],
            $validated['plan_item_limit']
        );

        DB::transaction(function () use ($validated) {
            $company = Company::create($validated);
            $this->recordSubscription($company);
            AuditService::recordCreated($company, 'Empresa criada pelo Super Admin');
        });

        return redirect()->route('admin.companies.index')
            ->with('success', 'Empresa cadastrada com sucesso!');
    }

    /**
     * Formulário de edição
     */
    public function edit(Company $company)
    {
        return view('admin.companies.edit', compact('company'));
    }

    /**
     * Atualizar empresa
     */
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'slug'           => 'required|string|max:255|unique:companies,slug,' . $company->id . '|regex:/^[a-z0-9-]+$/',
            'nif'            => 'required|string|max:50|unique:companies,nif,' . $company->id,
            'email'          => 'required|email|max:255|unique:companies,email,' . $company->id,
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:500',
            'plan_name'      => 'required|in:free,basic,premium,enterprise',
            'plan_item_limit'=> 'required|integer|min:1|max:99999',
            'is_active'      => 'boolean',
        ]);

        // Sincronizar campo plan com plan_name
        $validated['plan'] = $validated['plan_name'];

        // Auto-definir limite padrão por plano
        $validated['plan_item_limit'] = $this->resolvePlanLimit(
            $validated['plan_name'],
            $validated['plan_item_limit']
        );

        DB::transaction(function () use ($validated, $company) {
            $before = $company->getAttributes();
            $oldPlan = $company->plan_name;

            $company->update($validated);

            // Se o plano mudou, registar nova subscrição
            if ($oldPlan !== $company->fresh()->plan_name) {
                $this->recordSubscription($company->fresh(), 'Upgrade/Alteração de plano pelo Super Admin');
            }

            AuditService::recordUpdated($company, $before, 'Empresa atualizada pelo Super Admin');
        });

        return redirect()->route('admin.companies.show', $company)
            ->with('success', 'Empresa atualizada com sucesso! Plano: ' . strtoupper($validated['plan_name']));
    }

    /**
     * Exclusão lógica (soft delete)
     */
    public function destroy(Company $company)
    {
        DB::transaction(function () use ($company) {
            // Desativar empresa ao invés de deletar
            $before = $company->getAttributes();
            $company->update(['is_active' => false]);

            // Registrar auditoria
            AuditService::recordUpdated($company, $before, 'Empresa desativada pelo Super Admin');
        });

        return redirect()->route('admin.companies.index')
            ->with('success', 'Empresa desativada com sucesso!');
    }

    /**
     * Reativar empresa
     */
    public function activate(Company $company)
    {
        DB::transaction(function () use ($company) {
            $before = $company->getAttributes();
            $company->update(['is_active' => true]);

            // Registrar auditoria
            AuditService::recordUpdated($company, $before, 'Empresa reativada pelo Super Admin');
        });

        return redirect()->route('admin.companies.show', $company)
            ->with('success', 'Empresa reativada com sucesso!');
    }
    /**
     * Resolve o limite de itens baseado no plano.
     */
    protected function resolvePlanLimit(string $planName, int $submitted): int
    {
        // Enterprise sempre recebe 9999 (ilimitado prático)
        if ($planName === 'enterprise') {
            return 9999;
        }

        // Limites padrão por plano
        $defaults = [
            'free'    => 20,
            'basic'   => 50,
            'premium' => 200,
        ];

        // Usa o valor submetido mas não abaixo do mínimo do plano
        return max($submitted, $defaults[$planName] ?? 20);
    }

    /**
     * Helper para registrar uma subscrição
     */
    protected function recordSubscription(Company $company, string $notes = 'Ativação inicial')
    {
        \App\Models\CompanySubscription::create([
            'company_id'     => $company->id,
            'plan_name'      => $company->plan_name ?? $company->plan,
            'amount'         => \App\Models\CompanySubscription::getPlanPrice($company->plan_name ?? $company->plan),
            'starts_at'      => now(),
            'ends_at'        => now()->addMonth(),
            'status'         => 'active',
            'payment_method' => 'Transferência/Manual',
            'invoice_number' => 'INV-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'notes'          => $notes,
        ]);
    }
}
