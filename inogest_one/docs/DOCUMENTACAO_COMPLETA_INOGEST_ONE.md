# DOCUMENTAÇÃO COMPLETA DO INOGEST-ONE
**Versão:** 1.0.0
**Data:** 16 de Maio de 2026
**Autor:** Arquiteto Técnico Sénior

---

## PARTE 1: VISÃO GERAL DO SISTEMA

### 1.1 O que é o Inogest-One?

O Inogest-One é um ERP (Enterprise Resource Planning) SaaS multi-tenant desenhado especificamente para as necessidades complexas do sector da restauração e de cozinhas industriais. Ao contrário de sistemas de facturação tradicionais, ele atua nos "bastidores" da operação, orquestrando desde a intenção de compra da matéria-prima, passando pelo controle rigoroso de estoque, até à complexa transformação de alimentos (dosagem e rendimento) e espelhamento de vendas.

O sistema foi concebido para ser a "única fonte da verdade" (Single Source of Truth) para o negócio, integrando departamentos que habitualmente operam em silos (armazém, cozinha, direcção, contabilidade) e fornecendo inteligência acionável através de automações e uma IA integrada.

### 1.2 Qual o problema que resolve?

No mundo real da restauração, há uma grande discrepância entre o que é comprado e o que é vendido devido ao desperdício, às perdas de rendimento durante a preparação (ex: ossos, gordura, aparas) e a falhas humanas no registo de baixas de estoque. O Inogest-One ataca exactamente:
1. **Falta de visibilidade do custo real:** Uma peça de carne tem um preço em KG, mas a venda é feita em "doses". O sistema faz essa ponte automaticamente calculando o custo de cada prato.
2. **Rupturas e Desvios de Estoque:** Através de planeamentos de compras baseados no mapa de produção e inventários detalhados.
3. **Descentralização da Informação:** A gestão não precisa consultar várias planilhas; o sistema cruza compras (economato), com preparação (central de dosagem) e vendas.
4. **Dependência de Acção Humana:** Ao integrar as vendas (importação), o sistema abate o estoque de matéria-prima autonomamente (sem a cozinha precisar dar baixa de cada bife).

### 1.3 Para quem foi feito?

O sistema foi moldado para vários intervenientes, isolando o que cada um pode ver através de Perfis Operacionais e Níveis de Autoridade (Roles):
- **PCA / Direcção (Níveis 80-100):** Visão estratégica, análise de rentabilidade, autorização de compras de alto valor, consulta à Inteligência Artificial (AI Copilot).
- **Gestor / Supervisor Administrativo (Níveis 60-70):** Aprovações diárias, análise de inventários de turno, gestão de fornecedores e controle do caixa informal.
- **Chefe de Cozinha / Responsável de Produção (Perfis Operacionais):** Registo de dosagens (transformação), elaboração de mapas de produção e controlo de desperdícios.
- **Técnico de Compras (Perfil Operacional):** Geração de pedidos a fornecedores, recepção de facturas e gestão do economato.
- **Contabilista / Auditor (Níveis 40-60):** Conferência de movimentos, exportação de diários financeiros (Balances) e monitoramento do cumprimento de regras.

### 1.4 Qual o diferencial?

O principal diferencial do Inogest-One é o conceito duplo de **Multi-tenancy rígido** (os dados de uma empresa nunca vazam para outra, imposto globalmente a nível da base de dados) e a separação entre **Autoridade e Experiência (Role vs Operational Profile)**. Isto significa que a interface adapta-se não só ao que o utilizador tem *permissão* para fazer, mas ao seu *contexto* de trabalho diário. Adicionalmente, o motor de Inteligência Artificial contextual (Copilot) que compreende as entidades de negócio (o que é um produto, uma factura, um rendimento) eleva a plataforma acima de um simples sistema de registos.

### 1.5 Fluxo principal do negócio

```text
┌──────────────┐     ┌──────────────┐     ┌───────────────┐     ┌───────────────┐     ┌──────────────┐
│  1. COMPRAS  │────>│  2. ESTOQUE  │────>│  3. DOSAGEM   │────>│ 4. PRODUÇÃO   │────>│  5. VENDAS   │
│ (Economato)  │     │ (Armazém KG) │     │ (Central)     │     │ (Mapa Diário) │     │(Espelhamento)│
└──────────────┘     └──────────────┘     └───────────────┘     └───────────────┘     └──────────────┘
       │                    │                     │                     │                     │
  Faturas,             Recepção,           Rendimentos (%),      Planeamento vs.       Importação CSV,
  Requisições,         Inventário de       Transformação em      Execução (Doses       Baixa Automática
  Caixa Informal       Turno / Área        Doses (Bifes, etc)    vs Reais)             de Ingredientes
```

