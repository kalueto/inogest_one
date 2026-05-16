# 📁 Estrutura de Diretórios - Inogest-One

> Guia completo da organização do projeto

---

## 🌳 Visão Geral da Estrutura

```
inogest-one/
│
├── 📁 app/                          # Lógica da aplicação
│   ├── Http/
│   │   ├── Controllers/             # Controladores da API
│   │   │   ├── Controller.php       # Controller base
│   │   │   ├── ProductController.php
│   │   │   ├── StockController.php
│   │   │   ├── InvoiceController.php
│   │   │   ├── SupplierController.php
│   │   │   ├── BOMController.php
│   │   │   ├── ProductionAuditController.php
│   │   │   ├── BalanceController.php
│   │   │   └── PurchasePlanController.php
│   │   │
│   │   └── Middleware/
│   │       ├── CheckSubscription.php    # Verifica assinatura
│   │       ├── CheckPermission.php      # Verifica permissões
│   │       └── IdentifyTenant.php       # Identifica tenant
│   │
│   ├── Models/                    # Models Eloquent (23 entidades)
│   │   ├── User.php               # ✅ Existente
│   │   ├── Product.php            # ✅ Existente
│   │   ├── Invoice.php            # ✅ Existente
│   │   ├── Lot.php                # ✅ Existente
│   │   ├── Movement.php           # ✅ Existente
│   │   ├── Tenant.php             # ⏳ Pendente
│   │   ├── Profile.php            # ⏳ Pendente
│   │   ├── Area.php               # ⏳ Pendente
│   │   ├── Settings.php           # ⏳ Pendente
│   │   ├── Loss.php               # ⏳ Pendente
│   │   ├── InvoiceItem.php        # ⏳ Pendente
│   │   ├── InternalRequisition.php # ⏳ Pendente
│   │   ├── ProductionStock.php    # ⏳ Pendente
│   │   ├── BillOfMaterials.php    # ⏳ Pendente
│   │   ├── BOMItem.php            # ⏳ Pendente
│   │   ├── ProductionAudit.php    # ⏳ Pendente
│   │   ├── ShiftInventory.php     # ⏳ Pendente
│   │   ├── DailySalesMap.php      # ⏳ Pendente
│   │   ├── Balance.php            # ⏳ Pendente
│   │   ├── CashBox.php            # ⏳ Pendente
│   │   ├── Supplier.php           # ⏳ Pendente
│   │   ├── SupplierHistory.php    # ⏳ Pendente
│   │   ├── PurchasePlan.php       # ⏳ Pendente
│   │   └── ConsumptionCache.php   # ⏳ Pendente
│   │
│   ├── Services/                  # Regras de negócio
│   │   ├── InvoiceService.php
│   │   ├── StockOutService.php
│   │   ├── ConsumptionPredictionService.php
│   │   ├── OcrInvoiceService.php
│   │   ├── AiPurchaseSuggestionService.php
│   │   └── ReportService.php
│   │
│   ├── Jobs/                      # Processamento assíncrono
│   │   ├── CalculateConsumptionCache.php
│   │   ├── ProcessOcrInvoice.php
│   │   ├── GenerateReportPdf.php
│   │   └── SendEmailNotification.php
│   │
│   ├── Notifications/             # Notificações
│   │   ├── CriticalStockAlert.php
│   │   └── SubscriptionExpiring.php
│   │
│   └── Traits/                    # Traits reutilizáveis
│       ├── Auditable.php
│       └── HasTenant.php
│
├── 📁 bootstrap/                  # Bootstrap da aplicação
│   └── app.php
│
├── 📁 config/                     # Configurações
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   ├── session.php
│   └── tenancy.php                # ⏳ Configuração stancl/tenancy
│
├── 📁 database/                   # Banco de dados
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_03_27_130330_create_inventory_structure.php
│   │   ├── 2026_03_30_000001_create_tenants_table.php
│   │   ├── 2026_03_30_000002_create_profiles_table.php
│   │   ├── 2026_03_30_000003_create_areas_table.php
│   │   ├── 2026_03_30_000004_create_settings_table.php
│   │   ├── 2026_03_30_000005_create_losses_table.php
│   │   ├── 2026_03_30_000006_create_invoice_items_table.php
│   │   ├── 2026_03_30_000007_create_internal_requisitions_table.php
│   │   ├── 2026_03_30_000008_create_production_stock_table.php
│   │   ├── 2026_03_30_000009_create_bill_of_materials_table.php
│   │   ├── 2026_03_30_000010_create_bom_items_table.php
│   │   ├── 2026_03_30_000011_create_production_audits_table.php
│   │   ├── 2026_03_30_000012_create_shift_inventories_table.php
│   │   ├── 2026_03_30_000013_create_daily_sales_maps_table.php
│   │   ├── 2026_03_30_000014_create_balances_table.php
│   │   ├── 2026_03_30_000015_create_cash_boxes_table.php
│   │   ├── 2026_03_30_000016_create_suppliers_table.php
│   │   ├── 2026_03_30_000017_create_supplier_history_table.php
│   │   └── 2026_03_30_000018_create_purchase_plans_table.php
│   │
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── TenantSeeder.php
│   │   ├── UserSeeder.php
│   │   ├── ProductSeeder.php
│   │   └── SupplierSeeder.php
│   │
│   └── factories/
│       ├── UserFactory.php
│       ├── ProductFactory.php
│       └── InvoiceFactory.php
│
├── 📁 public/                     # Ponto de entrada
│   ├── index.php
│   ├── robots.txt
│   ├── .htaccess
│   ├── build/                     # ⏳ Build de produção (gerado)
│   └── storage/                   # ⏳ Link para storage/app/public
│
├── 📁 resources/                  # Recursos
│   ├── js/
│   │   ├── app.jsx                # ⏳ Entry point React
│   │   ├── bootstrap.js
│   │   ├── components/
│   │   │   ├── ui/
│   │   │   │   ├── Button.jsx
│   │   │   │   ├── Input.jsx
│   │   │   │   ├── Modal.jsx
│   │   │   │   └── Table.jsx
│   │   │   ├── layout/
│   │   │   │   ├── Header.jsx
│   │   │   │   ├── Sidebar.jsx
│   │   │   │   └── Footer.jsx
│   │   │   ├── dashboard/
│   │   │   │   ├── StatsCard.jsx
│   │   │   │   └── Chart.jsx
│   │   │   ├── products/
│   │   │   │   ├── ProductList.jsx
│   │   │   │   ├── ProductForm.jsx
│   │   │   │   └── ProductCard.jsx
│   │   │   ├── stock/
│   │   │   │   ├── StockIn.jsx
│   │   │   │   ├── StockOut.jsx
│   │   │   │   └── StockBalance.jsx
│   │   │   ├── invoices/
│   │   │   │   ├── InvoiceForm.jsx
│   │   │   │   └── InvoiceList.jsx
│   │   │   └── reports/
│   │   │       ├── ReportGenerator.jsx
│   │   │       └── ReportViewer.jsx
│   │   │
│   │   ├── hooks/
│   │   │   ├── useAuth.js
│   │   │   ├── useTenant.js
│   │   │   └── useApi.js
│   │   │
│   │   ├── contexts/
│   │   │   ├── AuthContext.jsx
│   │   │   └── TenantContext.jsx
│   │   │
│   │   ├── services/
│   │   │   ├── api.js
│   │   │   ├── authService.js
│   │   │   ├── productService.js
│   │   │   └── reportService.js
│   │   │
│   │   └── utils/
│   │       ├── formatters.js
│   │       └── validators.js
│   │
│   ├── css/
│   │   └── app.css
│   │
│   └── views/
│       ├── welcome.blade.php
│       ├── products/
│       │   └── index.blade.php
│       └── layouts/
│           └── app.blade.php      # ⏳ Layout principal
│
├── 📁 routes/                     # Rotas
│   ├── web.php                    # Rotas web
│   ├── api.php                    # ⏳ Rotas API
│   ├── console.php                # Comandos artisan
│   └── tenant.php                 # ⏳ Rotas multi-tenant
│
├── 📁 storage/                    # Arquivos gerados
│   ├── app/
│   │   ├── public/                # Arquivos públicos
│   │   ├── private/               # Arquivos privados
│   │   └── logs/                  # Logs da aplicação
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   └── views/
│   └── logs/
│       └── laravel.log
│
├── 📁 tests/                      # Testes automatizados
│   ├── Unit/
│   │   ├── Models/
│   │   │   ├── ProductTest.php
│   │   │   └── InvoiceTest.php
│   │   └── Services/
│   │       ├── InvoiceServiceTest.php
│   │       └── StockOutServiceTest.php
│   │
│   ├── Feature/
│   │   ├── Http/
│   │   │   ├── ProductApiTest.php
│   │   │   └── InvoiceApiTest.php
│   │   └── MultiTenantTest.php
│   │
│   └── E2E/                       # ⏳ Testes end-to-end
│       ├── AuthTest.php
│       └── StockFlowTest.php
│
├── 📁 scripts/                    # Scripts de automação
│   ├── setup.sh                   # ✅ Setup inicial
│   ├── deploy.sh                  # ⏳ Deploy em produção
│   ├── backup.sh                  # ⏳ Backup automático
│   └── tests.sh                   # ⏳ Rodar todos testes
│
├── 📁 docker/                     # Configurações Docker
│   └── sail/
│       └── runtime/
│
├── .env                           # ⚠️ Variáveis de ambiente (não versionar)
├── .env.example                   # ✅ Exemplo de variáveis
├── .gitignore                     # ✅ Arquivos ignorados pelo Git
├── artisan                        # ✅ CLI do Laravel
├── composer.json                  # ✅ Dependências PHP
├── composer.lock                  # ✅ Lock das dependências
├── package.json                   # ✅ Dependências JavaScript
├── package-lock.json              # ✅ Lock das dependências
├── vite.config.js                 # ✅ Configuração Vite
├── phpunit.xml                  # ✅ Configuração PHPUnit
├── docker-compose.yml             # ✅ Orquestração Docker
│
├── 📄 ARQUITETURA.md              # ✅ Documentação técnica completa
├── 📄 INICIALIZACAO.md            # ✅ Guia de setup rápido
├── 📄 README.md                   # ✅ Visão geral do projeto
├── 📄 CHECKLIST.md                # ✅ Checklist de implementação
├── 📄 RESUMO-EXECUTIVO.md         # ✅ Visão para stakeholders
└── 📄 ESTRUTURA.md                # ✅ Este arquivo
```

