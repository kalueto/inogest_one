# 🔄 MAPA DE MIGRAÇÃO V1→V2 — SISTEMA FINANCEIRO

**Data:** 30 de Março de 2026  
**Fase:** 2 — Blindagem de Segurança  
**Status:** Análise Completa ✅

---

## 📋 CONTEXTO

O sistema possui **DOIS modelos financeiros coexistindo**:

### V1 (Legacy — A DEPRECAR)
- **Model:** `FinancialTransaction`
- **Service:** `FinancialService`
- **Controller:** `FinancialTransactionController`
- **Tabela:** `financial_transactions`

### V2 (Atual — RECOMENDADO)
- **Models:** `Balance`, `CashBox`, `BalanceTransaction`
- **Relacionamento:** Polimórfico via `morphMany`
- **Métodos:** `Balance::credit()`, `Balance::debit()`, `CashBox::receive()`, `CashBox::withdraw()`

---

## 🔍 ANÁLISE DO FinancialService.php

### Métodos Públicos e Equivalências V2

| Método V1 | O que faz | Usa FinancialTransaction? | Equivalente V2 | Status |
|-----------|-----------|---------------------------|----------------|--------|
| `getCurrentBalance($companyId)` | Obtém/cria saldo do mês atual | ❌ Retorna Balance | ✅ Já usa V2 | ✅ OK |
| `getCurrentCashBox($companyId, $cashBoxId)` | Obtém/cria caixa ativa | ❌ Retorna CashBox | ✅ Já usa V2 | ✅ OK |
| `depositToBalance($companyId, $amount, ...)` | Credita no saldo bancário | ✅ Cria FinancialTransaction | ⚠️ `Balance::credit()` | 🔄 MIGRAR |
| `depositToCashBox($companyId, $amount, ...)` | Credita no caixa | ✅ Cria FinancialTransaction | ⚠️ `CashBox::receive()` | 🔄 MIGRAR |
| `refillCashBox($companyId, $amount, ...)` | Transfere saldo→caixa | ✅ Cria 2x FinancialTransaction | ⚠️ Usar V2 diretamente | 🔄 MIGRAR |
| `payInvoiceFromBalance($companyId, $amount, ...)` | Paga fatura via saldo | ✅ Cria FinancialTransaction | ⚠️ `Balance::debit()` | 🔄 MIGRAR |
| `payCashPurchase($companyId, $amount, ...)` | Compra avulsa em dinheiro | ✅ Cria FinancialTransaction | ⚠️ `CashBox::withdraw()` | 🔄 MIGRAR |
| `reverseTransaction($transaction, $reason)` | Estorna transação | ✅ Cria FinancialTransaction reversa | ⚠️ Implementar em V2 | 🔄 MIGRAR |
| `getStatement($companyId, $source, $period)` | Extrato de transações | ✅ Query FinancialTransaction | ⚠️ Query BalanceTransaction | 🔄 MIGRAR |
| `getPeriodSummary($companyId, $period)` | Resumo consolidado | ❌ Usa Balance + CashBox | ✅ Já usa V2 | ✅ OK |

---

## 🔍 ANÁLISE DO FinancialTransactionController.php

### Métodos e Dependências

| Método | Rota | Usa FinancialTransaction? | Usa V2? | Status |
|--------|------|---------------------------|---------|--------|
| `dashboard()` | `/finance/dashboard` | ✅ Query direta | ✅ Usa Balance + CashBox | ⚠️ HÍBRIDO |

**Observação:** O controller faz queries diretas em `FinancialTransaction` para estatísticas mensais e transações recentes, mas também usa `Balance` e `CashBox` V2 para saldos.

---

## 🔍 ANÁLISE DO Model FinancialTransaction.php

### Colunas da Tabela (via $fillable)

```php
'type',              // DEPOSIT, REFILL, INVOICE_PAYMENT, CASH_PURCHASE, TRANSFER_OUT, TRANSFER_IN, ADJUSTMENT, REVERSAL
'source',            // BALANCE, CASH_BOX
'balance_id',        // FK para Balance
'cash_box_id',       // FK para CashBox
'reference_type',    // Polimórfico (ex: App\Models\Invoice)
'reference_id',      // ID da referência
'amount',            // Valor decimal(10,2)
'direction',         // IN, OUT
'running_balance',   // Saldo após transação
'description',       // Texto descritivo
'voucher_path',      // Caminho do comprovante
'voucher_number',    // Número do comprovante
'payment_method',    // Método de pagamento
'category',          // Categoria da transação
'metadata',          // JSON adicional
'created_by',        // FK User
'approved_by',       // FK User
'approved_at',       // Timestamp
'approval_status',   // PENDING, APPROVED, REJECTED
'is_locked',         // Boolean
'transaction_date',  // Data da transação
```

### Relacionamentos

- `balance()` → BelongsTo Balance
- `cashBox()` → BelongsTo CashBox
- `creator()` → BelongsTo User (created_by)
- `approver()` → BelongsTo User (approved_by)
- `reference()` → MorphTo (polimórfico)

### Lógica Especial

- **Boot Events:**
  - `updating`: Impede edição se `is_locked = true`
  - `deleting`: Impede eliminação se `is_locked = true`
  - `creating`: Auto-calcula `running_balance`
  - `created`: Chama `updateRelatedBalance()`

- **Métodos:**
  - `updateRelatedBalance()`: Atualiza `total_deposits`/`total_expenses` em Balance/CashBox
  - `lock()`: Torna transação imutável
  - `approve()`: Aprova transação
  - `reject($reason)`: Rejeita transação
  - `canBeEdited()`: Verifica se pode ser editada

---

