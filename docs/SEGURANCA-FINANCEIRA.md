# 🔒 GUIA DE SEGURANÇA FINANCEIRA — Inogest-One

**Data:** 30 de Março de 2026  
**Versão:** 2.0 (Refatorado)  
**Status:** ✅ Pronto para Produção

---

## 📋 VISÃO GERAL

Este documento descreve as **garantias de segurança, consistência e confiabilidade** do sistema financeiro V2 do Inogest-One.

---

## ✅ GARANTIAS IMPLEMENTADAS

### 1. CONSISTÊNCIA DE SALDO

#### ✅ Validações Implementadas

```php
// Valor mínimo
if ($amount < 0.01) {
    throw new InvalidArgumentException('Valor mínimo: 0.01');
}

// Saldo suficiente antes de débito
if ($balance->current_balance < $amount) {
    throw new RuntimeException('Saldo insuficiente');
}

// Consistência matemática
$expected = $balance_before + amount; // para crédito
if (abs($expected - $balance_after) > 0.01) {
    throw new RuntimeException('Inconsistência de saldo');
}
```

#### ✅ Garantias

- ✅ Nenhuma operação cria ou destrói dinheiro
- ✅ Toda operação afeta saldo corretamente
- ✅ Saldo nunca fica negativo indevidamente
- ✅ `balance_before` + `amount` = `balance_after` (sempre)

---

### 2. CONCORRÊNCIA SEGURA

#### ✅ Locks Pessimistas

```php
// Lock em TODAS as operações que alteram saldo
$balance = Balance::where('company_id', $companyId)
    ->lockForUpdate()  // ← CRÍTICO
    ->firstOrFail();
```

#### ✅ Transações Atômicas

```php
DB::transaction(function () {
    // 1. Lock na fonte
    $balance = $this->getBalanceWithLock($companyId);
    
    // 2. Valida saldo
    if ($balance->current_balance < $amount) {
        throw new RuntimeException('Saldo insuficiente');
    }
    
    // 3. Atualiza saldo
    $balance->decrement('current_balance', $amount);
    
    // 4. Cria transação
    BalanceTransaction::create([...]);
});
```

#### ✅ Garantias

- ✅ Sem race conditions
- ✅ Sem saldo negativo por concorrência
- ✅ Operações atômicas (tudo ou nada)
- ✅ Rollback automático em caso de erro

---

### 3. FLUXO DE APROVAÇÃO

#### ✅ Regras de Negócio

| Operação | Valor | Status |
|----------|-------|--------|
| Depósito | Qualquer | `APPROVED` |
| Pagamento | < 10.000 | `APPROVED` |
| Pagamento | ≥ 10.000 | `PENDING` |
| Estorno | Qualquer | `APPROVED` |

#### ✅ Implementação

```php
private function determineApprovalStatus(float $amount, string $category): string
{
    // Depósitos sempre aprovados
    if ($category === BalanceTransaction::CATEGORY_DEPOSIT) {
        return BalanceTransaction::APPROVAL_APPROVED;
    }

    // Pagamentos grandes precisam aprovação
    if ($amount >= 10000.00) {
        return BalanceTransaction::APPROVAL_PENDING;
    }

    return BalanceTransaction::APPROVAL_APPROVED;
}
```

#### ✅ Métodos de Aprovação

```php
// Aprovar transação pendente
$transaction->approve();

// Rejeitar e estornar saldo
$transaction->reject('Motivo da rejeição');
```

---

### 4. BLOQUEIO DE TRANSAÇÕES

#### ✅ Proteção de Auditoria

```php
// Bloquear transação (imutável)
$transaction->lock();

// Validação automática
static::updating(function ($tx) {
    if ($tx->getOriginal('is_locked')) {
        throw new RuntimeException('Transação bloqueada não pode ser alterada');
    }
});

static::deleting(function ($tx) {
    if ($tx->is_locked) {
        throw new RuntimeException('Transação bloqueada não pode ser eliminada');
    }
});
```

#### ✅ Garantias

- ✅ Transações bloqueadas são **imutáveis**
- ✅ Não podem ser editadas
- ✅ Não podem ser apagadas
- ✅ Não podem ser estornadas
- ✅ Proteção em Service Layer + Model

---

### 5. METADATA PADRONIZADO

#### ✅ Estrutura Controlada