---

## PARTE 2: ARQUITECTURA DO SISTEMA

### 2.1 Mapa visual completo da arquitectura

```text
┌────────────────────────────────────────────────────────────────────────────────────────┐
│                               CAMADA DE APRESENTAÇÃO (FRONTEND)                        │
│ ┌────────────────┐ ┌────────────────────────┐ ┌─────────────┐ ┌──────────────────────┐ │
│ │  Blade Views   │ │ Livewire 3 Components  │ │ Alpine.js   │ │ Tailwind CSS         │ │
│ └────────────────┘ └────────────────────────┘ └─────────────┘ └──────────────────────┘ │
├────────────────────────────────────────────────────────────────────────────────────────┤
│                               CAMADA DE NEGÓCIO (BACKEND)                              │
│ ┌────────────────┐ ┌────────────────────────┐ ┌─────────────┐ ┌──────────────────────┐ │
│ │ Controllers    │ │ Livewire Backend       │ │ Services    │ │ Jobs & Events        │ │
│ └────────────────┘ └────────────────────────┘ └─────────────┘ └──────────────────────┘ │
├────────────────────────────────────────────────────────────────────────────────────────┤
│                               CAMADA DE DADOS (ORM & DB)                               │
│ ┌────────────────┐ ┌────────────────────────┐ ┌─────────────┐ ┌──────────────────────┐ │
│ │ Eloquent Models│ │ Tenant Scopes (Global) │ │ Migrations  │ │ Seeders              │ │
│ └────────────────┘ └────────────────────────┘ └─────────────┘ └──────────────────────┘ │
├────────────────────────────────────────────────────────────────────────────────────────┤
│                               CAMADA DE INFRAESTRUTURA                                 │
│ ┌────────────────┐ ┌────────────────────────┐ ┌─────────────┐ ┌──────────────────────┐ │
│ │ Laravel 11.x   │ │ PostgreSQL             │ │ Redis Cache │ │ Queue / Scheduler    │ │
│ └────────────────┘ └────────────────────────┘ └─────────────┘ └──────────────────────┘ │
└────────────────────────────────────────────────────────────────────────────────────────┘
```

### 2.2 Tecnologias utilizadas (e porquê)

| Tecnologia | Versão | Porquê foi escolhida | Alternativa rejeitada |
|------------|--------|---------------------|----------------------|
| **Laravel** | 11.x | Framework robusto, excelente ORM, ecossistema gigante e suporte a filas/eventos. | Node.js/Express (falta de ORM robusto nativo como o Eloquent). |
| **PostgreSQL** | 15+ | Integridade relacional, suporte JSONB avançado, robustez para concorrência e Multi-tenancy. | MySQL (menos capacidades avançadas para queries JSON complexas que usamos em algumas configurações). |
| **Livewire** | 3.x | Permite interfaces reactivas sem ter que duplicar a lógica em JavaScript (SPA). Mantém o estado no backend. | Vue/React (aumentaria drasticamente a complexidade do projeto e tempo de build para painéis admin). |
| **Tailwind CSS** | 3.x | Estilização por utilitários, permitindo criar designs consistentes rapidamente. | Bootstrap (muito opinativo, designs ficam com cara de "template padrão"). |
| **Alpine.js** | 3.x | Para pequenos comportamentos no frontend (modais, dropdowns) onde Livewire seria overkill de rede. | jQuery (obsoleto e pesado). |

### 2.3 Estrutura de directorias (o que vai onde)

