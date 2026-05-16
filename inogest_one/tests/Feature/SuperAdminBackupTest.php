<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use App\Models\Audit;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuperAdminBackupTest extends TestCase
{
    use RefreshDatabase;

    protected $superAdmin;
    protected $regularUser;
    protected $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => $this->company->id
        ]);
        $this->regularUser = User::factory()->create([
            'role' => 'user',
            'company_id' => $this->company->id
        ]);

        Storage::fake('local');
    }

    /** @test */
    public function only_super_admin_can_access_backup_page()
    {
        $response = $this->actingAs($this->regularUser)->get(route('admin.backups.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.backups.index'));
        $response->assertStatus(200);
    }

    /** @test */
    public function super_admin_can_list_backups()
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.backups.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.backups.index');
        $response->assertViewHas(['backups', 'companies', 'stats']);
    }

    /** @test */
    public function super_admin_can_create_backup()
    {
        Product::factory()->count(5)->create(['company_id' => $this->company->id]);

        $response = $this->actingAs($this->superAdmin)->post(route('admin.backups.create'), [
            'company_id' => $this->company->id,
        ]);

        $response->assertRedirect(route('admin.backups.index'));
        $response->assertSessionHas('success');

        // Verificar se backup foi criado
        $backups = BackupService::listBackups($this->company->id);
        $this->assertNotEmpty($backups);

        // Verificar auditoria
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'action' => 'backup_created',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_restore_backup()
    {
        // Criar produtos
        Product::factory()->count(3)->create(['company_id' => $this->company->id]);

        // Criar backup
        $result = BackupService::createBackup($this->company->id);
        $backupPath = $result['path'];

        // Deletar produtos
        Product::where('company_id', $this->company->id)->delete();
        $this->assertEquals(0, Product::where('company_id', $this->company->id)->count());

        // Restaurar backup
        $response = $this->actingAs($this->superAdmin)->post(route('admin.backups.restore'), [
            'backup_path' => $backupPath,
        ]);

        $response->assertRedirect(route('admin.backups.index'));
        $response->assertSessionHas('success');

        // Verificar se produtos foram restaurados
        $this->assertEquals(3, Product::where('company_id', $this->company->id)->count());

        // Verificar auditoria
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'action' => 'backup_restored',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function super_admin_can_delete_backup()
    {
        // Criar backup
        $result = BackupService::createBackup($this->company->id);
        $backupPath = $result['path'];

        // Verificar que backup existe
        $this->assertTrue(Storage::exists($backupPath));

        // Deletar backup
        $response = $this->actingAs($this->superAdmin)->delete(route('admin.backups.destroy'), [
            'backup_path' => $backupPath,
        ]);

        $response->assertRedirect(route('admin.backups.index'));
        $response->assertSessionHas('success');

        // Verificar que backup foi deletado
        $this->assertFalse(Storage::exists($backupPath));

        // Verificar auditoria
        $this->assertDatabaseHas('audits', [
            'company_id' => $this->company->id,
            'action' => 'backup_deleted',
            'actor_id' => $this->superAdmin->id
        ]);
    }

    /** @test */
    public function backup_directory_is_created_with_correct_structure()
    {
        Product::factory()->count(2)->create(['company_id' => $this->company->id]);

        $result = BackupService::createBackup($this->company->id);

        $this->assertArrayHasKey('backup_name', $result);
        $this->assertArrayHasKey('path', $result);
        $this->assertArrayHasKey('stats', $result);
        $this->assertArrayHasKey('metadata', $result);

        // Verificar que arquivo ZIP foi criado
        $this->assertTrue(Storage::exists($result['path']));
    }

    /** @test */
    public function backup_includes_metadata_with_checksum()
    {
        Product::factory()->count(2)->create(['company_id' => $this->company->id]);

        $result = BackupService::createBackup($this->company->id);
        $metadata = $result['metadata'];

        $this->assertArrayHasKey('company_id', $metadata);
        $this->assertArrayHasKey('company_name', $metadata);
        $this->assertArrayHasKey('backup_name', $metadata);
        $this->assertArrayHasKey('checksum', $metadata);
        $this->assertArrayHasKey('created_at', $metadata);
        $this->assertArrayHasKey('tables', $metadata);
        $this->assertArrayHasKey('records', $metadata);

        $this->assertEquals($this->company->id, $metadata['company_id']);
        $this->assertNotEmpty($metadata['checksum']);
    }

    /** @test */
    public function audit_is_recorded_for_all_backup_actions()
    {
        // Criar backup
        $this->actingAs($this->superAdmin)->post(route('admin.backups.create'), [
            'company_id' => $this->company->id,
        ]);

        $this->assertDatabaseHas('audits', [
            'action' => 'backup_created',
            'actor_id' => $this->superAdmin->id
        ]);

        // Restaurar backup
        $backups = BackupService::listBackups($this->company->id);
        if (!empty($backups)) {
            $this->actingAs($this->superAdmin)->post(route('admin.backups.restore'), [
                'backup_path' => $backups[0]['path'],
            ]);

            $this->assertDatabaseHas('audits', [
                'action' => 'backup_restored',
                'actor_id' => $this->superAdmin->id
            ]);
        }
    }

    /** @test */
    public function super_admin_can_filter_backups_by_company()
    {
        $company2 = Company::factory()->create();

        // Criar backups para ambas empresas
        BackupService::createBackup($this->company->id);
        BackupService::createBackup($company2->id);

        // Filtrar por empresa 1
        $response = $this->actingAs($this->superAdmin)->get(route('admin.backups.index', [
            'company_id' => $this->company->id
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('companyId', $this->company->id);
    }

    /** @test */
    public function backup_creation_requires_valid_company()
    {
        $response = $this->actingAs($this->superAdmin)->post(route('admin.backups.create'), [
            'company_id' => 'invalid-id',
        ]);

        $response->assertSessionHasErrors('company_id');
    }

    /** @test */
    public function restore_fails_with_invalid_backup_path()
    {
        $response = $this->actingAs($this->superAdmin)->post(route('admin.backups.restore'), [
            'backup_path' => 'invalid/path/to/backup.zip',
        ]);

        $response->assertRedirect(route('admin.backups.index'));
        $response->assertSessionHas('error');
    }
}
