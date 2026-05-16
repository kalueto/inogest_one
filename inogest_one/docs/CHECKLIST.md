# ✅ Checklist de Implementação - Inogest-One

> Acompanhe o progresso de cada tarefa do projeto

---

## 🎯 Fase 1: Fundação (Semanas 1-2)

### Infraestrutura Docker
- [x] ✅ **docker-compose.yml** configurado com MySQL 8.4
- [x] ✅ **Redis** 7 adicionado para cache/filas
- [x] ✅ **Worker** de filas processamento assíncrono
- [x] ✅ **Scheduler** para tarefas cron
- [x] ✅ **Vite** dev server para React
- [x] ✅ **Volumes** persistentes para MySQL e Redis
- [x] ✅ **Healthchecks** nos serviços

### Configuração de Ambiente
- [x] ✅ **.env.example** atualizado com todas variáveis
- [x] ✅ **.env** configurado para MySQL + Redis
- [x] ✅ **CACHE_STORE** = redis
- [x] ✅ **SESSION_DRIVER** = redis
- [x] ✅ **QUEUE_CONNECTION** = redis
- [x] ✅ **REDIS_HOST** configurado corretamente

### Documentação
- [x] ✅ **ARQUITETURA.md** criado (1122 linhas)
- [x] ✅ **INICIALIZACAO.md** criado (guia rápido)
- [x] ✅ **README.md** criado (visão geral)
- [x] ✅ **CHECKLIST.md** (este arquivo)
- [x] ✅ **scripts/setup.sh** (automação)

### Models e Migrations
- [x] ✅ **User** model existente
- [x] ✅ **Product** model existente
- [x] ✅ **Invoice** model existente
- [x] ✅ **Lot** model existente
- [x] ✅ **Movement** model existente
- [x] ✅ **Migration** create_inventory_structure
- [ ] ⏳ **Tenant** model (stancl/tenancy)
- [ ] ⏳ **Profile** model
- [ ] ⏳ **Area** model
- [ ] ⏳ **Settings** model
- [ ] ⏳ **Loss** model
- [ ] ⏳ **InvoiceItem** model
- [ ] ⏳ **InternalRequisition** model
- [ ] ⏳ **ProductionStock** model
- [ ] ⏳ **BillOfMaterials** model
- [ ] ⏳ **BOMItem** model
- [ ] ⏳ **ProductionAudit** model
- [ ] ⏳ **ShiftInventory** model
- [ ] ⏳ **DailySalesMap** model
- [ ] ⏳ **Balance** model
- [ ] ⏳ **CashBox** model
- [ ] ⏳ **Supplier** model
- [ ] ⏳ **SupplierHistory** model
- [ ] ⏳ **PurchasePlan** model
- [ ] ⏳ **ConsumptionCache** model

### Multi-Tenant (stancl/tenancy)
- [ ] ⏳ Instalar pacote `stancl/tenancy`
- [ ] ⏳ Publicar configuração
- [ ] ⏳ Configurar database connections
- [ ] ⏳ Criar Tenant model
- [ ] ⏳ Configurar domains
- [ ] ⏳ Testar isolamento de dados

### Autenticação
- [ ] ⏳ Instalar Laravel Sanctum
- [ ] ⏳ Configurar middleware
- [ ] ⏳ Criar rotas de login/register
- [ ] ⏳ Criar controller de autenticação
- [ ] ⏳ Testar API tokens

---

## 📦 Fase 2: Core de Estoque (Semanas 3-5)

### CRUD de Produtos
- [ ] ⏳ ProductController (CRUD completo)
- [ ] ⏳ ProductRequest (validação)
- [ ] ⏳ ProductResource (API resource)
- [ ] ⏳ Testes unitários

### CRUD de Fornecedores
- [ ] ⏳ SupplierController (CRUD completo)
- [ ] ⏳ SupplierRequest (validação)
- [ ] ⏳ SupplierResource (API resource)
- [ ] ⏳ Testes unitários

### Entrada de Faturas
- [ ] ⏳ InvoiceController (store)
- [ ] ⏳ InvoiceService (createInvoice)
- [ ] ⏳ InvoiceRequest (validação)
- [ ] ⏳ InvoiceResource (API resource)
- [ ] ⏳ Transação atômica (header + items + lots)
- [ ] ⏳ Movimentações automáticas
- [ ] ⏳ Testes de integração

### Saída de Estoque
- [ ] ⏳ StockOutController
- [ ] ⏳ StockOutService (FIFO)
- [ ] ⏳ Validação de estoque suficiente
- [ ] ⏳ Baixa automática de lotes
- [ ] ⏳ Testes de integração

### Registro de Perdas
- [ ] ⏳ LossController
- [ ] ⏳ LossService
- [ ] ⏳ LossRequest (validação)
- [ ] ⏳ Justificativa obrigatória
- [ ] ⏳ Testes unitários