```text
/inogest-one/
├── app/
│   ├── Http/
│   │   ├── Controllers/       → Controladores MVC (ex: ProductionMapController.php)
│   │   ├── Middleware/        → Filtros (ex: CheckRole, Authenticate)
│   │   └── Requests/          → Validação de formulários (FormRequests)
│   ├── Livewire/              → Componentes reactivos Backend (ex: Sales/SalesImport.php)
│   ├── Models/                → Representação das tabelas (com Global Scopes para Tenant)
│   ├── Services/              → Regras de negócio complexas (O "Cérebro" do sistema)
│   │   ├── AI/                → Serviços do AI Copilot e SaaS Intelligence
│   │   ├── Production/        → DosingService, ProductionPlanningService
│   │   ├── Sales/             → SalesImportService, SalesIntegrationService
│   │   ├── Workflow/          → Motor de aprovações e fluxos (Automação)
│   │   └── ... 
│   └── Console/Commands/      → Comandos Artisan (ex: ProcessSales)
├── database/
│   ├── migrations/            → Estrutura das tabelas (A ORDEM IMPORTA para Foreign Keys!)
│   └── seeders/               → Dados iniciais (Roles, Perfis Operacionais, Super Admin)
├── resources/
│   ├── views/                 → Templates HTML (Blade)
│   │   ├── layouts/           → Layouts base (app.blade.php, sidebar.blade.php)
│   │   ├── livewire/          → Vistas dos componentes Livewire
│   │   └── (módulos)/         → Vistas associadas a controllers
│   └── css/                   → Estilos globais e tokens Tailwind
├── routes/
│   ├── web.php                → Todas as rotas (Dashboards, APIs internas, Auth)
│   └── console.php            → Agendamentos (Cron jobs)
├── config/                    → Configurações de pacotes e do sistema
├── .env                       → VARIÁVEIS DE AMBIENTE (Credenciais - NUNCA COMMITAR)
└── public/                    → Ponto de entrada web (index.php, CSS compilado, JS)
```

---

## PARTE 3: MODELO DE DADOS (BANCO DE DADOS)

### 3.1 Mapa visual da base de dados (DER Parcial)

```text
 ┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
 │ companies       │       │ users           │       │ roles           │
 ├─────────────────┤       ├─────────────────┤       ├─────────────────┤
 │ id (PK)         │──────<│ company_id (FK) │   ┌──>│ id (PK)         │
 │ name            │       │ role_id (FK)    │───┘   │ name            │
 │ is_active       │       │ name            │       │ hierarchy_level │
 └─────────────────┘       │ email           │       └─────────────────┘
        │                  └─────────────────┘                │
        │                           │                         v
        │                           v                ┌─────────────────┐
        │                  ┌─────────────────┐       │ role_capabilities│
        │                  │ user_operational_       ├─────────────────┤
        v                  │ assignments     │       │ role_id (FK)    │
 ┌─────────────────┐       ├─────────────────┤       │ capability      │
 │product_yields   │       │ user_id (FK)    │       └─────────────────┘
 ├─────────────────┤       │ profile_id (FK) │
 │ id (PK)         │       │ is_primary      │
 │ company_id (FK) │       └─────────────────┘
 │ product_name    │                │
 │ yield_percentage│                v
 │ portion_grams   │       ┌──────────────────┐      ┌─────────────────┐
 └─────────────────┘       │operational_profiles│    │sales_mirrors    │
        │                  ├──────────────────┤      ├─────────────────┤
        v                  │ id (PK)          │      │ id (PK)         │
 ┌─────────────────┐       │ slug             │      │ company_id (FK) │
 │dosing_batches   │       │ name             │      │ product_name    │
 ├─────────────────┤       │ icon             │      │ quantity        │
 │ id (PK)         │       └──────────────────┘      │ total_amount    │
 │ yield_id (FK)   │                                 └─────────────────┘
 │ raw_qty_kg      │
 │ dosed_qty_units │
 └─────────────────┘
```

### 3.2 Lista completa de tabelas principais (com explicação)

| Tabela | Propósito | Campos principais | Relaciona-se com |
|--------|-----------|-------------------|------------------|
| `companies` | Empresas (Tenants) do sistema | id, name, subscription_status | Tudo (via `company_id`) |
| `users` | Utilizadores de sistema | id, name, email, role_id, company_id | roles, companies |
| `roles` | Níveis de autoridade hierárquica | id, slug, name, hierarchy_level | users, role_capabilities |
| `operational_profiles` | Perfis funcionais e contexto de menu | id, slug, name, icon | user_op_assignments |
| `product_yields` | Definição de rendimento (ex: Frango = 70%) | id, product_name, yield_percentage, portion_grams | dosing_batches |
| `dosing_batches` | Lotes de processamento na cozinha | id, batch_number, raw_quantity, dosed_quantity | product_yields, dosed_stocks |
| `dosed_stocks` | Inventário de doses (já transformadas) | id, product_id, quantity_units, cost_per_unit | - |
| `production_maps` | Planeamento diário vs Execução real | id, production_date, planned_qty, actual_qty | - |
| `sales_mirrors` | Espelho das vendas (importado do POS) | id, product_name, quantity, total_amount | - |
| `cash_boxes` | Caixas informais para pequenas despesas | id, balance, total_received, total_spent | cash_box_transactions |
| `informal_purchases` | Compras diárias não-formais (ex: feira) | id, product_name, quantity, amount, cash_box_id | cash_boxes |
| `internal_requests` | Requisições entre áreas da empresa | id, department_id, status | - |
| `purchase_requests` | Intenções formais de compra | id, requester_id, status, total_estimated | purchase_plans |
| `purchase_plans` | Agrupamento de requisições p/ cotação | id, status, total_amount | purchase_requests |
| `balances` | Diário de caixa formal / Contabilidade | id, date, total_income, total_expense | financial_transactions |
| `invoices` | Faturas de fornecedores recebidas | id, supplier_id, invoice_number, total_amount | suppliers |
| `suppliers` | Entidades fornecedoras | id, name, tax_id | invoices |