---

## 📊 Estatísticas da Estrutura

| Categoria | Arquivos Existentes | Arquivos Pendentes | Total Previsto | % |
|-----------|---------------------|--------------------|----------------|---|
| **Models** | 5 | 18 | 23 | 22% |
| **Migrations** | 4 | 18 | 22 | 18% |
| **Controllers** | 3 | 10 | 13 | 23% |
| **Services** | 0 | 6 | 6 | 0% |
| **Jobs** | 0 | 4 | 4 | 0% |
| **Components React** | 0 | 25+ | 25+ | 0% |
| **Testes** | 0 | 15+ | 15+ | 0% |
| **Documentação** | 6 | 0 | 6 | 100% |

---

## 🗂️ Descrição de Diretórios Principais

### `app/Models/`
**Finalidade:** Models Eloquent que representam as entidades do banco de dados

**Status:** 5/23 models implementados
- ✅ User, Product, Invoice, Lot, Movement
- ⏳ Restante das 23 entidades

---

### `app/Http/Controllers/`
**Finalidade:** Controladores que gerenciam requisições HTTP

**Existentes:**
- `Controller.php` - Base abstract
- `ProductController.php` - CRUD de produtos
- `StockController.php` - Operações de estoque

**Pendentes:**
- `InvoiceController.php` - Faturas
- `SupplierController.php` - Fornecedores
- `BOMController.php` - Fichas técnicas
- `ProductionAuditController.php` - Auditoria
- `BalanceController.php` - Financeiro
- `PurchasePlanController.php` - Compras

