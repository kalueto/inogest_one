# 💰 MÓDULO FINANCEIRO - LEDGER E CONTROLE DE SALDOS

## Visão Geral

O módulo financeiro do Inogest-One implementa um sistema completo de gestão de saldos com **dualidade de fluxos**, distinguindo entre o **Saldo Principal** (operações bancárias) e o **Caixa** (petty cash para compras informais).

---

## 🏗️ Arquitetura

### Dualidade de Fluxos Financeiros

```
┌─────────────────────────────────────────────────────────────┐
│                    INOGEST-ONE LEDGER                       │
├──────────────────────────┬──────────────────────────────────┤
│   SALDO PRINCIPAL        │      CAIXA (PETTY CASH)          │
│   (Banco/Multicaixa)     │   (Fundo de Maneio)              │
├──────────────────────────┼──────────────────────────────────┤
│ • Faturas formais        │ • Compras informais/avulsas      │
│ • Fornecedores oficiais  │ • Mercado local                  │
│ • Pagamentos planeados   │ • Gastos imediatos               │
│ • Transferências p/ caixa│ • Reforços do banco              │
└───────────┬──────────────┴────────────┬─────────────────────┘
            │                           │
            └───────────┬───────────────┘
                        │
              ┌─────────▼──────────┐
              │  FINANCIAL         │
              │  TRANSACTIONS      │
              │  (Ledger Imutável) │
              └────────────────────┘
```

---

## 📊 Estrutura da Base de Dados

### 1. Tabela: `balances` (Saldo Principal - Banco)

**Propósito:** Gerir o saldo bancário da empresa para operações formais.

```sql
balances
├── id (PK)
├── tenant_id (FK → tenants)
├── period (YYYY-MM, ex: "2026-04")
├── period_start (DATE)
├── period_end (DATE)
├── initial_balance (DECIMAL 15,2)     -- Saldo no início do período
├── total_deposits (DECIMAL 15,2)      -- Total de depósitos recebidos
├── total_expenses (DECIMAL 15,2)      -- Total de gastos/compras
├── current_balance (DECIMAL 15,2)     -- Saldo actual calculado
├── status (OPEN, LOCKED, CLOSED)
├── notes (TEXT)
├── created_by, updated_by, approved_by (FK → users)
└── timestamps
```

**Fórmula do Saldo:**
```
Saldo Final = Saldo Inicial + Depósitos - Despesas
```

---

### 2. Tabela: `cash_boxes` (Caixa - Petty Cash)

**Propósito:** Gerir o caixa físico para compras informais e gastos imediatos.

```sql
cash_boxes
├── id (PK)
├── tenant_id (FK → tenants)
├── name (ex: "Caixa Principal")
├── code (ex: "CX-001")
├── description (TEXT)
├── responsible_id (FK → users)
├── period (YYYY-MM)
├── period_start, period_end (DATE)
├── max_limit (DECIMAL 15,2)           -- Limite máximo do caixa
├── min_limit (DECIMAL 15,2)           -- Limite mínimo (alerta)
├── initial_balance (DECIMAL 15,2)
├── total_refills (DECIMAL 15,2)       -- Total de reforços recebidos
├── total_expenses (DECIMAL 15,2)      -- Total de gastos
├── current_balance (DECIMAL 15,2)
├── physical_count (DECIMAL 15,2)      -- Contagem física do dinheiro
├── difference (DECIMAL 15,2)          -- Diferença (teórico vs físico)
├── last_count_at (TIMESTAMP)
├── is_active (BOOLEAN)
├── status (OPEN, RECONCILING, CLOSED)
├── notes (TEXT)
├── created_by, updated_by, approved_by (FK → users)
└── timestamps
```

**Fórmula do Caixa:**
```
Saldo Final = Saldo Inicial + Reforços - Gastos
```

---

### 3. Tabela: `financial_transactions` (Ledger Imutável)

**Propósito:** Registar TODAS as movimentações financeiras de forma auditável.