### 3.3 Diagrama de fluxo de dados (como a informação caminha)

```text
ENTRADA DE DADOS E AQUISIÇÃO
│
▼
┌─────────────────────────────────────────────────────────────────┐
│ 1. COMPRA & RECEPÇÃO (Economato / Invoices / Informal)          │
│ Fornecedor entrega (ou feira) → registo de entrada em KG/Litros │
│ → `BalanceTransaction` ou `CashBoxTransaction` criados          │
│ → Estoque atualizado (`AreaInventory` / `ShiftInventory`)       │
└─────────────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────────────┐
│ 2. DOSAGEM (Central de Dosagem)                                 │
│ Matéria-prima bruta (KG) → Passa pelo cálculo de Rendimento (%) │
│ → Transforma-se em Doses Prontas (UNIDADES) (`dosed_stocks`)    │
└─────────────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────────────┐
│ 3. PLANEAMENTO (Mapa de Produção)                               │
│ Previsão de vendas do Chefe → Verifica `dosed_stocks` →         │
│ Alerta se há ruptura de stock → Execução registada pós-turno    │
└─────────────────────────────────────────────────────────────────┘
│
▼
┌─────────────────────────────────────────────────────────────────┐
│ 4. VENDA (Espelhamento de Vendas)                               │
│ Importação CSV (Livewire) → Processamento (`SalesImportService`)│
│ → Dá baixa no estoque de doses → Apura custo de mercadoria real │
└─────────────────────────────────────────────────────────────────┘
```

---

## PARTE 4: MÓDULOS DO SISTEMA (EXPLICAÇÃO DETALHADA)

### 4.1 Módulo de Autoridade e Perfis (Roles + Operational Profiles)

**O que é?**
O Inogest-One usa um sistema de autorização a duas dimensões:
1. **ROLE (Autoridade):** Quem você é na hierarquia (ex: Director, Gestor, Operador). Define um `hierarchy_level` de 10 a 100. Níveis maiores superam os menores em aprovações financeiras e acesso global.
2. **OPERATIONAL PROFILE (Experiência):** O papel funcional que exerce naquele momento (ex: Chefe de Cozinha, Técnico de Compras). Altera a UI, menus, badges e o contexto que o motor de Inteligência Artificial assume.

**Por que existe?**
A realidade da restauração é dinâmica. Um Director Geral (RoleLevel 80) pode precisar intervir operacionalmente e atuar no sistema como um "Chefe de Bar" temporariamente para registar quebras de garrafas. A sua autoridade financeira mantém-se, mas ele navega num menu especializado para o Bar.

**Onde está?**
- `app/Models/Role.php` e `app/Enums/RoleLevel.php`
- `app/Models/OperationalProfile.php` e `app/Models/UserOperationalAssignment.php`
- `database/seeders/RolesSeeder.php` e `database/seeders/OperationalProfilesSeeder.php`

**Como usar?**
```php
// Um utilizador só pode ter uma Role, mas vários Perfis Operacionais.
$user->role_id = Role::where('slug', 'director')->first()->id;

// Atribuir perfil operacional
$user->operationalProfiles()->attach($chefeCozinhaProfileId, ['is_primary' => true]);

// Verificação de negócio baseada em hierarquia:
if ($user->role->hierarchy_level >= RoleLevel::PCA->value) { 
    // Aprova compra superior a 5 Milhões Kz
}
```

### 4.2 Módulo do Economato (Compras, Estoque e Faturas)

**O que é?**
Engloba a gestão das Faturas formais (`Invoices`), Requisições de Compra (`PurchaseRequests`), Planos de Compras para aprovação e os inventários por área e por turno.

**Por que existe?**
Controlar rigorosamente as entradas (o que é comprado, a quem, por que preço) para garantir que o saldo do armazém e os custos médios dos produtos estejam exactos, evitando desvios e superfaturações.

**Onde está?**
- `app/Http/Controllers/PurchaseRequestController.php` e `PurchasePlanController.php`
- `app/Http/Controllers/InvoiceController.php`
- `app/Services/PurchaseRequestService.php` e `PurchasePlanService.php`
- Tabelas: `purchase_requests`, `purchase_plans`, `invoices`, `area_inventories`.