## 🔍 ANÁLISE DO Model BalanceTransaction.php

### Colunas da Tabela (via $fillable)

```php
'created_by',        // FK User
'source_type',       // Polimórfico (Balance, CashBox)
'source_id',         // ID da fonte
'type',              // credit, debit, transfer
'amount',            // Valor decimal(10,2)
'balance_before',    // Saldo antes
'balance_after',     // Saldo depois
'description',       // Texto descritivo
'reference',         // Referência externa (opcional)
'invoice_id',        // FK Invoice (opcional)
```

### Relacionamentos

- `source()` → MorphTo (Balance ou CashBox)
- `creator()` → BelongsTo User
- `invoice()` → BelongsTo Invoice

### Lógica Especial

- **Método:** `getTypeLabel()` → Retorna 'Entrada', 'Saída', 'Transferência'

---

## ⚠️ DIFERENÇAS CRÍTICAS ENTRE V1 E V2

| Funcionalidade | FinancialTransaction (V1) | BalanceTransaction (V2) | Impacto |
|----------------|---------------------------|-------------------------|---------|
| **Aprovação** | ✅ `approval_status`, `approved_by`, `approved_at` | ❌ Não existe | 🔴 ALTO |
| **Bloqueio** | ✅ `is_locked` | ❌ Não existe | 🔴 ALTO |
| **Comprovante** | ✅ `voucher_path`, `voucher_number` | ❌ Não existe | 🟡 MÉDIO |
| **Método de Pagamento** | ✅ `payment_method` | ❌ Não existe | 🟡 MÉDIO |
| **Categoria** | ✅ `category` | ❌ Não existe | 🟢 BAIXO |
| **Metadata** | ✅ `metadata` (JSON) | ❌ Não existe | 🟡 MÉDIO |
| **Running Balance** | ✅ `running_balance` | ✅ `balance_before`, `balance_after` | ✅ OK |
| **Referência Polimórfica** | ✅ `reference_type`, `reference_id` | ⚠️ Apenas `invoice_id` | 🟡 MÉDIO |
| **Direção** | ✅ `direction` (IN/OUT) | ⚠️ Implícito no `type` | ✅ OK |
| **Tipo** | ✅ 8 tipos específicos | ⚠️ 3 tipos genéricos | 🟡 MÉDIO |

---

## 🎯 RECOMENDAÇÕES DE MIGRAÇÃO

### Opção A: ENRIQUECER V2 (RECOMENDADO)

Adicionar colunas faltantes em `balance_transactions`:

```sql
ALTER TABLE balance_transactions ADD COLUMN approval_status VARCHAR(20) DEFAULT 'APPROVED';
ALTER TABLE balance_transactions ADD COLUMN approved_by CHAR(36) NULL;
ALTER TABLE balance_transactions ADD COLUMN approved_at TIMESTAMP NULL;
ALTER TABLE balance_transactions ADD COLUMN is_locked BOOLEAN DEFAULT FALSE;
ALTER TABLE balance_transactions ADD COLUMN voucher_path VARCHAR(255) NULL;
ALTER TABLE balance_transactions ADD COLUMN voucher_number VARCHAR(100) NULL;
ALTER TABLE balance_transactions ADD COLUMN payment_method VARCHAR(100) NULL;
ALTER TABLE balance_transactions ADD COLUMN category VARCHAR(100) NULL;
ALTER TABLE balance_transactions ADD COLUMN metadata JSON NULL;
ALTER TABLE balance_transactions ADD COLUMN reference_type VARCHAR(255) NULL;
ALTER TABLE balance_transactions ADD COLUMN reference_id CHAR(36) NULL;
```

**Vantagens:**
- ✅ Mantém a arquitetura polimórfica V2
- ✅ Adiciona funcionalidades de auditoria
- ✅ Permite deprecar FinancialTransaction completamente

**Desvantagens:**
- ⚠️ Requer migration e atualização do Model

---

### Opção B: MANTER COEXISTÊNCIA (NÃO RECOMENDADO)

Manter ambos os sistemas e usar FinancialTransaction apenas para auditoria avançada.

**Vantagens:**
- ✅ Não quebra código existente

**Desvantagens:**
- ❌ Duplicação de lógica
- ❌ Risco de inconsistência
- ❌ Complexidade de manutenção

---

## 📊 PLANO DE AÇÃO SUGERIDO

### Fase 3 (Próxima):
1. ✅ Criar migration para enriquecer `balance_transactions`
2. ✅ Atualizar Model `BalanceTransaction` com novos campos
3. ✅ Adicionar métodos `approve()`, `reject()`, `lock()` em BalanceTransaction
4. ✅ Migrar métodos do FinancialService para usar V2
5. ✅ Atualizar FinancialTransactionController para usar apenas V2
6. ✅ Deprecar FinancialTransaction (soft delete da tabela)

### Fase 4:
7. ✅ Migrar dados históricos de `financial_transactions` → `balance_transactions`
8. ✅ Remover FinancialService (ou tornar wrapper de V2)
9. ✅ Remover Model FinancialTransaction
10. ✅ Drop table `financial_transactions`

---

## ✅ CONCLUSÃO

**Status Atual:**
- ✅ V2 está funcional para operações básicas (credit/debit)
- ⚠️ V1 ainda é usado pelo FinancialService
- ⚠️ Faltam funcionalidades de auditoria em V2

**Próximo Passo:**
- 🎯 Enriquecer BalanceTransaction com campos de auditoria
- 🎯 Migrar FinancialService para usar V2 exclusivamente
- 🎯 Deprecar FinancialTransaction

---

**Documento gerado automaticamente pela Fase 2 — Blindagem de Segurança**