### Requisições Internas
- [ ] ⏳ InternalRequisitionController
- [ ] ⏳ InternalRequisitionService
- [ ] ⏳ Workflow de aprovação
- [ ] ⏳ Notificações

### Frontend - Estoque
- [ ] ⏳ Configurar React no projeto
- [ ] ⏳ Criar estrutura de pastas
- [ ] ⏳ Dashboard de estoque
- [ ] ⏳ Lista de produtos
- [ ] ⏳ Formulário de entrada
- [ ] ⏳ Formulário de saída
- [ ] ⏳ Histórico de movimentações

---

## 🏭 Fase 3: Produção e BOM (Semanas 6-8)

### Fichas Técnicas (BOM)
- [ ] ⏳ BillOfMaterialsController
- [ ] ⏳ BOMItemController
- [ ] ⏳ BOMService (cálculo de custo)
- [ ] ⏳ Versionamento de fichas
- [ ] ⏳ Validação de ingredientes

### Auditoria de Produção
- [ ] ⏳ ProductionAuditController
- [ ] ⏳ ProductionAuditService
- [ ] ⏳ Cálculo de variance
- [ ] ⏳ Relatórios de desvios

### Inventário de Turno
- [ ] ⏳ ShiftInventoryController
- [ ] ⏳ ShiftInventoryService
- [ ] ⏳ Abertura de turno
- [ ] ⏳ Fecho de turno
- [ ] ⏳ Conciliação

### Mapa de Vendas
- [ ] ⏳ DailySalesMapController
- [ ] ⏳ DailySalesMapService
- [ ] ⏳ Conciliação vendas x consumo
- [ ] ⏳ Cálculo de divergências

### Frontend - Produção
- [ ] ⏳ Dashboard de produção
- [ ] ⏳ Fichas técnicas (CRUD)
- [ ] ⏳ Auditoria de produção
- [ ] ⏳ Inventário de turno

---

## 💰 Fase 4: Financeiro e Compras (Semanas 9-10)

### Controle de Saldos
- [ ] ⏳ BalanceController
- [ ] ⏳ BalanceService
- [ ] ⏳ Conciliação bancária
- [ ] ⏳ Transferências entre contas

### Caixa (CashBox)
- [ ] ⏳ CashBoxController
- [ ] ⏳ CashBoxService
- [ ] ⏳ Controle de responsável
- [ ] ⏳ Sangrias e suprimentos

### Planos de Compra
- [ ] ⏳ PurchasePlanController
- [ ] ⏳ PurchasePlanService
- [ ] ⏳ Workflow de aprovação
- [ ] ⏳ Integração com estoque

### Frontend - Financeiro
- [ ] ⏳ Dashboard financeiro
- [ ] ⏳ Controle de saldos
- [ ] ⏳ Planos de compra
- [ ] ⏳ Relatórios financeiros

---

## 🤖 Fase 5: Inteligência e Automação (Semanas 11-13)

### Motor de Consumo Médio
- [ ] ⏳ ConsumptionPredictionService
- [ ] ⏳ Cálculo de média móvel
- [ ] ⏳ Tendência (crescente/decrescente)
- [ ] ⏳ ConsumoCache (tabela de performance)
- [ ] ⏳ Job assíncrono de cálculo

### Alertas de Ruptura
- [ ] ⏳ StockAlertService
- [ ] ⏳ Cálculo de semanas até ruptura
- [ ] ⏳ Níveis de risco (crítico/alto/médio/baixo)
- [ ] ⏳ Notificações automáticas

### OCR de Faturas
- [ ] ⏳ OcrInvoiceService
- [ ] ⏳ Integração com Tesseract
- [ ] ⏳ Extração de padrões (NIF, data, total)
- [ ] ⏳ Extração de itens
- [ ] ⏳ Validação de dados extraídos

### IA para Sugestão de Compras
- [ ] ⏳ AiPurchaseSuggestionService
- [ ] ⏳ Integração com Groq API (free-tier)
- [ ] ⏳ Integração com Ollama (local)
- [ ] ⏳ Geração de planos inteligentes
- [ ] ⏳ Priorização por urgência

### Jobs Assíncronos
- [ ] ⏳ CalculateConsumptionCache (Job)
- [ ] ⏳ ProcessOcrInvoice (Job)
- [ ] ⏳ GenerateReportPdf (Job)
- [ ] ⏳ SendEmailNotification (Job)
- [ ] ⏳ CriticalStockAlert (Job)

---

## 🏢 Fase 6: SaaS e Licenciamento (Semanas 14-15)

### Multi-Tenant Setup
- [ ] ⏳ stancl/tenancy configurado
- [ ] ⏳ Schema por tenant (ou tenant_id)
- [ ] ⏳ Central domains configurados
- [ ] ⏳ Tenant initialization

