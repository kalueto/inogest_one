<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Company;
use App\Models\User;

class MultiTenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_other_company_users()
    {
        $companyA = Company::factory()->create();
        $companyB = Company::factory()->create();

        $adminA = User::factory()->create(['company_id' => $companyA->id, 'role' => 'admin']);
        $userB = User::factory()->create(['company_id' => $companyB->id, 'role' => 'user']);

        $this->actingAs($adminA)
            ->getJson(route('users.show', ['user' => $userB->id]))
            ->assertStatus(403);
    }

    public function test_super_admin_can_access_everything()
    {
        $company = Company::factory()->create();
        $user = User::factory()->create(['company_id' => $company->id, 'role' => 'user']);

        $super = User::factory()->create(['company_id' => null, 'role' => 'super_admin']);

        $this->actingAs($super)
            ->getJson(route('users.show', ['user' => $user->id]))
            ->assertStatus(200);
    }
}
