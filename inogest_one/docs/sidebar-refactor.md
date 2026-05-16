# Refatoração do Menu Lateral - Fichas Técnicas (BOM)

## Resumo

Refatoração completa do menu lateral para suportar:
- Componentes Blade reutilizáveis (`<x-menu.section>` e `<x-menu.item>`)
- Visibilidade baseada em planos (Cobre, Prata, Ouro, Platina)
- Badges dinâmicos cacheados (Redis TTL 60s)
- Tooltips para upgrade de plano
- Integração do módulo **Fichas Técnicas (BOM)** com verificações de permissão

## Branch

`refactor/sidebar-structure-bom`

## Arquivos Criados/Atualizados

### Configuração
- ✅ `config/permissions.php` - Lista de permissões (atualizado com `production_control.view`)
- ✅ `config/features.php` - Lista de features (já inclui `production_control`)

### Helpers
- ✅ `app/Helpers/PlanHelper.php` - Lógica de planos e módulos
- ✅ `app/Helpers/FeatureHelper.php` - **NOVO** - Gerenciamento de feature flags
- ✅ `app/Helpers/helpers.php` - Funções globais (`plan_has_module`, `feature_enabled`)

### Services
- ✅ `app/Services/MenuBadgeService.php` - Contadores cacheados

### Middleware
- ✅ `app/Http/Middleware/CheckPlanModule.php` - **NOVO** - Validação de módulos por plano

### Controllers
- ✅ `app/Http/Controllers/Api/MenuBadgeController.php` - API de badges

### Componentes Blade
- ✅ `resources/views/components/menu/section.blade.php` - Seção colapsável
- ✅ `resources/views/components/menu/item.blade.php` - Item de menu com suporte a badges/tooltips

### Layout
- ✅ `resources/views/layouts/app.blade.php` - **ATUALIZADO** - Item BOM com verificação de plano

### Rotas
- ✅ `routes/api.php` - Endpoint `/api/menu/badges`
- ✅ `routes/web.php` - Rotas BOM já registradas (`bom.*`)

### Testes
- ✅ `tests/Feature/MenuVisibilityTest.php` - **EXPANDIDO** - 8 cenários de teste

### Documentação
- ✅ `docs/sidebar-refactor.md` - Este arquivo

## Arquivos Criados

### Configuração
- `config/permissions.php` - Lista de permissões
- `config/features.php` - Lista de features

### Helpers
- `app/Helpers/PlanHelper.php` - Lógica de planos
- `app/Helpers/FeatureHelper.php` - **NOVO** - Feature flags com suporte a ENV override
- `app/Helpers/helpers.php` - Funções globais

### Services
- `app/Services/MenuBadgeService.php` - Contadores cacheados

### Middleware
- `app/Http/Middleware/CheckPlanModule.php` - **NOVO** - Validação de módulos

### Controllers
- `app/Http/Controllers/Api/MenuBadgeController.php` - API de badges

### Componentes Blade
- `resources/views/components/menu/section.blade.php`
- `resources/views/components/menu/item.blade.php`

### Rotas
- `routes/api.php` - Endpoint `/api/menu/badges`

### Testes
- `tests/Feature/MenuVisibilityTest.php` - **8 cenários de teste**

## Integração do Módulo BOM (Fichas Técnicas)

### Localização no Menu

Seção: **Produção & Vendas**

```blade
<x-menu.item 
    route="{{ route('bom.index') }}" 
    icon="clipboard-list" 
    label="Fichas Técnicas" 
    :active="request()->routeIs('bom.*')"
    :disabled="!plan_has_module(auth()->user()->company, 'production_control')"
    :upgradeRequired="!plan_has_module(auth()->user()->company, 'production_control')"
    tooltip="Disponível no plano Ouro — Solicite upgrade"
/>
```

### Permissões e Roles

**Permissão:** `production_control.view` (definida em `config/permissions.php`)