**Fluxo:**
1. A cozinha pede ingredientes → `InternalRequest`.
2. O armazém regista falta → `PurchaseRequest`.
3. A direção agrupa e avalia cotações → `PurchasePlan`.
4. A mercadoria chega → `Invoice` (registo) → Aumenta o `AreaInventory` (Armazém Central).

### 4.3 Módulo de Produção (Central de Dosagem + Mapa de Produção + Fichas Técnicas)

**O que é?**
O núcleo da operação da cozinha. Permite a conversão de matérias-primas (como Sacos, Kilos, Litros) em itens finais contáveis e porcionados (Doses). Inclui o Mapa Diário onde o Chefe diz "Vou preparar 100 doses disto hoje".

**Por que existe?**
Na restauração, compra-se "1 Perna de Vaca" (KG), mas vende-se "Bife à Casa" (Unidade). A limpeza da carne reduz o peso. Este módulo calcula o **Rendimento Real** e atribui o custo exato à dose final resultante, permitindo saber se a confecção daquele dia deu lucro ou prejuízo.

**Onde está?**
- `app/Http/Controllers/Production/DosingCenterController.php`
- `app/Http/Controllers/Production/ProductionMapController.php`
- `app/Services/Production/DosingService.php`
- `app/Models/ProductYield.php`, `DosingBatch.php`, `ProductionMap.php`

**Exemplo Prático:**
Uma caixa de Peito de Frango tem 10kg e custou 50.000 Kz.
Rendimento estipulado: 80% (2kg de peles são descartados).
Peso porção: 200g.
`DosingService` calcula: 10kg * 80% = 8kg úteis. 8000g / 200g = 40 doses.
Custo da caixa 50.000 / 40 = 1.250 Kz de Custo de Mercadoria Vendida (CMV) unitário.

### 4.4 Módulo de Gestão de Caixa (Cash Box)

**O que é?**
Um subsistema para gerir numerário em mão, usado tipicamente para as compras informais em mercados de rua onde não há faturas legais, despesas miúdas (táxi, urgências).

**Por que existe?**
A contabilidade financeira formal (`Balances`) não deve ser misturada com as operações caóticas do dia a dia do mercado paralelo de rua. O `CashBox` gere os "Fundos de Maneio". 

**Onde está?**
- `app/Http/Controllers/Finance/CashBoxController.php`
- `app/Models/CashBox.php`, `CashBoxTransaction.php`, `InformalPurchase.php`
- Vistas: `resources/views/finance/cash-boxes/`

**Fluxo:**
1. A Tesouraria adiciona fundos → +100.000 Kz no Cash Box.
2. O Comprador vai à praça comprar Couve (3.000 Kz) → Cria um `InformalPurchase` (associado a um `CashBoxTransaction` de saída).
3. O Saldo do Cash Box desce imediatamente, mas o custo fica registado para reconciliação posterior.

### 4.5 Módulo de IA (AI Copilot + SaaS Intelligence)

**O que é?**
Um assistente conversacional integrado e um motor de insights preditivos que têm contexto absoluto sobre o Tenant. Eles leem o esquema da BD em tempo real e sabem quem é o utilizador.

**Por que existe?**
Reduzir atrito. Em vez do Chefe de Cozinha navegar por 5 relatórios para saber o que está em ruptura e qual foi o último preço pago, ele pergunta: *"Qual o stock crítico?"* e a IA varre a base de dados em segundos e responde. O SaaS Intelligence processa dados de benchmark (anonimizados entre tenants) para visão executiva.

**Onde está?**
- `app/Services/AI/Copilot/AIContextResolver.php`
- `app/Services/AI/AIService.php`
- `app/Http/Controllers/AutomationController.php` (Rotas AI)

### 4.6 Módulo de Espelhamento de Vendas (com integração Livewire)

**O que é?**
O registo da Faturação. Actualmente focado em importação de mapas de vendas (CSV/Excel) de sistemas de POS externos.

**Por que existe?**
A venda é o gatilho final. Quando importada, os componentes reativos Livewire processam linha a linha, validam a estrutura (mesmo com erros via AI de correção) e comunicam ao Serviço de Integração para **dar baixa automática** do estoque (DosedStock ou AreaInventory).

**Onde está?**
- `app/Livewire/Sales/SalesImport.php` (Componente Frontend)
- `app/Livewire/Sales/SalesIntegrationStatus.php`
- `app/Services/Sales/SalesImportService.php` e `SalesIntegrationService.php`
- Model: `SalesMirror.php` e `SalesImportLog.php`