---

### `app/Services/`
**Finalidade:** Regras de negócio complexas e operações transacionais

**Todos pendentes:**
- `InvoiceService` - Entrada de faturas (transação atômica)
- `StockOutService` - Saída FIFO de estoque
- `ConsumptionPredictionService` - Cálculo de consumo médio
- `OcrInvoiceService` - OCR de faturas
- `AiPurchaseSuggestionService` - IA para compras
- `ReportService` - Geração de relatórios

---

### `app/Jobs/`
**Finalidade:** Processamento assíncrono em filas

**Todos pendentes:**
- `CalculateConsumptionCache` - Calcula médias diárias
- `ProcessOcrInvoice` - Processa OCR em segundo plano
- `GenerateReportPdf` - Gera PDFs pesados
- `SendEmailNotification` - Envia emails

---

### `resources/js/`
**Finalidade:** Frontend React com Vite

**Estrutura prevista:**
- `components/` - Componentes reutilizáveis
- `hooks/` - React hooks customizados
- `contexts/` - Context API para estado global
- `services/` - Chamadas de API
- `utils/` - Funções utilitárias

---

### `database/migrations/`
**Finalidade:** Versionamento do schema do banco de dados

**Existentes:**
- `create_users_table.php`
- `create_cache_table.php`
- `create_jobs_table.php`
- `create_inventory_structure.php` (products, invoices, lots, movements)