```php
private function buildMetadata(string $origin, array $extra = []): array
{
    return array_merge([
        'origin' => $origin,           // Origem da transação
        'timestamp' => now()->toIso8601String(),
        'user_id' => auth()->id(),
    ], $extra);
}
```

#### ✅ Exemplos de Uso

```json
// Depósito em Balance
{
  "origin": "balance_deposit",
  "timestamp": "2026-03-30T14:30:00Z",
  "user_id": "uuid-do-usuario",
  "payment_method": "Transferência"
}

// Reforço de Caixa (paired)
{
  "origin": "cashbox_refill_in",
  "timestamp": "2026-03-30T14:30:00Z",
  "user_id": "uuid-do-usuario",
  "paired_transaction_id": "uuid-da-transacao-saida"
}

// Estorno
{
  "origin": "reversal",
  "timestamp": "2026-03-30T14:30:00Z",
  "user_id": "uuid-do-usuario",
  "reversed_transaction_id": "uuid-da-transacao-original",
  "reason": "Erro no lançamento"
}
```

#### ✅ Garantias

- ✅ Estrutura consistente
- ✅ Rastreabilidade completa
- ✅ Auditoria facilitada
- ✅ Extensível sem quebrar

---

### 6. PADRÃO DE DATAS

#### ✅ Regras Claras

| Campo | Uso | Exemplo |
|-------|-----|---------|
| `transaction_date` | Data da operação (relatórios) | `2026-03-30` |
| `created_at` | Timestamp de criação (auditoria) | `2026-03-30 14:30:15` |
| `updated_at` | Timestamp de atualização | `2026-03-30 14:30:15` |

#### ✅ Implementação

```php
// Sempre usar transaction_date em queries de relatório
BalanceTransaction::whereDate('transaction_date', '>=', $from)
    ->whereDate('transaction_date', '<=', $to)
    ->get();

// created_at para auditoria
BalanceTransaction::where('created_at', '>=', now()->subDays(7))
    ->get();
```

#### ✅ Garantias

- ✅ `transaction_date` → Relatórios e análises
- ✅ `created_at` → Auditoria e rastreamento
- ✅ Permite lançamentos retroativos
- ✅ Consistência em queries

---

### 7. POLYMORPHIC CONTROLADO

#### ✅ Tipos Permitidos

```php
private const ALLOWED_REFERENCE_TYPES = [
    Invoice::class,
    // Adicionar outros tipos conforme necessário
];

private function validateReferenceType(?string $referenceType): void
{
    if ($referenceType && !in_array($referenceType, self::ALLOWED_REFERENCE_TYPES, true)) {
        throw new InvalidArgumentException('Tipo de referência não permitido');
    }
}
```

#### ✅ Garantias

- ✅ Apenas tipos explicitamente permitidos
- ✅ Validação antes de criar transação
- ✅ Evita uso livre e descontrolado
- ✅ Facilita manutenção

---

## 🛡️ PROTEÇÕES IMPLEMENTADAS

### Proteção 1: Campos Imutáveis

```php
// Campos que NÃO podem ser alterados após criação
$protectedFields = [
    'amount',
    'type',
    'source_type',
    'source_id',
    'balance_before',
    'balance_after'
];

static::updating(function ($tx) {
    foreach ($protectedFields as $field) {
        if ($tx->isDirty($field)) {
            throw new RuntimeException("Campo '{$field}' não pode ser alterado");
        }
    }
});
```

### Proteção 2: Validação de Tipo

```php
// Apenas tipos válidos
if (!in_array($tx->type, ['credit', 'debit', 'transfer'], true)) {
    throw new InvalidArgumentException('Tipo inválido');
}
```

### Proteção 3: Validação de Categoria

```php
$validCategories = [
    self::CATEGORY_DEPOSIT,
    self::CATEGORY_INVOICE_PAYMENT,
    self::CATEGORY_CASH_PURCHASE,
    self::CATEGORY_REFILL,
    self::CATEGORY_REVERSAL,
    self::CATEGORY_ADJUSTMENT,
];

if ($tx->category && !in_array($tx->category, $validCategories, true)) {
    throw new InvalidArgumentException('Categoria inválida');
}
```

### Proteção 4: Prevenção de Duplo Estorno