### Middleware de Licenciamento
- [ ] ⏳ CheckSubscription middleware
- [ ] ⏳ Bloqueio por vencimento
- [ ] ⏳ Quota de relatórios por plano
- [ ] ⏳ Paywall dinâmico

### Planos e Assinaturas
- [ ] ⏳ Modelo de planos (Base/Médio/Master)
- [ ] ⏳ Controle de quotas
- [ ] ⏳ Faturamento SaaS
- [ ] ⏳ Renovação automática

### Frontend - Paywall
- [ ] ⏳ PaywallModal component
- [ ] ⏳ SubscriptionWarning banner
- [ ] ⏳ QuotaProgress indicator
- [ ] ⏳ Upgrade plan page

---

## 📊 Fase 7: Relatórios e Exportação (Semanas 16-17)

### Relatórios PDF
- [ ] ⏳ Spatie Browsershot instalado
- [ ] ⏳ ReportService (PDF generation)
- [ ] ⏳ Relatório de estoque
- [ ] ⏳ Relatório de movimentações
- [ ] ⏳ Relatório de produção
- [ ] ⏳ Relatório financeiro

### Exportação Excel
- [ ] ⏳ Laravel Excel instalado
- [ ] ⏳ Export classes
- [ ] ⏳ Exportação de produtos
- [ ] ⏳ Exportação de movimentações
- [ ] ⏳ Exportação de relatórios

### Dashboard Analítico
- [ ] ⏳ Dashboard metrics
- [ ] ⏳ Gráficos de consumo
- [ ] ⏳ KPIs de performance
- [ ] ⏳ Tendências e previsões

### Emails Automatizados
- [ ] ⏳ Mailtrap configurado
- [ ] ⏳ CriticalStockAlert (email)
- [ ] ⏳ SubscriptionExpiring (email)
- [ ] ⏳ DailyReport (email)

---

## 🧪 Fase 8: Testes e Deploy (Semanas 18-20)

### Testes Unitários
- [ ] ⏳ Testes de Models
- [ ] ⏳ Testes de Services
- [ ] ⏳ Testes de Jobs
- [ ] ⏳ Code coverage > 80%

### Testes de Integração
- [ ] ⏳ Testes de API endpoints
- [ ] ⏳ Testes de database transactions
- [ ] ⏳ Testes de filas
- [ ] ⏳ Testes de cache

### Testes E2E
- [ ] ⏳ Playwright ou Cypress instalado
- [ ] ⏳ Testes de fluxo completo
- [ ] ⏳ Testes de autenticação
- [ ] ⏳ Testes de CRUDs principais

### CI/CD
- [ ] ⏳ GitHub Actions configurado
- [ ] ⏳ Pipeline de testes
- [ ] ⏳ Pipeline de build
- [ ] ⏳ Deploy automático

### Produção
- [ ] ⏳ Servidor configurado
- [ ] ⏳ SSL/HTTPS
- [ ] ⏳ Backup automático
- [ ] ⏳ Monitoramento (Sentry, LogRocket)
- [ ] ⏳ Performance tuning

---

## 📈 Resumo do Progresso

### Por Fase

| Fase | Total | Concluído | Em Progresso | Pendente | % |
|------|-------|-----------|--------------|----------|---|
| **1. Fundação** | 35 | 17 | 0 | 18 | 49% |
| **2. Core Estoque** | 35 | 0 | 0 | 35 | 0% |
| **3. Produção** | 24 | 0 | 0 | 24 | 0% |
| **4. Financeiro** | 20 | 0 | 0 | 20 | 0% |
| **5. Inteligência** | 25 | 0 | 0 | 25 | 0% |
| **6. SaaS** | 16 | 0 | 0 | 16 | 0% |
| **7. Relatórios** | 20 | 0 | 0 | 20 | 0% |
| **8. Testes/Deploy** | 25 | 0 | 0 | 25 | 0% |
| **TOTAL** | **200** | **17** | **0** | **183** | **8.5%** |

### Por Categoria

| Categoria | Progresso |
|-----------|-----------|
| **Infraestrutura** | ✅ 100% |
| **Documentação** | ✅ 100% |
| **Models** | 🔄 21% (5/23) |
| **Migrations** | 🔄 15% |
| **Controllers** | ⏳ 0% |
| **Services** | ⏳ 0% |
| **Frontend** | ⏳ 0% |
| **Testes** | ⏳ 0% |

---

## 🎯 Próximas Tarefas (Prioridade)

1. [ ] Instalar `stancl/tenancy` via Composer
2. [ ] Criar migrations das 18 tabelas pendentes
3. [ ] Implementar Models com relacionamentos
4. [ ] Configurar Laravel Sanctum
5. [ ] Criar seeders para dados de teste

---

**Última atualização:** 30 de Março de 2026  
**Responsável:** Olimpiokalueto