---

## PARTE 5: REGRAS DE NEGÓCIO (AS MAIS IMPORTANTES)

### 5.1 Regra: Tudo tem `company_id` (Isolamento Multi-tenant)
**O que é?** Absolutamente todas as tabelas transacionais ou operacionais contêm a coluna `company_id`.
**Por que?** Uma empresa NUNCA pode ter acesso ou ver relatórios de outra.
**Como garantir?** Usamos o trait nativo do projeto (ou extensões Eloquent) que aplica Global Scopes. Se criar um Model novo `ModelNovo::all()`, o scope garante que o SQL gerado tenha implicitamente `WHERE company_id = ?`.

### 5.2 Regra: Hierarquia de autoridade (RoleLevel)
**O que é?** A Autoridade é linear (Enum RoleLevel com valores 10, 20, ..., 100).
**Por que?** Permite escrever código robusto como `$user->role->hierarchy_level >= RoleLevel::DIRECTOR->value`.
**Regra Ouro:** Um utilizador nível 60 não pode atribuir a outro utilizador o nível 70 ou superior, nem pode apagar um nível 80.

### 5.3 Regra: Separação Role vs Operational Profile
**O que é?** A autoridade dita o que *podes fazer*; o perfil dita o que *vais ver*.
**Atenção:** Em código, as permissões pesadas (Aprovações) consultam o `Role`. As verificações de UI (esconder o menu "Doseamento" de um Contabilista) baseiam-se em `$user->hasOperationalProfile('chefe_cozinha')`.

### 5.4 Regra: Rendimento na dosagem
A fórmula do coração da produção.
`Qtd Útil (KG) = (KG Bruto) * (Percentagem de Rendimento / 100)`
`Doses Geradas = (Qtd Útil em gramas) / (Grama por Dose)`
Isto não pode ser alterado por capricho; é o que garante que os Custos (CMV) batem certo.

### 5.5 Regra: FIFO no abate de estoque
**O que é?** First-In, First-Out. 
**Como funciona?** Ao dar baixa de estoque (numa venda ou requisição), o sistema consome primeiro do Lote/Lançamento mais antigo. Se a venda pedir 10Kg e o lote antigo só tiver 3Kg, ele tira os 3Kg do antigo, marca-o como esgotado, e tira os restantes 7Kg do lote seguinte.

### 5.6 Regra: Venda → Baixa automática
**Gatilho:** A inserção validada no `sales_mirrors`.
Quando o `SalesIntegrationService` detecta vendas não processadas, ele cruza o nome do Artigo com a base de Fichas Técnicas (BOM) e produtos disponíveis, calculando os miligramas exatos e deduzindo no inventário global e diário.

---

## PARTE 6: GUIAS PRÁTICOS (COMO USAR CADA COISA)

### 6.1 Como adicionar um novo rendimento de produto ao sistema
1. Aceder: Menu **Pré-Produção** → **Rendimentos & Fichas Técnicas**.
2. Clicar: "Adicionar Novo Rendimento".
3. Preencher: Nome Base do produto, Rendimento Esperado (%) e o Peso da Porção Padrão (gramas).
4. Gravar: Estará agora disponível na Central de Dosagem.

### 6.2 Como importar vendas
1. Aceder: Menu **Vendas** → **Importar Vendas**.
2. Submeter o ficheiro CSV (Certifique-se que o PHP fileinfo extension está ativo no servidor).
3. O componente `SalesImport` Livewire vai analisar as colunas (tentando mapear automaticamente via IA ou lógica estática colunas como 'Artigo', 'Quantidade', 'Total').
4. Aprovar a importação. O sistema regista no `sales_mirrors` e agrupa no Dashboard.

### 6.3 Como registar uma dosagem
1. Aceder: Menu **Produção** → **Central de Dosagem**.
2. Selecionar o item que vai entrar em preparo (ex: Alcatra Bruta).
3. Inserir a quantidade em KG retirada do armazém.
4. O Controlador `DosingCenterController` calcula e apresenta a previsão de Doses.
5. Clicar em Confirmar Lote. O estoque Bruto perde X quilos e o Estoque de Doses ganha Y unidades.

### 6.4 Como criar um Mapa de Produção
1. Aceder: **Produção** → **Mapa Diário**.
2. Criar novo mapa referindo a Data e o Turno (Manhã/Tarde).
3. Adicionar as linhas com o que se planeja confeccionar (ex: 50 Bitoques).
4. No final do turno, o Chefe atualiza as quantidades REAIS preparadas e encerra o mapa (que alimenta os rácios de desperdício).

