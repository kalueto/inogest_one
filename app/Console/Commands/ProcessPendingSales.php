<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Sales\SalesIntegrationService;
use App\Models\Company;

class ProcessPendingSales extends Command
{
    /**
     * O nome e a assinatura do comando.
     */
    protected $signature = 'sales:process-pending {--company-id= : ID da empresa específica}';

    /**
     * A descrição do comando.
     */
    protected $description = 'Processa vendas pendentes de integração com stock e custos reais';

    /**
     * Executa o comando.
     */
    public function handle(SalesIntegrationService $integrationService)
    {
        $companyId = $this->option('company-id');

        if ($companyId) {
            $this->processForCompany($companyId, $integrationService);
        } else {
            // Processa para todas as empresas ativas
            $companies = Company::where('is_active', true)->get();
            foreach ($companies as $company) {
                $this->processForCompany($company->id, $integrationService);
            }
        }

        return Command::SUCCESS;
    }

    protected function processForCompany($companyId, $integrationService)
    {
        $this->info("Processando vendas para a empresa: {$companyId}");
        
        // Define o ID da empresa no contexto global da app (usado pelos scopes)
        app()->instance('current_company_id', $companyId);
        
        $results = $integrationService->processPendingSales();
        
        $this->table(
            ['Sucesso', 'Falhas'],
            [[$results['success'], $results['failed']]]
        );

        if ($results['failed'] > 0) {
            $this->warn("Atenção: {$results['failed']} vendas falharam na integração. Verifica os deduction_errors na base de dados.");
        }
    }
}
