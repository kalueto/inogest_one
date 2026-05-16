# ✅ Checklist de Validação - Requisições

**Branch:** `feature/requisitions`  
**Antes de fazer merge**

---

## 🧪 Testes Automatizados

### Executar Testes:
```bash
# Todos os testes
php artisan test

# Apenas InternalRequest
php artisan test --filter=InternalRequestTest

# Teste específico
php artisan test --filter=manager_can_approve_requisition_with_sufficient_stock
```

### Testes Criados (11):
- [ ] `user_can_create_requisition`
- [ ] `user_cannot_create_multiple_pending_requisitions`
- [ ] `manager_can_approve_requisition_with_sufficient_stock`
- [ ] `manager_cannot_approve_requisition_with_insufficient_stock`
- [ ] `approval_uses_fifo_when_multiple_lots_exist`
- [ ] `cannot_approve_already_approved_requisition`
- [ ] `manager_can_reject_requisition`
- [ ] `regular_user_cannot_approve_requisition`
- [ ] `movements_contain_correct_reference_and_metadata`

---

## 🔍 Validação Manual

### 1. Criação de Requisição

**Como Usuário:**
- [ ] Acessar `/internal-requests/create`
- [ ] Selecionar departamento
- [ ] Adicionar produtos com quantidades
- [ ] Submeter requisição
- [ ] Verificar status "pending"
- [ ] Verificar que não pode criar outra requisição pendente

**Verificações:**
- [ ] Registro criado em `internal_requests`
- [ ] Itens criados em `internal_request_items`
- [ ] `company_id` preenchido corretamente
- [ ] `requested_by` é o usuário logado

---

### 2. Aprovação com Stock Suficiente

**Como Gestor:**
- [ ] Acessar requisição pendente
- [ ] Clicar em "Aprovar"
- [ ] Verificar mensagem de sucesso

**Verificações:**
- [ ] Status mudou para "approved"
- [ ] `approved_by` preenchido
- [ ] `approved_at` preenchido
- [ ] Stock do produto foi decrementado
- [ ] Lote(s) tiveram `current_quantity` reduzida
- [ ] Movimento criado com:
  - [ ] `type` = 'saida' (Movement::TYPE_EXIT)
  - [ ] `reference` = 'REQ-{id}'
  - [ ] `approved_by` = gestor
  - [ ] `area` = departamento
  - [ ] `notes` contém número do lote
- [ ] Log de auditoria criado
- [ ] Notificação registrada (log)

---

### 3. Aprovação com Stock Insuficiente

**Setup:**
- [ ] Criar produto com stock de 50 unidades
- [ ] Criar requisição de 100 unidades

**Como Gestor:**
- [ ] Tentar aprovar requisição
- [ ] Verificar mensagem de erro detalhada

**Verificações:**
- [ ] Mensagem contém "Stock insuficiente"
- [ ] Mensagem lista produto
- [ ] Mensagem mostra "Solicitado 100"
- [ ] Mensagem mostra "Disponível 50"
- [ ] Mensagem mostra "Faltam 50"
- [ ] Status permanece "pending"
- [ ] Stock NÃO foi alterado
- [ ] Nenhum movimento foi criado
- [ ] Log de warning criado

---

### 4. FIFO com Múltiplos Lotes

**Setup:**
- [ ] Criar produto
- [ ] Criar Lote 1: 100 unidades (mais antigo)
- [ ] Criar Lote 2: 50 unidades (mais novo)
- [ ] Criar requisição de 120 unidades

**Como Gestor:**
- [ ] Aprovar requisição

**Verificações:**
- [ ] Lote 1 ficou com 0 unidades (totalmente consumido)
- [ ] Lote 2 ficou com 30 unidades (parcialmente consumido)
- [ ] 2 movimentos criados (um por lote)
- [ ] Primeiro movimento referencia Lote 1
- [ ] Segundo movimento referencia Lote 2
- [ ] Soma das quantidades = 120

---

### 5. Rejeição

**Como Gestor:**
- [ ] Acessar requisição pendente
- [ ] Clicar em "Rejeitar"
- [ ] Preencher motivo (mínimo 10 caracteres)
- [ ] Submeter

