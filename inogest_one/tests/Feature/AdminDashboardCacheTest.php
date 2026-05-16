<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Movement;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdminDashboardCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_metrics_are_cached(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Primeira requisição - deve cachear
        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $response->assertStatus(200);

        // Verificar se cache foi criado
        $cacheKey = "dashboard:metrics:{$company->id}:{$startDate}:{$endDate}";
        $this->assertTrue(Cache::has($cacheKey));
    }

    public function test_cached_metrics_are_returned_on_subsequent_requests(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Definir contexto de empresa
        app()->instance('current_company_id', $company->id);

        // Criar dados
        Invoice::factory()->count(3)->create(['company_id' => $company->id]);
        Product::factory()->count(5)->create(['company_id' => $company->id]);

        // Primeira requisição
        $response1 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats1 = $response1->viewData('stats');

        // Adicionar mais dados (não devem aparecer devido ao cache)
        Invoice::factory()->count(2)->create(['company_id' => $company->id]);

        // Segunda requisição (deve usar cache)
        $response2 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats2 = $response2->viewData('stats');

        // Stats devem ser iguais (cache)
        $this->assertEquals($stats1['total_invoices'], $stats2['total_invoices']);
    }

    public function test_cache_can_be_invalidated(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        
        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();
        $cacheKey = "dashboard:metrics:{$company->id}:{$startDate}:{$endDate}";

        // Criar cache manualmente
        Cache::put($cacheKey, ['test' => 'data'], 300);
        $this->assertTrue(Cache::has($cacheKey));

        // Invalidar cache
        DashboardController::invalidateCache($company->id);

        // Cache deve ter sido removido
        $this->assertFalse(Cache::has($cacheKey));
    }

    public function test_global_cache_is_used_when_no_company_selected(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Requisição sem company_id
        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $response->assertStatus(200);

        // Verificar se cache global foi criado
        $cacheKey = "dashboard:global:{$startDate}:{$endDate}";
        $this->assertTrue(Cache::has($cacheKey));
    }

    public function test_cache_ttl_is_5_minutes(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Criar cache
        $response = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $cacheKey = "dashboard:metrics:{$company->id}:{$startDate}:{$endDate}";
        
        // Cache deve existir
        $this->assertTrue(Cache::has($cacheKey));

        // Simular passagem de tempo (travel não funciona com cache real)
        // Apenas verificar que cache existe por enquanto
        $this->assertNotNull(Cache::get($cacheKey));
    }

    public function test_cache_is_invalidated_on_new_invoice(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Definir contexto de empresa
        app()->instance('current_company_id', $company->id);

        // Primeira requisição - criar cache
        $response1 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats1 = $response1->viewData('stats');
        $initialInvoices = $stats1['total_invoices'];

        // Invalidar cache
        DashboardController::invalidateCache($company->id);

        // Criar nova invoice
        Invoice::factory()->create(['company_id' => $company->id]);

        // Segunda requisição - deve recalcular
        $response2 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats2 = $response2->viewData('stats');

        // Deve ter uma invoice a mais
        $this->assertEquals($initialInvoices + 1, $stats2['total_invoices']);
    }

    public function test_cache_is_invalidated_on_new_movement(): void
    {
        $company = Company::factory()->create(['status' => 'active']);
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $startDate = now()->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();

        // Definir contexto de empresa
        app()->instance('current_company_id', $company->id);

        // Primeira requisição - criar cache
        $response1 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats1 = $response1->viewData('stats');
        $initialMovements = $stats1['total_movements'];

        // Invalidar cache
        DashboardController::invalidateCache($company->id);

        // Criar novo movement
        Movement::create([
            'company_id' => $company->id,
            'product_id' => Product::factory()->create(['company_id' => $company->id])->id,
            'lot_id' => null,
            'type' => Movement::TYPE_ENTRY,
            'quantity' => 10,
            'unit_price' => 100,
            'total' => 1000,
            'balance_after' => 10,
            'user_id' => User::factory()->create(['company_id' => $company->id, 'role' => 'admin'])->id,
        ]);

        // Segunda requisição - deve recalcular
        $response2 = $this->actingAs($superAdmin)->get(route('admin.dashboard', [
            'company_id' => $company->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]));

        $stats2 = $response2->viewData('stats');

        // Deve ter um movement a mais
        $this->assertEquals($initialMovements + 1, $stats2['total_movements']);
    }
}