```sql
financial_transactions
├── id (PK)
├── tenant_id (FK → tenants)
├── type (ENUM)
│   ├── DEPOSIT          -- Depósito no saldo principal
│   ├── REFILL           -- Reforço de caixa (do banco)
│   ├── INVOICE_PAYMENT  -- Pagamento de fatura formal
│   ├── CASH_PURCHASE    -- Compra informal/avulsa
│   ├── TRANSFER_OUT     -- Transferência para caixa (saída do banco)
│   ├── TRANSFER_IN      -- Recebimento de transferência (entrada no caixa)
│   ├── ADJUSTMENT       -- Ajuste manual (requer aprovação)
│   └── REVERSAL         -- Estorno de transação
├── source (BALANCE, CASH_BOX)
├── balance_id (FK → balances)
├── cash_box_id (FK → cash_boxes)
├── reference_type (polimórfico, ex: "App\Models\Invoice")
├── reference_id (ID do documento)
├── amount (DECIMAL 15,2)              -- Valor (sempre positivo)
├── direction (IN, OUT)
├── running_balance (DECIMAL 15,2)     -- Saldo após esta transação
├── description (STRING)
├── voucher_path (STRING)              -- Caminho do comprovativo
├── voucher_number (STRING)
├── payment_method (STRING)            -- Multicaixa, Express, Numerário
├── category (STRING)
├── metadata (JSON)
├── is_locked (BOOLEAN)                -- Transações bloqueadas são imutáveis
├── approval_status (PENDING, APPROVED, REJECTED)
├── created_by, approved_by (FK → users)
├── transaction_date (TIMESTAMP)
└── timestamps
```

---

## 🔄 Fluxos de Transacções

### Fluxo 1: Pagamento de Fatura Formal (via Banco)

```
1. Utilizador cria fatura → Status: DRAFT
2. Utilizador clica "Finalizar Fatura"
3. Sistema valida:
   ✓ Fatura tem itens?
   ✓ Saldo principal é suficiente?
   ✓ Período está aberto (não bloqueado)?

4. Transacção Atómica:
   DB::transaction({
       a. Atualizar fatura → status: FINALIZED
       b. Criar transação financeira:
          - type: INVOICE_PAYMENT
          - source: BALANCE
          - amount: total da fatura
          - direction: OUT
       c. Atualizar saldo:
          - total_expenses += amount
          - current_balance = initial + deposits - expenses
   })

5. Resultado:
   ✓ Fatura finalizada
   ✓ Stock actualizado
   ✓ Saldo abatido automaticamente
   ✓ Registo no ledger imutável
```

### Fluxo 2: Compra Avulsa (via Caixa)

```
1. Utilizador regista compra avulsa
2. Sistema valida:
   ✓ Caixa tem saldo suficiente?
   ✓ Caixa está activa?

3. Transacção Atómica:
   DB::transaction({
       a. Criar transação financeira:
          - type: CASH_PURCHASE
          - source: CASH_BOX
          - amount: valor da compra
          - direction: OUT
       b. Atualizar caixa:
          - total_expenses += amount
          - current_balance = initial + refills - expenses
   })

4. Resultado:
   ✓ Compra registada
   ✓ Caixa actualizada
   ✓ Ledger actualizado
```

### Fluxo 3: Reforço de Caixa (Transferência Banco → Caixa)

```
1. Utilizador solicita reforço de caixa
2. Sistema valida:
   ✓ Saldo principal tem fundos?
   ✓ Caixa está activa?
   ✓ Reforço não excede limite máximo?

3. Transacção Atómica (DUAS transacções):
   DB::transaction({
       a. Transacção 1 (Saída do Banco):
          - type: TRANSFER_OUT
          - source: BALANCE
          - amount: valor da transferência
          - direction: OUT

       b. Transacção 2 (Entrada no Caixa):
          - type: REFILL
          - source: CASH_BOX
          - amount: valor da transferência
          - direction: IN

       c. Atualizar ambos os saldos
   })

4. Resultado:
   ✓ Saldo bancário reduzido
   ✓ Caixa aumentada
   ✓ Património total mantido
   ✓ Duas transacções no ledger
```

---

## 🛡️ Segurança e Isolamento Multi-tenant

### Trait `BelongsToTenant`

Todos os modelos financeiros usam o trait `BelongsToTenant` que:

1. **Injeção automática de `tenant_id`** ao criar registos
2. **Escopo global** que filtra todas as consultas por `tenant_id`
3. **Isolamento total** entre empresas

```php
// Exemplo: Utilizador da Empresa A NUNCA vê dados da Empresa B
Balance::all(); // WHERE tenant_id = {sessão do utilizador}
```

### Transacções Atómicas

Todas as operações financeiras ocorrem dentro de `DB::transaction()`:

```php
DB::transaction(function () {
    // Se QUALQUER operação falhar:
    // → Rollback automático de TODAS as alterações
    // → Garante consistência absoluta
});
```

### Imutabilidade do Ledger

Transacções financeiras podem ser **bloqueadas** (`is_locked = true`):

- ✅ Transacções desbloqueadas podem ser editadas
- ❌ Transacções bloqueadas NÃO podem ser alteradas ou eliminadas
- 🔄 Reversões criam NOVAS transacções (nunca apagam as originais)

---

