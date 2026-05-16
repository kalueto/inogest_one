# ✅ CHECKLIST DE INTEGRAÇÃO - MÓDULO DE PLANEJAMENTO DE COMPRAS

## 📋 Visão Geral
Este checklist garante que o módulo de Planejamento de Compras está completamente integrado e pronto para uso.

---

## 1️⃣ BANCO DE DADOS

### Migrations
- [ ] `create_purchase_requests_table.php` - Executada
- [ ] `create_purchase_request_items_table.php` - Executada
- [ ] `create_purchase_plans_table.php` - Executada
- [ ] `create_purchase_plan_purchase_request_table.php` - Executada
- [ ] Verificar índices criados corretamente
- [ ] Verificar foreign keys funcionando

### Seeders
- [ ] `AreasSeeder.php` - Executado (7 áreas padrão)
- [ ] Verificar áreas criadas com company_id correto

### Verificação
```bash
# Executar migrations
./vendor/bin/sail artisan migrate

# Executar seeders
./vendor/bin/sail artisan db:seed --class=AreasSeeder

# Verificar tabelas
./vendor/bin/sail mysql -u sail -ppassword -e "SHOW TABLES LIKE 'purchase%';"
```

---

## 2️⃣ MODELS

### Models Criados
- [ ] `PurchaseRequest.php` - Com BelongsToCompany trait
- [ ] `PurchaseRequestItem.php` - Com company_id (sem trait)
- [ ] `PurchasePlan.php` - Com BelongsToCompany trait
- [ ] Relacionamentos configurados corretamente
- [ ] Scopes de status funcionando
- [ ] Método `recalcularTotal()` testado

### Verificação
```bash
# Testar no Tinker
./vendor/bin/sail artisan tinker

# Verificar relacionamentos
$request = App\Models\PurchaseRequest::first();
$request->area;
$request->user;
$request->items;
$request->purchasePlans;
```

---

## 3️⃣ SERVICES

### Services Criados
- [ ] `PurchaseRequestService.php` - 6 métodos
  - [ ] `getLastPrice()` - Captura preço do caixa
  - [ ] `createRequest()` - Cria pedido com auto-preço
  - [ ] `validateRequest()` - Valida pedido
  - [ ] `rejectRequest()` - Rejeita com motivo
  - [ ] `adjustItemQuantity()` - Ajusta quantidade
  - [ ] `groupItemsByProduct()` - Agrupa duplicatas

- [ ] `PurchasePlanService.php` - 4 métodos
  - [ ] `consolidate()` - Consolida pedidos
  - [ ] `generateReport()` - Gera relatório
  - [ ] `compareWithCashBox()` - Compara com caixa
  - [ ] `getItemsGroupedByArea()` - Agrupa por área

### Verificação
```bash
# Executar teste de fluxo completo
php tests/test-purchase-planning-flow.php
```

---

## 4️⃣ CONTROLLERS

### Controllers Criados
- [ ] `PurchaseRequestController.php` - 10 métodos
  - [ ] `index()` - Lista com filtros
  - [ ] `create()` - Formulário
  - [ ] `store()` - Salva pedido
  - [ ] `show()` - Detalhes
  - [ ] `validate()` - Valida pedido
  - [ ] `reject()` - Rejeita pedido
  - [ ] `adjustItem()` - Ajusta item
  - [ ] `getLastPrice()` - API de preço
  - [ ] `destroy()` - Exclui pedido

- [ ] `PurchasePlanController.php` - 10 métodos
  - [ ] `index()` - Lista planos
  - [ ] `dashboard()` - Dashboard inbox
  - [ ] `consolidate()` - Consolida pedidos
  - [ ] `show()` - Detalhes do plano
  - [ ] `approve()` - Aprova plano
  - [ ] `startPurchasing()` - Inicia compras
  - [ ] `complete()` - Conclui plano
  - [ ] `removeRequest()` - Remove pedido
  - [ ] `exportPdf()` - Exporta PDF
  - [ ] `destroy()` - Exclui plano

### Verificação
```bash
# Verificar rotas registradas
./vendor/bin/sail artisan route:list | grep purchase
```

---

## 5️⃣ ROUTES

### Rotas Registradas
- [ ] 10 rotas de `purchase-requests`
- [ ] 11 rotas de `purchase-plans`
- [ ] Middleware `auth` aplicado
- [ ] Middleware `gestor` aplicado em planos
- [ ] API route para `getLastPrice`

### Verificação
```bash
# Listar todas as rotas do módulo
./vendor/bin/sail artisan route:list --path=purchase
```

---

## 6️⃣ VIEWS

### Views Criadas
- [ ] `purchase-requests/index.blade.php` - Lista com tabs
- [ ] `purchase-requests/create.blade.php` - Formulário dinâmico
- [ ] `purchase-requests/show.blade.php` - Detalhes + ações
- [ ] `purchase-plans/dashboard.blade.php` - Inbox consolidação
- [ ] `purchase-plans/index.blade.php` - Lista de planos
- [ ] `purchase-plans/show.blade.php` - Detalhes + relatório

### Componentes Alpine.js
- [ ] Formulário dinâmico de produtos
- [ ] Fetch automático de preços
- [ ] Cálculo de subtotais em tempo real
- [ ] Filtros de status
- [ ] Tabs para Gestor/Chefe

### Verificação
```bash
# Verificar arquivos criados
ls -la resources/views/purchase-requests/
ls -la resources/views/purchase-plans/
```

---

## 7️⃣ TESTES