```php
// Verifica se já foi revertida
$alreadyReversed = BalanceTransaction::where('company_id', $tx->company_id)
    ->where('category', BalanceTransaction::CATEGORY_REVERSAL)
    ->where('metadata->reversed_transaction_id', $tx->id)
    ->exists();

if ($alreadyReversed) {
    throw new RuntimeException('Esta transação já foi estornada');
}
```

### Proteção 5: Prevenção de Estorno de Estorno

```php
if ($tx->category === BalanceTransaction::CATEGORY_REVERSAL) {
    throw new RuntimeException('Não é possível estornar um estorno');
}
```

---

## 🧪 TESTES IMPLEMENTADOS

### Testes de Consistência

- ✅ `it_deposits_to_balance_correctly`
- ✅ `it_validates_minimum_amount`
- ✅ `it_prevents_negative_balance`
- ✅ `it_validates_balance_consistency`

### Testes de Concorrência

- ✅ `it_handles_concurrent_transactions_safely`

### Testes de Aprovação

- ✅ `it_requires_approval_for_large_payments`

### Testes de Estorno

- ✅ `it_reverses_transaction_correctly`
- ✅ `it_prevents_double_reversal`
- ✅ `it_prevents_reversal_of_locked_transaction`

### Testes de Proteção

- ✅ `it_prevents_editing_approved_transactions`
- ✅ `it_prevents_deleting_approved_transactions`

### Testes de Operações Críticas

- ✅ `it_refills_cashbox_atomically`

---

## 📊 MÉTRICAS DE SEGURANÇA

### Antes da Refatoração

| Métrica | Status |
|---------|--------|
| Locks de concorrência | ❌ Ausentes |
| Validação de valor | ❌ Ausente |
| Aprovação automática | ⚠️ Tudo APPROVED |
| Metadata padronizado | ❌ Livre |
| Polymorphic validado | ❌ Livre |
| Duplo estorno | ⚠️ Possível |
| Campos imutáveis | ⚠️ Parcial |

### Depois da Refatoração

| Métrica | Status |
|---------|--------|
| Locks de concorrência | ✅ Implementado |
| Validação de valor | ✅ Implementado |
| Aprovação automática | ✅ Regras de negócio |
| Metadata padronizado | ✅ Estrutura controlada |
| Polymorphic validado | ✅ Whitelist |
| Duplo estorno | ✅ Bloqueado |
| Campos imutáveis | ✅ Protegidos |

---

## 🎯 CHECKLIST DE SEGURANÇA

### Consistência

- [x] Validação de valor mínimo (0.01)
- [x] Validação de saldo suficiente
- [x] Validação matemática (before + amount = after)
- [x] Prevenção de saldo negativo

### Concorrência

- [x] `lockForUpdate()` em todas operações
- [x] Transações atômicas (`DB::transaction`)
- [x] Rollback automático em erro

### Auditoria

- [x] Metadata padronizado
- [x] Campos imutáveis protegidos
- [x] Transações bloqueadas não podem ser alteradas
- [x] Histórico completo de operações

### Aprovação

- [x] Regras de negócio implementadas
- [x] Método `approve()` funcional
- [x] Método `reject()` com estorno

### Estorno

- [x] Validação de transação bloqueada
- [x] Prevenção de duplo estorno
- [x] Prevenção de estorno de estorno
- [x] Bloqueio automático após estorno

### Testes

- [x] 12 testes essenciais implementados
- [x] Cobertura de casos críticos
- [x] Testes de concorrência

---

## 🚀 PRÓXIMOS PASSOS

### Fase 4 (Opcional)

1. **Testes de Carga**
   - Simular 1000 transações simultâneas
   - Validar performance com locks

2. **Logs de Auditoria**
   - Implementar log de todas operações
   - Integrar com sistema de auditoria

3. **Alertas Automáticos**
   - Notificar transações pendentes
   - Alertar saldo baixo

4. **Dashboard de Aprovação**
   - Interface para aprovar/rejeitar transações
   - Filtros por valor, categoria, data

---

## 📞 SUPORTE

**Documentação Técnica:** `ARQUITETURA.md`  
**Testes:** `tests/Unit/FinancialServiceTest.php`  
**Service:** `app/Services/FinancialService.php`  
**Model:** `app/Models/BalanceTransaction.php`

---

**Sistema Financeiro V2 — Confiável, Consistente e Seguro** ✅