## 📖 Guia de Utilização

### 1. Depositar fundos no saldo principal

```php
use App\Services\FinancialService;

$financialService = app(FinancialService::class);

$transaction = $financialService->depositToBalance(
    tenantId: 1,
    amount: 1000000,
    description: 'Depósito inicial',
    voucherPath: 'storage/vouchers/deposito-001.pdf',
    paymentMethod: 'Multicaixa'
);
```

### 2. Reforçar o caixa a partir do banco

```php
$result = $financialService->refillCashBox(
    tenantId: 1,
    amount: 50000,
    cashBoxId: null, // Usa a caixa activa
    description: 'Reforço semanal do caixa'
);

// Retorna duas transacções:
// $result['balance_transaction'] → Saída do banco
// $result['cash_transaction'] → Entrada no caixa
```

### 3. Pagar fatura com saldo principal

```php
$transaction = $financialService->payInvoiceFromBalance(
    tenantId: 1,
    amount: 92160,
    invoiceNumber: 'FT-2026-001',
    invoiceId: 123,
    paymentMethod: 'Transferência'
);
```

### 4. Pagar compra avulsa com caixa

```php
$transaction = $financialService->payCashPurchase(
    tenantId: 1,
    amount: 5000,
    description: 'Compra de legumes no mercado',
    category: 'Cozinha',
    cashBoxId: null
);
```

### 5. Obter extrato do período

```php
// Extrato completo do mês actual
$statement = $financialService->getStatement(
    tenantId: 1,
    source: 'ALL', // ou 'BALANCE' ou 'CASH_BOX'
    period: '2026-04'
);

// Retorna colecção de transacções ordenadas cronologicamente
```

### 6. Obter resumo financeiro

```php
$summary = $financialService->getPeriodSummary(
    tenantId: 1,
    period: '2026-04'
);

// Retorna:
// [
//     'period' => '2026-04',
//     'balance' => [
//         'initial' => 0,
//         'deposits' => 1000000,
//         'expenses' => 92160,
//         'current' => 907840,
//         'formatted' => '907.840,00 KZ',
//     ],
//     'cash_box' => [
//         'initial' => 0,
//         'refills' => 50000,
//         'expenses' => 5000,
//         'current' => 45000,
//         'difference' => 0,
//         'formatted' => '45.000,00 KZ',
//     ],
//     'consolidated' => [
//         'total' => 952840,
//         'formatted' => '952.840,00 KZ',
//     ]
// ]
```

---

## 🔗 Integração com Faturas

### Finalização Automática com Abatimento

Quando uma fatura é finalizada, o sistema **automaticamente**:

1. ✅ Atualiza status da fatura para `FINALIZED`
2. ✅ Regista pagamento no ledger financeiro
3. ✅ Abate o valor do saldo principal (ou caixa)
4. ✅ Actualiza stock dos produtos
5. ✅ Cria lotes e movimentações

```php
// No InvoiceController
public function finalize(Invoice $invoice, Request $request)
{
    $paymentSource = $request->input('payment_source', 'BALANCE');
    $cashBoxId = $request->input('cash_box_id');

    $this->invoiceService->finalize($invoice, $paymentSource, $cashBoxId);
}
```

### Selecção da Fonte de Pagamento

O utilizador pode escolher:
- **BALANCE** (padrão): Paga com saldo bancário
- **CASH_BOX**: Paga com caixa (petty cash)

---

## 📊 Reconciliação e Auditoria

### Contagem Física do Caixa

```php
$cashBox = CashBox::find(1);

// Registar contagem física
$cashBox->recordPhysicalCount(44500); // Contou 44.500 KZ

// Verificar diferença
if ($cashBox->needsReconciliation()) {
    echo "Diferença: " . $cashBox->formatted_difference;
    // Ex: "-500,00 KZ" (faltam 500 KZ)
}
```

### Reverter Transacção (Estorno)

```php
$transaction = FinancialTransaction::find(123);

$reversal = $financialService->reverseTransaction(
    $transaction,
    reason: 'Erro no lançamento - valor duplicado'
);

// Resultado:
// ✓ Transacção original bloqueada
// ✓ Nova transação de reversão criada (direcção oposta)
// ✓ Saldos actualizados automaticamente
```

### Ajuste Manual (Requer Aprovação)

```php
$adjustment = $financialService->makeAdjustment(
    source: 'CASH_BOX',
    sourceId: 1,
    amount: 500,
    direction: 'OUT',
    reason: 'Diferença na contagem física'
);

// Status: PENDING (requer aprovação de gestor)
$adjustment->approve(); // ou ->reject('Motivo')
```

---