**Pendentes:** 18 migrations para as entidades restantes

---

### `tests/`
**Finalidade:** Testes automatizados

**Estrutura prevista:**
- `Unit/` - Testes unitários de models e services
- `Feature/` - Testes de integração de API
- `E2E/` - Testes end-to-end (Playwright/Cypress)

---

## 📐 Convenções de Nomenclatura

### Models
```php
// Singular, PascalCase
Product.php
Invoice.php
BillOfMaterials.php
```

### Controllers
```php
// Sufixo "Controller", PascalCase
ProductController.php
InvoiceController.php
StockOutController.php
```

### Services
```php
// Sufixo "Service", PascalCase
InvoiceService.php
StockOutService.php
ConsumptionPredictionService.php
```

### Migrations
```php
// Formato: AAAA_MM_DD_HHMMSS_descricao_snake_case
2026_03_30_000001_create_tenants_table.php
2026_03_30_000002_create_profiles_table.php
```

### Jobs
```php
// Verbo no infinitivo + substantivo
CalculateConsumptionCache.php
ProcessOcrInvoice.php
GenerateReportPdf.php
```

---

## 🔗 Dependências entre Diretórios

```
Controllers → Services → Models → Database
     ↓           ↓         ↓         ↓
   Views      Jobs    Traits   Migrations
     ↓           ↓
Components  Notifications
```

---

## 📝 Arquivos de Configuração Importantes

| Arquivo | Finalidade |
|---------|------------|
| `composer.json` | Dependências PHP |
| `package.json` | Dependências JavaScript |
| `vite.config.js` | Build do frontend |
| `docker-compose.yml` | Containers Docker |
| `.env` | Variáveis de ambiente |
| `config/database.php` | Conexão banco de dados |
| `config/cache.php` | Configuração de cache |
| `config/queue.php` | Configuração de filas |
| `phpunit.xml` | Configuração de testes |

---

## 🎯 Próximos Passos na Estrutura

1. [ ] Criar diretório `app/Services/`
2. [ ] Criar diretório `app/Jobs/`
3. [ ] Criar diretório `app/Http/Middleware/`
4. [ ] Estruturar `resources/js/components/`
5. [ ] Criar migrations pendentes
6. [ ] Configurar `config/tenancy.php`

---

**Última atualização:** 30 de Março de 2026  
**Versão:** 1.0