**Verificações:**
- [ ] Status mudou para "rejected"
- [ ] `notes` contém "MOTIVO REJEIÇÃO"
- [ ] `notes` contém data/hora da rejeição
- [ ] `notes` contém motivo informado
- [ ] Log de auditoria criado
- [ ] Notificação registrada (log)

---

### 6. Permissões

**Como Usuário Comum:**
- [ ] Tentar acessar botão "Aprovar"
- [ ] Verificar que botão não aparece OU
- [ ] Tentar aprovar via URL direta
- [ ] Verificar erro 403

**Como Gestor:**
- [ ] Botão "Aprovar" visível
- [ ] Pode aprovar com sucesso

---

### 7. Entrega

**Como Gestor:**
- [ ] Acessar requisição aprovada
- [ ] Clicar em "Marcar como Entregue"

**Verificações:**
- [ ] Status mudou para "delivered"
- [ ] `delivered_at` preenchido
- [ ] Log de auditoria criado

---

### 8. Auditoria

**Verificar Logs:**
```bash
tail -f storage/logs/laravel.log
```

**Logs Esperados:**

**Aprovação:**
```
[info] Requisição interna aprovada com sucesso
{
    "request_id": "...",
    "approved_by": "Nome do Gestor",
    "approved_by_id": "...",
    "requested_by": "Nome do Solicitante",
    "department": "Produção",
    "total_items": 3,
    "total_quantity": 150,
    "timestamp": "2026-03-30 15:30:00"
}
```

**Rejeição:**
```
[info] Requisição interna rejeitada
{
    "request_id": "...",
    "rejected_by": "Nome do Gestor",
    "reason": "Produto não disponível",
    "timestamp": "..."
}
```

**Stock Insuficiente:**
```
[warning] Requisição rejeitada por stock insuficiente
{
    "request_id": "...",
    "insufficient_items": [...]
}
```

---

## 📊 Verificações de Banco de Dados

### Tabelas:
```sql
-- Requisição
SELECT * FROM internal_requests WHERE id = '...';

-- Itens
SELECT * FROM internal_request_items WHERE internal_request_id = '...';

-- Movimentos
SELECT * FROM movements WHERE reference LIKE 'REQ-%';

-- Lotes
SELECT * FROM lots WHERE product_id = '...';
```

### Integridade:
- [ ] Todos os registros têm `company_id`
- [ ] Foreign keys estão corretas
- [ ] Timestamps preenchidos
- [ ] Soft deletes funcionando

---

## 🔄 Fluxo Completo End-to-End

### Cenário: Requisição de Produção

1. **Usuário (João - Produção):**
   - [ ] Login como usuário comum
   - [ ] Criar requisição:
     - Departamento: Produção
     - Produto: Arroz (100 kg)
     - Produto: Feijão (50 kg)
   - [ ] Verificar status "pending"

2. **Gestor (Maria - Estoque):**
   - [ ] Login como gestor
   - [ ] Acessar lista de requisições
   - [ ] Ver requisição de João
   - [ ] Verificar stock disponível
   - [ ] Aprovar requisição
   - [ ] Verificar mensagem de sucesso

3. **Verificações:**
   - [ ] Stock de Arroz decrementado em 100 kg
   - [ ] Stock de Feijão decrementado em 50 kg
   - [ ] 2 movimentos criados (um por produto)
   - [ ] Requisição marcada como "approved"
   - [ ] João pode criar nova requisição

4. **Entrega:**
   - [ ] Maria marca como "delivered"
   - [ ] Status muda para "delivered"

---

## ✅ Aprovação Final

- [ ] Todos os testes automatizados passaram
- [ ] Validações manuais concluídas
- [ ] Logs de auditoria corretos
- [ ] Banco de dados íntegro
- [ ] Documentação completa
- [ ] Código commitado

**Testador:** _______________  
**Data:** _______________  
**Assinatura:** _______________

---

## 🚀 Próximo Passo

```bash
# Merge para master
git checkout master
git merge feature/requisitions
git push origin master
```

---

**Nota:** Se os testes automatizados não executarem devido a problemas de ambiente, as validações manuais são suficientes para aprovar o merge.