## 🚀 Comandos Úteis

### Criar saldos iniciais

```bash
php artisan db:seed --class=FinancialInitialBalancesSeeder
```

### Verificar migrações

```bash
php artisan migrate:status
php artisan migrate
```

---

## 📐 Modelos Eloquent

### Model: `Balance`

```php
// Escopos úteis
Balance::open()->latestPeriod()->first();
Balance::period('2026-04')->first();

// Métodos
$balance->hasSufficientBalance(50000); // true/false
$balance->calculateBalance(); // Recalcula saldo
$balance->addDeposit(100000, 'Depósito'); // Adiciona depósito
$balance->addExpense(50000, 'Pagamento'); // Regista despesa
$balance->lock(); // Bloqueia período
$balance->close(); // Fecha período
```

### Model: `CashBox`

```php
// Escopos úteis
CashBox::active()->open()->get();
CashBox::responsible($userId)->get();

// Métodos
$cashBox->hasSufficientBalance(5000); // true/false
$cashBox->exceedsMaxLimit(); // true/false
$cashBox->isBelowMinLimit(); // true/false (alerta!)
$cashBox->addRefill(10000, 'Reforço'); // Adiciona reforço
$cashBox->addExpense(500, 'Compra'); // Regista gasto
$cashBox->recordPhysicalCount(9500); // Contagem física
$cashBox->needsReconciliation(); // Precisa de reconciliação?
```

### Model: `FinancialTransaction`

```php
// Escopos úteis
FinancialTransaction::type('INVOICE_PAYMENT')->get();
FinancialTransaction::source('BALANCE')->get();
FinancialTransaction::direction('OUT')->get();
FinancialTransaction::period('2026-04')->chronological()->get();
FinancialTransaction::approved()->get();

// Métodos
$transaction->lock(); // Torna imutável
$transaction->approve(); // Aprova transacção
$transaction->reject('Motivo'); // Rejeita transacção
$transaction->canBeEdited(); // Pode ser editada?
```

---

## 🎯 Próximos Passos

### Funcionalidades Planeadas

1. **Interface de Gestão Financeira**
   - Dashboard de saldos
   - Extrato detalhado com filtros
   - Formulário de depósito/reforço
   - Reconciliação de caixa

2. **Relatórios**
   - Extrato mensal (PDF)
   - Fluxo de caixa
   - Termómetro de eficiência
   - Análise de despesas por categoria

3. **Integração com IA (Groq)**
   - Detecção de anomalias financeiras
   - Validação automática de comprovativos
   - Alertas de desvios orçamentais

4. **API Multicaixa**
   - Integração com pagamentos automáticos
   - Consulta de saldos bancários em tempo real
   - Conciliação automática

---

## 📝 Notas Técnicas

### Porquê Laravel Services em vez de Triggers DB?

✅ **Vantagens da Service Layer:**
- Lógica de negócio visível no código
- Mais fácil de testar (unit tests)
- Integração natural com eventos do Laravel
- Melhor controlo de transacções

❌ **Desvantagens de Triggers:**
- Lógica escondida na base de dados
- Difícil de testar e debugar
- Menos flexível para integrações
- Dependente do SGBD específico

### Performance

- **Índices compostos** optimizam consultas por tenant + período
- **Eager loading** evita problema N+1 queries
- **Soft deletes** permitem auditoria completa

---

## ✅ Checklist de Implementação

- [x] Migrações da base de dados
  - [x] `balances`
  - [x] `cash_boxes`
  - [x] `financial_transactions`

- [x] Modelos Eloquent
  - [x] `Balance`
  - [x] `CashBox`
  - [x] `FinancialTransaction`

- [x] Service Layer
  - [x] `FinancialService`
  - [x] Integração com `InvoiceService`

- [x] Seeders
  - [x] `FinancialInitialBalancesSeeder`

- [ ] Controllers (A Implementar)
  - [ ] `BalanceController`
  - [ ] `CashBoxController`
  - [ ] `FinancialTransactionController`

- [ ] Views (A Implementar)
  - [ ] Dashboard financeiro
  - [ ] Formulário de depósito
  - [ ] Extrato detalhado
  - [ ] Reconciliação de caixa

---

## 🔐 Segurança

1. **Multi-tenant isolation** via trait `BelongsToTenant`
2. **Transacções atómicas** garantem consistência
3. **Ledger imutável** previne fraude contabilística
4. **Aprovações obrigatórias** para ajustes manuais
5. **Logs de auditoria** completos (quem, quando, o quê)

---

**Última atualização:** 2026-04-06  
**Versão:** 1.0  
**Autor:** Sistema Inogest-One