### 6.5 Como adicionar um novo perfil operacional
1. Um Super Admin ou PCA vai a **Configurações** → **Perfis Operacionais**.
2. Adiciona-se o slug único, nome e icon FontAwesome.
3. Para garantir acessos, deve associá-lo a um Utilizador na gestão de utilizadores. (Nota: Para efeitos práticos no código, também se pode forçar via seeder `OperationalProfilesSeeder` e correr o comando de DB seed).

### 6.6 Como dar permissão a um utilizador (nível hierárquico)
1. Aceder à **Gestão de Utilizadores**.
2. Editar Utilizador. Na Dropdown de `Nível de Autoridade`, selecione o Role apropriado (ex: Gestor). 
3. *Cuidado:* Não dê níveis superiores a 80 a quem não precisa assinar autorizações de compra.

---

## PARTE 7: LOCAIS CRÍTICOS (ONDE MEXER PARA CADA COISA)

### 7.1 Para adicionar uma nova funcionalidade
- **Nova Tabela e Lógica:** Crie a migration (`php artisan make:migration`), crie o Model (`php artisan make:model`). Não esqueça de adicionar o trait de `Tenant` no model se pertencer a uma empresa.
- **Lógica de Negócio Envolvente:** Crie um ficheiro em `app/Services/`. Não polua os Controllers! O Controller apenas invoca o Serviço.
- **Novas Telas Complexas/Reativas:** Use `php artisan make:livewire NomePasta/NomeComponente`. 
- **Rotas:** Registe em `routes/web.php` no grupo com middleware `auth`.

### 7.2 Para corrigir um bug
| O que está a falhar | Onde procurar primeiro |
|---------------------|------------------------|
| Erro 500 Aleatório  | `storage/logs/laravel.log`. Veja a última stack trace. |
| CSV Upload não funciona | `php.ini` verificar `extension=fileinfo`. Depois ver `SalesImport.php` e Request Validation. |
| Dashboard não mostra os dados da Empresa Atual | Verificar se a sessão `current_company_id` foi perdida ou o Global Scope não foi aplicado no Model. |
| Cálculos de Custos errados | `app/Services/Production/DosingService.php` e a matemática de rendimentos. |

### 7.3 Para alterar a interface (cores, layout)
- **Tema Central:** As cores da marca e estilos base da Sidebar estão em `resources/css/app.css` (Tailwind classes e Variáveis CSS) e no layout master `resources/views/layouts/app.blade.php`.
- **Botões e Componentes:** Como o Laravel incorpora componentes Blade, procure em `resources/views/components/`.

---

## PARTE 8: COMANDOS ÚTEIS PARA MANUTENÇÃO

### 8.1 Comandos Artisan
```bash
# Limpar toda a cache do sistema (CRÍTICO após alterar configurações ou views Blade mal renderizadas)
php artisan optimize:clear

# Aplicar novas tabelas/mudanças na BD
php artisan migrate

# Recarregar tabelas e semear dados vitais (Roles, Perfis, Super Admin). ATENÇÃO: DESTUTIVO SE USAR :fresh
php artisan db:seed --class=RolesSeeder
php artisan db:seed --class=SuperAdminSeeder

# Testar/ver rotas registadas
php artisan route:list
```

### 8.2 Comandos Git (para colaboração)
```bash
# Ver as suas alterações
git status

# Comprometer alterações para envio
git add .
git commit -m "fix: correção no serviço de integração de vendas"

# Atualizar do repositório
git pull origin main

# Enviar para o repositório
git push origin main
```

### 8.3 Comandos de debug
```bash
# Monitorar logs em tempo real
tail -f storage/logs/laravel.log

# Iniciar ambiente interativo Laravel (Tinker) para testar métodos e base de dados
php artisan tinker
> App\Models\User::first();
> App\Services\AI\AIService::someMethod();

# Compilar frontend
npm run dev # (Desenvolvimento em tempo real)
npm run build # (Para Produção)
```

---

## PARTE 9: PROBLEMAS CONHECIDOS E LIMITAÇÕES

### 9.1 O que o sistema NÃO faz (ainda)
- **Integração directa de Hardware de POS:** Não há API Push directa a partir do software da caixa (TPA/POS). Atualmente depende-se de extração CSV.
- **Pesagem com Balanças Digitais:** A Inserção de KG brutos na Central de Dosagem é manual e depende da digitação honesta do operador.
- **Folhas de Pagamento e RH:** O módulo foca-se na logística e operações, salários não são apurados.
- **Suporte Multimoeda Dinâmico:** Valores calculados assumem predominantemente Kwanza (Kz) na lógica base e relatórios sem conversões diárias cambiais.