**Roles com acesso:**
- `super_admin` - Acesso total (sem restrições de plano)
- `admin` - Acesso se plano ≥ Ouro
- `gestor` - Acesso se plano ≥ Ouro
- `chefe_area` - Acesso se plano ≥ Ouro

**Plano necessário:** Ouro ou superior

### Comportamento por Plano

| Plano | Acesso BOM | Comportamento |
|-------|------------|---------------|
| **Cobre** | ❌ Negado | Item aparece desabilitado com badge "PRO" e tooltip |
| **Prata** | ❌ Negado | Item aparece desabilitado com badge "PRO" e tooltip |
| **Ouro** | ✅ Permitido | Item ativo e clicável |
| **Platina** | ✅ Permitido | Item ativo e clicável |

### Rotas BOM

Já registradas em `routes/web.php`:

```php
Route::prefix('bom')->name('bom.')->group(function () {
    Route::get('/', [BomController::class, 'index'])->name('index');
    Route::get('/create', [BomController::class, 'create'])->name('create');
    Route::post('/', [BomController::class, 'store'])->name('store');
    Route::get('/{bom}', [BomController::class, 'show'])->name('show');
    Route::get('/{bom}/edit', [BomController::class, 'edit'])->name('edit');
    Route::put('/{bom}', [BomController::class, 'update'])->name('update');
    Route::delete('/{bom}', [BomController::class, 'destroy'])->name('destroy');
    Route::post('/{bom}/duplicate', [BomController::class, 'duplicate'])->name('duplicate');
    
    // Importação/Exportação
    Route::get('/import/form', [BomController::class, 'importForm'])->name('import.form');
    Route::post('/import', [BomController::class, 'import'])->name('import');
    Route::get('/export', [BomController::class, 'export'])->name('export');
});
```

### Proteção de Rotas (Opcional)

Para adicionar proteção via middleware:

```php
Route::prefix('bom')->name('bom.')
    ->middleware(['auth', 'plan:production_control']) // Adicionar middleware
    ->group(function () {
        // rotas...
    });
```

Registrar middleware em `app/Http/Kernel.php`:

```php
protected $middlewareAliases = [
    // ...
    'plan' => \App\Http\Middleware\CheckPlanModule::class,
];
```

## Como Usar

### Adicionar Nova Seção

```blade
<x-menu.section title="Minha Seção" icon="box" :active="request()->routeIs('minha.*')">
    <x-menu.item 
        route="{{ route('minha.rota') }}" 
        icon="file" 
        label="Meu Item"
        :active="request()->routeIs('minha.rota')"
    />
</x-menu.section>
```

### Item com Verificação de Plano

```blade
<x-menu.item 
    route="{{ route('producao') }}" 
    icon="factory" 
    label="Produção"
    :disabled="!plan_has_module(auth()->user()->company, 'production_control')"
    :upgradeRequired="!plan_has_module(auth()->user()->company, 'production_control')"
    tooltip="Disponível no plano Ouro"
/>
```

### Item com Badge

```blade
<x-menu.item 
    route="{{ route('pedidos') }}" 
    icon="shopping-cart" 
    label="Pedidos"
    :badge="$badges['purchase_requests_pending'] ?? null"
/>
```

## Planos e Módulos

### Cobre
- stock, invoices, suppliers, movements

### Prata
- Cobre + purchase_plans, area_inventory

### Ouro
- Prata + production_control, vitrine_inventory

### Platina
- Ouro + sales_mirror, advanced_reports, backup_recovery

## API

### GET /api/menu/badges

Retorna contadores cacheados (TTL 60s):

```json
{
  "purchase_requests_pending": 5,
  "purchase_plans_pending": 2,
  "internal_requests_pending": 3
}
```

## Helpers

```php
// Verificar se empresa tem módulo
plan_has_module($company, 'production_control');

// Verificar se feature está habilitada
feature_enabled('sales_mirror');
```

## Testes

```bash
./vendor/bin/sail artisan test --filter=MenuVisibilityTest
```
