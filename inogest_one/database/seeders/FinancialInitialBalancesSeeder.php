<?php

namespace Database\Seeders;

use App\Models\Balance;
use App\Models\CashBox;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class FinancialInitialBalancesSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->warn('Nenhuma empresa encontrada.');
            return;
        }

        foreach ($companies as $company) {
            $admin = User::where('company_id', $company->id)->first();
            
            if (!$admin) {
                $this->command->warn("Nenhum utilizador encontrado para a empresa {$company->name}.");
                continue;
            }

            $this->createInitialBalance($company, $admin);
            $this->createInitialCashBox($company, $admin);

            $this->command->info("✅ Saldos iniciais criados para: {$company->name}");
        }
    }

    protected function createInitialBalance(Company $company, User $user): void
    {
        $period = now()->format('Y-m');

        Balance::create([
            'company_id' => $company->id,
            'date' => now()->startOfMonth()->toDateString(),
            'period' => $period,
            'period_start' => now()->startOfMonth()->toDateString(),
            'period_end' => now()->endOfMonth()->toDateString(),
            'initial_balance' => 0,
            'total_deposits' => 0,
            'total_expenses' => 0,
            'current_balance' => 0,
            'status' => 'OPEN',
            'notes' => 'Saldo inicial criado automaticamente',
            'created_by' => $user->id,
        ]);
    }

    protected function createInitialCashBox(Company $company, User $user): void
    {
        CashBox::addEntry(
            $company->id,
            $user->id,
            0,
            'Caixa inicial criada automaticamente',
            'Sistema',
            null
        );
    }
}
