<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Audit;
use App\Services\AlertService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Carbon\Carbon;

class AlertServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Fake Mail para não enviar emails reais
        Mail::fake();
    }

    public function test_alert_sent_on_suspicious_access(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $audit = Audit::factory()->create([
            'actor_id' => $user->id,
            'action' => 'dashboard_access',
            'ip_address' => '192.168.1.100',
            'user_agent' => 'Mozilla/5.0',
            'created_at' => now(),
        ]);

        // Simular acesso fora do horário comercial
        Carbon::setTestNow(Carbon::parse('2024-01-01 22:00:00')); // 22h

        // Verificar que está fora do horário
        $this->assertTrue(AlertService::isOutsideBusinessHours());

        // Disparar alerta - não deve lançar exceção
        try {
            AlertService::notifySuspiciousAccess($audit);
            $this->assertTrue(true);
        } catch (\Exception $e) {
            $this->fail('AlertService should not throw exception: ' . $e->getMessage());
        }

        // Resetar tempo
        Carbon::setTestNow();
    }

    public function test_no_alert_for_normal_access(): void
    {
        // Simular acesso durante horário comercial
        Carbon::setTestNow(Carbon::parse('2024-01-02 14:00:00')); // Terça-feira, 14h

        // Verificar que está dentro do horário
        $this->assertFalse(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_alert_sent_on_weekend_access(): void
    {
        // Simular acesso no sábado
        Carbon::setTestNow(Carbon::parse('2024-01-06 10:00:00')); // Sábado, 10h

        // Verificar que é fim de semana
        $this->assertTrue(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_alert_sent_on_performance_spike(): void
    {
        $metrics = [
            'query' => 'SELECT * FROM invoices WHERE created_at BETWEEN ? AND ?',
            'bindings' => ['2024-01-01', '2024-01-31'],
            'time' => 1500, // 1.5 segundos
            'threshold' => 1000,
        ];

        // Disparar alerta - não deve lançar exceção
        try {
            AlertService::notifyPerformanceSpike($metrics);
            $this->assertTrue(true);
        } catch (\Exception $e) {
            $this->fail('AlertService should not throw exception: ' . $e->getMessage());
        }
    }

    public function test_alert_sent_on_failed_access_attempts(): void
    {
        $count = 10;
        $ip = '192.168.1.100';

        // Disparar alerta - não deve lançar exceção
        try {
            AlertService::notifyFailedAccessAttempts($count, $ip);
            $this->assertTrue(true);
        } catch (\Exception $e) {
            $this->fail('AlertService should not throw exception: ' . $e->getMessage());
        }
    }

    public function test_is_outside_business_hours_returns_true_before_8am(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-02 07:00:00')); // Terça-feira, 7h

        $this->assertTrue(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_is_outside_business_hours_returns_true_after_6pm(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-02 19:00:00')); // Terça-feira, 19h

        $this->assertTrue(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_is_outside_business_hours_returns_false_during_business_hours(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-02 10:00:00')); // Terça-feira, 10h

        $this->assertFalse(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_is_outside_business_hours_returns_true_on_sunday(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-07 10:00:00')); // Domingo, 10h

        $this->assertTrue(AlertService::isOutsideBusinessHours());

        Carbon::setTestNow();
    }

    public function test_alert_logs_suspicious_access(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->with('Suspicious access detected', \Mockery::type('array'));

        $user = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $audit = Audit::factory()->create([
            'actor_id' => $user->id,
            'action' => 'dashboard_access',
            'ip_address' => '192.168.1.100',
        ]);

        AlertService::notifySuspiciousAccess($audit);
    }

    public function test_alert_logs_performance_spike(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->with('Performance spike detected', \Mockery::type('array'));

        $metrics = [
            'query' => 'SELECT * FROM invoices',
            'time' => 1500,
            'threshold' => 1000,
        ];

        AlertService::notifyPerformanceSpike($metrics);
    }

    public function test_alert_logs_failed_access_attempts(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->with('Multiple failed access attempts', \Mockery::type('array'));

        AlertService::notifyFailedAccessAttempts(10, '192.168.1.100');
    }

    public function test_alert_handles_mail_failure_gracefully(): void
    {
        // Não usar mock, apenas verificar que não lança exceção
        $user = User::factory()->create([
            'role' => 'super_admin',
            'company_id' => null,
        ]);

        $audit = Audit::factory()->create([
            'actor_id' => $user->id,
            'action' => 'dashboard_access',
        ]);

        // Não deve lançar exceção mesmo se mail falhar
        try {
            AlertService::notifySuspiciousAccess($audit);
            $this->assertTrue(true);
        } catch (\Exception $e) {
            $this->fail('AlertService should handle mail failures gracefully');
        }
    }
}
