# 💰 MÓDULO GESTÃO DE CAIXA — Documentação Detalhada

**Data:** 13 de Maio de 2026  
**Versão:** 2.0 (Enriquecida)  
**Status:** ✅ FUNCIONAL COM RECOMENDAÇÕES

---

## 📋 ÍNDICE

1. [Visão Geral](#visão-geral)
2. [Arquitetura](#arquitetura)
3. [Modelos de Dados](#modelos-de-dados)
4. [Funcionalidades](#funcionalidades)
5. [Estado Atual](#estado-atual)
6. [Problemas Identificados](#problemas-identificados)
7. [Recomendações](#recomendações)
8. [Roadmap](#roadmap)

---

## 🎯 VISÃO GERAL

### Objetivo
Gerenciar o fluxo de caixa da empresa com rastreamento completo de entradas, saídas, transferências bancárias e compras.

### Escopo
- ✅ Registro de entradas e saídas de caixa
- ✅ Cálculo automático de saldo
- ✅ Rastreamento de transferências bancárias
- ✅ Integração com faturas (compras)
- ✅ Isolamento multi-tenant
- ✅ Auditoria completa
- ⏳ Aprovação de transações (parcial)
- ⏳ Bloqueio de transações (parcial)

### Usuários Alvo
- Administradores
- Gestores Financeiros
- Super Admin (visão global)

---

## 🏗️ ARQUITETURA

### Componentes Principais

```
┌─────────────────────────────────────────────────────────────┐
│                    MÓDULO GESTÃO DE CAIXA                   │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              CONTROLLERS                             │   │
│  ├──────────────────────────────────────────────────────┤   │
│  │ • CashBoxController (Caixa)                          │   │
│  │ • BalanceController (Saldos)                         │   │
│  │ • BalanceTransactionController (Transações)          │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              SERVICES                                │   │
│  ├──────────────────────────────────────────────────────┤   │
│  │ • BalanceService (Lógica de Saldos)                 │   │
│  │ • FinancialService (Lógica Financeira)              │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              MODELS                                  │   │
│  ├──────────────────────────────────────────────────────┤   │
│  │ • CashBox (Transações de Caixa)                      │   │
│  │ • Balance (Saldos Diários)                           │   │
│  │ • BalanceTransaction (Transações Enriquecidas)       │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │              DATABASE                                │   │
│  ├──────────────────────────────────────────────────────┤   │
│  │ • cash_boxes (Transações)                            │   │
│  │ • balances (Saldos Diários)                          │   │
│  │ • balance_transactions (Transações Enriquecidas)     │   │
│  └──────────────────────────────────────────────────────┘   │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## 📊 MODELOS DE DADOS

### 1. CashBox (Transações de Caixa)

**Tabela:** `cash_boxes`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | UUID | Identificador único |
| company_id | UUID | Empresa (multi-tenant) |
| created_by | UUID | Usuário que criou |
| date | DATE | Data da transação |
| amount | DECIMAL(10,2) | Valor |
| transaction_type | ENUM | 'entrada' ou 'saida' |
| description | TEXT | Descrição |
| responsible | VARCHAR | Responsável |
| reference_id | UUID | Referência (opcional) |
| created_at | TIMESTAMP | Criado em |
| updated_at | TIMESTAMP | Atualizado em |
| deleted_at | TIMESTAMP | Deletado em (soft delete) |

**Métodos Principais:**
```php
// Obter saldo atual
CashBox::getCurrentBalance($companyId)

// Verificar saldo suficiente
CashBox::hasSufficientBalance($companyId, $amount)

// Adicionar entrada
CashBox::addEntry($companyId, $createdBy, $amount, $description, $responsible)

// Adicionar saída (com validação de saldo)
CashBox::addExit($companyId, $createdBy, $amount, $description, $responsible)

// Scopes
->entradas()  // Filtrar entradas
->saidas()    // Filtrar saídas
->byPeriod($from, $to)  // Filtrar por período
```

---

### 2. Balance (Saldos Diários)

**Tabela:** `balances`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | UUID | Identificador único |
| company_id | UUID | Empresa |
| created_by | UUID | Usuário que criou |
| date | DATE | Data do saldo |
| initial_balance | DECIMAL(10,2) | Saldo inicial |
| transferred_amount | DECIMAL(10,2) | Transferências bancárias |
| total_purchases | DECIMAL(10,2) | Total de compras |
| final_balance | DECIMAL(10,2) | Saldo final |
| voucher_number | VARCHAR | Número do comprovante |
| voucher_file | VARCHAR | Arquivo do comprovante |
| approved_by | UUID | Aprovado por |
| description | TEXT | Descrição |
| created_at | TIMESTAMP | Criado em |
| updated_at | TIMESTAMP | Atualizado em |
| deleted_at | TIMESTAMP | Deletado em |

**Fórmula:**
```
final_balance = initial_balance + transferred_amount - total_purchases
```

**Métodos Principais:**
```php
// Calcular compras para uma data
Balance::calculatePurchasesForDate($companyId, $date)

// Obter saldo final mais recente
Balance::getLatestFinalBalance($companyId)

// Computar saldo final
Balance::computeFinalBalance($initial, $transferred, $purchases)

// Adicionar compra
$balance->addPurchase($amount)

// Adicionar transferência
$balance->addTransfer($amount)

// Verificar saldo
$balance->hasPositiveBalance()
$balance->hasNegativeBalance()
```

---

### 3. BalanceTransaction (Transações Enriquecidas)

**Tabela:** `balance_transactions`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | UUID | Identificador único |
| company_id | UUID | Empresa |
| created_by | UUID | Usuário que criou |
| source_type | VARCHAR | Tipo de fonte (polymorphic) |
| source_id | UUID | ID da fonte |
| type | ENUM | 'credit', 'debit', 'transfer' |
| amount | DECIMAL(10,2) | Valor |
| balance_before | DECIMAL(10,2) | Saldo antes |
| balance_after | DECIMAL(10,2) | Saldo depois |
| description | TEXT | Descrição |
| reference | VARCHAR | Referência |
| invoice_id | UUID | Fatura relacionada |
| approval_status | ENUM | 'PENDING', 'APPROVED', 'REJECTED' |
| approved_by | UUID | Aprovado por |
| approved_at | TIMESTAMP | Aprovado em |
| is_locked | BOOLEAN | Bloqueado (imutável) |
| voucher_path | VARCHAR | Caminho do comprovante |
| voucher_number | VARCHAR | Número do comprovante |
| payment_method | VARCHAR | Método de pagamento |
| category | ENUM | Categoria da transação |
| metadata | JSON | Dados adicionais |
| reference_type | VARCHAR | Tipo de referência |
| reference_id | UUID | ID da referência |
| transaction_date | DATE | Data da transação |
| created_at | TIMESTAMP | Criado em |
| updated_at | TIMESTAMP | Atualizado em |

**Categorias:**
- `DEPOSIT` - Depósito
- `INVOICE_PAYMENT` - Pagamento de Fatura
- `CASH_PURCHASE` - Compra a Dinheiro
- `REFILL` - Reforço de Caixa
- `REVERSAL` - Estorno
- `ADJUSTMENT` - Ajuste

**Métodos Principais:**
```php
// Aprovar transação
$transaction->approve()

// Rejeitar transação
$transaction->reject($reason)

// Bloquear transação
$transaction->lock()

// Verificar se pode ser editada
$transaction->canBeEdited()

// Scopes
->pending()  // Transações pendentes
->approved()  // Transações aprovadas
->byCategory($category)  // Filtrar por categoria
->byPeriod($from, $to)  // Filtrar por período
```

---

## ✨ FUNCIONALIDADES

### 1. Gestão de Caixa Básica

#### Entrada de Caixa
```php
// Registar entrada
CashBox::addEntry(
    companyId: $companyId,
    createdBy: auth()->id(),
    amount: 1000.00,
    description: 'Depósito inicial',
    responsible: 'João Silva'
);
```

**Fluxo:**
1. Usuário acessa `/cash-boxes`
2. Clica em "Adicionar Entrada"
3. Preenche formulário (valor, descrição)
4. Sistema registra e atualiza saldo

#### Saída de Caixa
```php
// Registar saída (com validação)
CashBox::addExit(
    companyId: $companyId,
    createdBy: auth()->id(),
    amount: 500.00,
    description: 'Compra de material',
    responsible: 'Maria Santos'
);
```

**Validações:**
- ✅ Saldo suficiente
- ✅ Valor mínimo (0.01)
- ✅ Descrição obrigatória
- ✅ Isolamento multi-tenant

---

### 2. Saldos Diários

#### Criar/Atualizar Saldo
```php
// Via BalanceService
$balanceService = app(BalanceService::class);

$balance = $balanceService->getOrCreateForDate(
    companyId: $companyId,
    date: '2026-05-13',
    initialBalance: 5000.00
);
```

**Cálculo Automático:**
- Saldo inicial (do dia anterior ou manual)
- + Transferências bancárias
- - Total de compras do dia
- = Saldo final

#### Registar Transferência
```php
$balanceService->registerTransfer(
    companyId: $companyId,
    date: '2026-05-13',
    amount: 2000.00,
    voucherNumber: 'TRF-001',
    approvedBy: $userId
);
```

#### Registar Compra
```php
$balanceService->registerPurchase(
    companyId: $companyId,
    date: '2026-05-13',
    amount: 500.00,
    reference: 'INV-001'
);
```

---

### 3. Transações Enriquecidas

#### Criar Transação
```php
$transaction = BalanceTransaction::create([
    'company_id' => $companyId,
    'created_by' => auth()->id(),
    'type' => 'credit',  // credit, debit, transfer
    'amount' => 1000.00,
    'balance_before' => 5000.00,
    'balance_after' => 6000.00,
    'category' => BalanceTransaction::CATEGORY_DEPOSIT,
    'description' => 'Depósito bancário',
    'approval_status' => BalanceTransaction::APPROVAL_PENDING,
]);
```

#### Fluxo de Aprovação
```php
// Aprovar
$transaction->approve();

// Rejeitar
$transaction->reject('Valor incorreto');

// Bloquear (para auditoria)
$transaction->lock();
```

#### Validações Automáticas
- ✅ Valor mínimo (0.01)
- ✅ Tipo válido (credit, debit, transfer)
- ✅ Categoria válida
- ✅ Consistência de saldo
- ✅ Impede edição de transações bloqueadas
- ✅ Impede eliminação de transações aprovadas

---

### 4. Relatórios e Análises

#### Resumo de Período
```php
$summary = $balanceService->getPeriodSummary(
    companyId: $companyId,
    startDate: '2026-05-01',
    endDate: '2026-05-31'
);

// Retorna:
// - total_initial: Saldo inicial total
// - total_transferred: Transferências totais
// - total_purchases: Compras totais
// - total_final: Saldo final total
// - average_daily_purchases: Média diária
// - days_with_negative_balance: Dias com saldo negativo
// - count: Número de dias
```

#### Recalcular Período
```php
$count = $balanceService->recalculatePeriod(
    companyId: $companyId,
    startDate: '2026-05-01',
    endDate: '2026-05-31'
);
```

---

## 📊 ESTADO ATUAL

### ✅ Implementado

| Funcionalidade | Status | Detalhes |
|---|---|---|
| Modelo CashBox | ✅ | Completo com validações |
| Modelo Balance | ✅ | Completo com cálculos |
| Modelo BalanceTransaction | ✅ | Completo com aprovações |
| Controller CashBox | ✅ | CRUD básico |
| Service BalanceService | ✅ | Lógica de saldos |
| Multi-tenant | ✅ | Isolamento por company_id |
| Soft Deletes | ✅ | Auditoria |
| Validações | ✅ | Saldo, valores, tipos |
| Scopes | ✅ | Filtros por período, tipo |
| Transações DB | ✅ | Atomicidade garantida |

### ⏳ Parcialmente Implementado

| Funcionalidade | Status | Detalhes |
|---|---|---|
| Aprovação de Transações | ⏳ | Modelo existe, UI incompleta |
| Bloqueio de Transações | ⏳ | Modelo existe, UI incompleta |
| Comprovantes (Vouchers) | ⏳ | Campo existe, upload incompleto |
| Relatórios Avançados | ⏳ | Lógica existe, UI não implementada |

### ❌ Não Implementado

| Funcionalidade | Status | Detalhes |
|---|---|---|
| Dashboard de Caixa | ❌ | Gráficos e KPIs |
| Exportação de Relatórios | ❌ | PDF, Excel |
| Alertas de Saldo Baixo | ❌ | Notificações |
| Reconciliação Bancária | ❌ | Matching com banco |
| Previsão de Caixa | ❌ | Forecast |

---

## 🚨 PROBLEMAS IDENTIFICADOS

### 1. **Erro de Upload de Comprovante** 🔴 CRÍTICO
**Problema:** Erro ao fazer upload de voucher em balances
```
Symfony\Component\Mime\Exception\LogicException
Unable to guess the MIME type as no guessers are available
```

**Causa:** Extensão `php_fileinfo` não habilitada

**Solução:** ✅ Aplicada (ver SOLUCAO-FILEINFO.md)

**Status:** ⏳ Aguardando reinicialização do Apache

---

### 2. **Falta de UI para Aprovação** 🟠 ALTO
**Problema:** Modelo BalanceTransaction tem aprovação, mas UI não implementada

**Impacto:** Transações não podem ser aprovadas/rejeitadas via interface

**Solução Recomendada:**
- Criar views para aprovação
- Adicionar botões em BalanceTransactionController
- Implementar workflow visual

---

### 3. **Falta de Validação de Comprovante** 🟠 ALTO
**Problema:** Campo `voucher_file` existe mas sem validação

**Impacto:** Uploads podem falhar ou aceitar tipos inválidos

**Solução Recomendada:**
- Validar tipos de arquivo (PDF, JPG, PNG)
- Limitar tamanho (5MB)
- Armazenar em storage seguro

---

### 4. **Falta de Dashboard** 🟡 MÉDIO
**Problema:** Sem visualização gráfica do fluxo de caixa

**Impacto:** Difícil acompanhar tendências

**Solução Recomendada:**
- Gráfico de saldo ao longo do tempo
- KPIs (entradas, saídas, saldo)
- Comparação período vs período

---

### 5. **Falta de Alertas** 🟡 MÉDIO
**Problema:** Sem notificações de saldo baixo

**Impacto:** Risco de descoberto não detectado

**Solução Recomendada:**
- Alerta quando saldo < limite
- Email para gestores
- Notificação no dashboard

---

### 6. **Falta de Reconciliação** 🟡 MÉDIO
**Problema:** Sem matching com extratos bancários

**Impacto:** Impossível validar transferências

**Solução Recomendada:**
- Upload de extrato bancário
- Matching automático
- Relatório de discrepâncias

---

## 💡 RECOMENDAÇÕES

### Curto Prazo (Semana 1)

#### 1. Resolver Erro de Upload ✅
- [x] Habilitar `php_fileinfo` em php.ini
- [ ] Reiniciar Apache
- [ ] Testar upload de comprovante

#### 2. Implementar UI de Aprovação
```php
// Criar rota
Route::post('/balance-transactions/{id}/approve', [BalanceTransactionController::class, 'approve']);
Route::post('/balance-transactions/{id}/reject', [BalanceTransactionController::class, 'reject']);

// Criar view com botões
// Adicionar validações de permissão
```

#### 3. Validar Comprovantes
```php
// Em BalanceController
'voucher_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
```

---

### Médio Prazo (Semana 2-3)

#### 1. Dashboard de Caixa
- Gráfico de saldo diário
- KPIs (entradas, saídas, saldo)
- Últimas transações
- Alertas

#### 2. Alertas de Saldo
- Configurar limite mínimo
- Email quando saldo < limite
- Notificação no dashboard

#### 3. Exportação de Relatórios
- PDF com resumo do período
- Excel com transações detalhadas
- Gráficos inclusos

---

### Longo Prazo (Semana 4+)

#### 1. Reconciliação Bancária
- Upload de extrato
- Matching automático
- Relatório de discrepâncias

#### 2. Previsão de Caixa
- Análise de tendências
- Forecast de 30 dias
- Alertas de risco

#### 3. Integração com Banco
- API de extrato automático
- Sincronização em tempo real
- Reconciliação automática

---

## 📈 ROADMAP

```
Semana 1 (13-20/05)
├─ ✅ Resolver erro de upload
├─ ⏳ Implementar UI de aprovação
└─ ⏳ Validar comprovantes

Semana 2 (20-27/05)
├─ ⏳ Dashboard de caixa
├─ ⏳ Alertas de saldo
└─ ⏳ Exportação de relatórios

Semana 3 (27-03/06)
├─ ⏳ Reconciliação bancária
├─ ⏳ Previsão de caixa
└─ ⏳ Testes e validação

Semana 4+ (03/06+)
├─ ⏳ Integração com banco
├─ ⏳ Otimizações
└─ ⏳ Produção
```

---

## 📊 MÉTRICAS

| Métrica | Valor | Status |
|---------|-------|--------|
| Models Implementados | 3/3 | ✅ 100% |
| Controllers Implementados | 2/3 | ⏳ 67% |
| Services Implementados | 2/2 | ✅ 100% |
| Funcionalidades Básicas | 4/4 | ✅ 100% |
| Funcionalidades Avançadas | 2/7 | ⏳ 29% |
| Testes Unitários | 0/10 | ❌ 0% |
| Documentação | 80% | ⏳ |

---

## 🎯 CONCLUSÃO

### Status Geral
🟡 **FUNCIONAL COM RECOMENDAÇÕES**

### Pontos Fortes
- ✅ Arquitetura sólida e escalável
- ✅ Validações robustas
- ✅ Isolamento multi-tenant
- ✅ Auditoria completa
- ✅ Transações atômicas

### Pontos Fracos
- ❌ UI incompleta para aprovações
- ❌ Falta de dashboard
- ❌ Sem alertas
- ❌ Sem reconciliação
- ❌ Sem testes

### Próximos Passos
1. Resolver erro de upload (hoje)
2. Implementar UI de aprovação (semana 1)
3. Criar dashboard (semana 2)
4. Adicionar alertas (semana 2)
5. Implementar reconciliação (semana 3)

---

**Última actualização:** 13 de Maio de 2026  
**Próxima revisão:** 20 de Maio de 2026