### Scripts de Teste
- [ ] `test-purchase-planning-flow.php` - Fluxo completo
  - [ ] Criação de pedidos
  - [ ] Validação/Rejeição
  - [ ] Consolidação
  - [ ] Relatórios
  - [ ] Comparação com caixa
  - [ ] Workflow completo

- [ ] `test-purchase-planning-isolation.php` - Multi-tenant
  - [ ] Isolamento de pedidos
  - [ ] Isolamento de planos
  - [ ] Isolamento de itens
  - [ ] Relacionamentos isolados
  - [ ] Bloqueio de consolidação cruzada

### Executar Testes
```bash
# Teste de fluxo completo
php tests/test-purchase-planning-flow.php

# Teste de isolamento
php tests/test-purchase-planning-isolation.php
```

---

## 8️⃣ SEGURANÇA MULTI-TENANT

### Verificações de Isolamento
- [ ] Todos os models têm `company_id`
- [ ] Trait `BelongsToCompany` aplicado
- [ ] Queries filtram por `company_id`
- [ ] Controllers resolvem `company_id` do usuário
- [ ] Relacionamentos respeitam isolamento
- [ ] Não há vazamento entre empresas

### Verificação
```bash
# Executar auditoria multi-tenant
php tests/audit-multi-tenant.php
```

---

## 9️⃣ FUNCIONALIDADES DE NEGÓCIO

### Captura de Preços
- [ ] Busca último preço em `cash_boxes`
- [ ] Fallback para `product.unit_price`
- [ ] API `/purchase-requests/api/last-price` funcionando

### Consolidação
- [ ] Agrupa produtos duplicados
- [ ] Soma quantidades corretamente
- [ ] Mantém rastreabilidade por área
- [ ] Calcula média de preços

### Comparação Financeira
- [ ] Calcula saldo disponível em caixa
- [ ] Compara com total do plano
- [ ] Exibe alerta se insuficiente

### Workflow
- [ ] Pedido: pendente → validado → em_plano
- [ ] Plano: rascunho → aprovado → em_compras → concluido
- [ ] Rejeição registra motivo

---

## 🔟 INTERFACE DO USUÁRIO

### Experiência do Chefe de Área
- [ ] Pode criar pedidos para sua área
- [ ] Vê apenas seus próprios pedidos
- [ ] Recebe feedback de validação/rejeição
- [ ] Pode excluir pedidos pendentes

### Experiência do Gestor
- [ ] Vê todos os pedidos (tab "Todos")
- [ ] Pode validar/rejeitar pedidos
- [ ] Dashboard mostra pedidos por área
- [ ] Pode consolidar múltiplos pedidos
- [ ] Vê comparação com caixa
- [ ] Gerencia workflow do plano

### Elementos Visuais
- [ ] Badges de status coloridos
- [ ] Alertas de prioridade
- [ ] Sticky sidebar com ações
- [ ] Tabelas responsivas
- [ ] Modais para rejeição
- [ ] Botões de exportação

---

## 1️⃣1️⃣ INTEGRAÇÃO COM OUTROS MÓDULOS

### Dependências
- [ ] `areas` - Áreas funcionais
- [ ] `products` - Produtos cadastrados
- [ ] `users` - Usuários e perfis
- [ ] `cash_boxes` - Histórico de preços
- [ ] `profiles` - Permissões por role

### Verificar Relacionamentos
```bash
# No Tinker
$request = App\Models\PurchaseRequest::first();
$request->area; // Deve retornar Area
$request->user; // Deve retornar User
$request->items->first()->product; // Deve retornar Product
```

---

## 1️⃣2️⃣ DOCUMENTAÇÃO

### Documentos Atualizados
- [ ] README.md - Menciona módulo de compras
- [ ] ARQUITETURA.md - Documenta fluxo de compras
- [ ] CHECKLIST.md - Fase 4 marcada como concluída

### Comentários no Código
- [ ] Services documentados
- [ ] Controllers com docblocks
- [ ] Models com relacionamentos explicados

---

## 1️⃣3️⃣ PERFORMANCE

### Otimizações
- [ ] Eager loading em listagens (`with()`)
- [ ] Índices em foreign keys
- [ ] Paginação em listagens
- [ ] Cache de saldo de caixa (opcional)

### Verificação
```bash
# Verificar queries N+1
./vendor/bin/sail artisan debugbar:clear
# Acessar /purchase-requests e verificar Debugbar
```

---

## 1️⃣4️⃣ DEPLOY

### Preparação para Produção
- [ ] Migrations testadas em staging
- [ ] Seeders executados
- [ ] Permissões de perfis configuradas
- [ ] Variáveis de ambiente configuradas
- [ ] Assets compilados (`npm run build`)

### Comandos de Deploy
```bash
# Produção
php artisan migrate --force
php artisan db:seed --class=AreasSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

## ✅ CHECKLIST FINAL

Antes de marcar como concluído, verificar:

- [ ] ✅ Todos os testes passam
- [ ] ✅ Isolamento multi-tenant verificado
- [ ] ✅ Interface funciona em todos os roles
- [ ] ✅ Workflow completo testado
- [ ] ✅ Documentação atualizada
- [ ] ✅ Código revisado
- [ ] ✅ Performance aceitável
- [ ] ✅ Pronto para produção

---

## 📊 STATUS ATUAL

**Módulo:** Planejamento de Compras  
**Fase:** 6 - Testing e Integration  
**Progresso:** 100%  
**Status:** ✅ CONCLUÍDO

**Última atualização:** {{ date('d/m/Y') }}
