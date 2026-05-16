<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\Lot;
use App\Models\Movement;
use Illuminate\Support\Facades\Hash;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Obter ou Criar Empresa Principal
        $company = Company::first() ?? Company::create([
            'name' => 'Inogest Demo Store',
            'slug' => 'inogest-demo',
            'plan' => 'master',
            'status' => 'active',
        ]);

        // 2. Obter ou Criar Utilizador Admin
        $user = User::where('email', 'admin@inogest.ao')->first() ?? User::create([
            'company_id' => $company->id,
            'name' => 'Olimpio Admin', 
            'email' => 'admin@inogest.ao',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // 3. Criar Fornecedor
        $supplier = Supplier::create([
            'company_id' => $company->id,
            'company_name' => 'Alimenta Angola Lda',
            'nif' => '5000123456',
            'email' => 'vendas@alimentaangola.com',
            'is_active' => true,
        ]);

        // 4. Criar Produto
        $arroz = Product::create([
            'company_id' => $company->id,
            'name' => 'Arroz Agulha 1kg',
            'unit' => 'Un',
            'category' => 'Cozinha',
            'unit_price' => 850.00,
            'min_stock' => 50,
            'is_active' => true
        ]);

        // 5. Criar Fatura de Entrada
        $invoice = Invoice::create([
            'company_id' => $company->id,
            'supplier_id' => $supplier->id,
            'invoice_number' => 'FAC-2026-001',
            'issue_date' => now(),
            'total_amount' => 150000.00,
            'status' => 'FINALIZED',
            'created_by' => $user->id,
        ]);

        // 6. Criar Lote com Validade
        $lot = Lot::create([
            'company_id' => $company->id,
            'invoice_id' => $invoice->id,
            'product_id' => $arroz->id,
            'internal_code' => 'LOTE-AR-001',
            'initial_quantity' => 100,
            'current_quantity' => 100,
            'unit_cost' => 850.00,
            'expiration_date' => now()->addMonths(12),
        ]);

        // 7. Registar Movimento Inicial
        Movement::create([
            'company_id' => $company->id,
            'product_id' => $arroz->id,
            'lot_id' => $lot->id,
            'type' => 'in',
            'quantity' => 100,
            'balance_after' => 100,
            'reference' => 'Entrada Inicial Seeder',
            'user_id' => $user->id,
        ]);

        $this->command->info('✅ InogestOne: Dados de inventário inseridos com sucesso!');
    }
}