### 9.2 Problemas conhecidos
- **Target class `current_company_id` does not exist:** Ocorre se a sessão for limpa abruptamente mas um processo background tentar aceder a um model com scope tenant. Necessita re-login ou forçar o id da empresa por parâmetro nos comandos console.
- **Erro `php_fileinfo`:** Para servidores base (XAMPP padrão), essa extensão do PHP vem desativada e quebra o sistema de importação. Solução: descomentar `extension=fileinfo` no `php.ini`.

### 9.3 Performance (limites recomendados)
| Métrica | Limite Aconselhado | Consequência se exceder |
|---------|--------------------|-------------------------|
| Empresas (Tenants) | ~50 (em VPS média) | Lentidão de base de dados e cache thrashing. |
| Linhas no CSV Vendas | Máx 5.000 por lote | Risco de timeout HTTP. Melhor importar turnos separados. |
| Utilizadores Simultâneos | ~100 | Depende do número de workers na Queue. |

---

## PARTE 10: PERGUNTAS FREQUENTES (PARA O CHEFE)

**10.1 "Como faço para um funcionário conseguir aprovar compras urgentes?"**
**R:** Aceda a Configurações → Gestão de Utilizadores. Altere o *Role (Nível de Autoridade)* dele para "Director" ou "Gestor". O sistema passará a mostrar-lhe os botões de Aprovação.

**10.2 "Porque é que o relatório de vendas não diz quanto carne sobrou?"**
**R:** Porque as vendas vêm do Espelho de Vendas (CSV). Se não rodar a integração Livewire no painel, o sistema regista o dinheiro faturado, mas a "Baixa Automática" não retira do stock. Certifique-se que o "SalesIntegrationService" processou o CSV.

**10.3 "O Copilot IA está a dar respostas erradas sobre preços antigos."**
**R:** O Copilot trabalha com o que está em BD. Se compras informais de mercado (Cash Box) não tiveram os itens descritos devidamente, a IA não os encontra. Garanta que a equipa descreve bem a mercadoria (ex: "Tomate Graúdo" em vez de só "Tomate").

**10.4 "Mudei de fornecedor e agora o rendimento da carne é pior. Como ajusto o sistema?"**
**R:** Vá a Pré-Produção → Fichas e Rendimentos. Edite a percentagem de rendimento desse artigo para baixo. Todos os *novos* lotes processados a partir daí terão um custo de dose mais caro, refletindo a sua realidade nova. O passado não se altera.

**10.5 "Como evito que um cozinheiro veja faturas de fornecedores?"**
**R:** O seu RoleLevel (ex: Operador - 50) naturalmente impede o acesso a visões financeiras de alto nível se os gates de acesso estiverem bem postos. Mantenha o Operacional Profile estrito ("Chefe de Cozinha").

**10.6 "Se eu errar uma dosagem enorme na Central, posso desfazer?"**
**R:** O sistema foca em imutabilidade e integridade para evitar fraudes. O recomendado é criar um "Ajuste de Stock / Inventário Extraordinário" com uma Nota de Justificação no sistema, que regista em Histórico quem cometeu o erro.

---

## PARTE 11: MAPA DE ARQUIVOS (REFERÊNCIA RÁPIDA)

### 11.1 Modelos e Serviços Principais

**Principais Models (`app/Models/`)**:
- `Company.php`: O núcleo isolador Multi-Tenant.
- `User.php`, `Role.php`, `OperationalProfile.php`: A trindade de controlo de acessos e identidade.
- `ProductYield.php`, `DosingBatch.php`: A transformação matemática.
- `SalesMirror.php`, `PurchasePlan.php`: Transações financeiras nas pontas (Receita vs Despesa).

**Principais Services (`app/Services/`)**:
- `Sales/SalesImportService.php`: Mapeia CSVs brutos usando padrões ou IA para formato padrão.
- `Sales/SalesIntegrationService.php`: Correlaciona Vendas Faturadas com Produtos no Estoque e faz a baixa.
- `Production/DosingService.php`: Motor matemático para processar lote, atualizar Armazém e criar Stock de Doses.
- `AI/Copilot/AIContextResolver.php`: Onde o assistente decide que parte do banco de dados o utilizador tem direito de consultar antes de formular respostas. 
- `FinancialService.php` / `ShiftClosingService.php`: Cálculo de fechamentos de Balances baseados na contabilidade formal e informal.
