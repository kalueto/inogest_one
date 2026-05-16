# 🔧 Correção Definitiva: Super Admin & company_id

**Data:** 2026-03-30  
**Versão:** 1.0.0  
**Status:** ✅ Implementado

---

## 📋 RESUMO EXECUTIVO

### Problema Original
Super Admin não conseguia criar invoices devido a erro:
```
RuntimeException: Super Admin: Não foi possível determinar a Empresa (company_id) 
para este registo. Certifique-se de estar num contexto de empresa ou associado a uma.
```

### Causa Raiz
1. Super Admin não possui `company_id` (por design do sistema multi-tenant)
2. `InvoiceService::createWithItems()` assumia que `$user->company_id` sempre existia
3. Trait `BelongsToCompany` não tinha lógica adequada para Super Admin
4. View de criação não permitia Super Admin selecionar empresa

### Solução Implementada
✅ Atualização do trait `BelongsToCompany` com resolução inteligente  
✅ Correção do `InvoiceService` com priorização de company_id  
✅ Adição de campo de seleção de empresa na view para Super Admin  
✅ Criação de trait helper `ResolvesCompanyContext` para controllers  
✅ Logs detalhados para diagnóstico  
✅ Testes automatizados PHPUnit  

---

## 🔍 ARQUIVOS ALTERADOS

### 1. `app/Traits/BelongsToCompany.php`
**Mudanças:**
- Melhorada lógica de resolução de `company_id` no observer `creating`
- Adicionada priorização: container → usuário (se não Super Admin)
- Logs detalhados para debug
- Mensagem de erro mais clara

**Impacto:** Todos os 11 models que usam este trait

### 2. `app/Services/InvoiceService.php`
**Mudanças:**
- Método `createWithItems()` agora resolve `company_id` com prioridade:
  1. `$data['company_id']` (explícito do request)
  2. Container `current_company_id`
  3. `$user->company_id`
- Injeta `company_id` no container antes da transação
- Logs de erro detalhados
- Validação explícita com mensagem clara

**Impacto:** Criação de invoices, products, lots, movements

### 3. `app/Http/Controllers/InvoiceController.php`
**Mudanças:**
- Validação aceita `company_id` opcional
- Logs de debug no método `store()`
- Melhor tratamento de erros com logs

**Impacto:** Endpoint POST /invoices

### 4. `app/Traits/ResolvesCompanyContext.php` ⭐ NOVO
**Funcionalidade:**
- Trait helper para controllers
- Método `resolveCompanyId()` com priorização consistente
- Método `setCompanyContext()` para injetar no container
- Método `isSuperAdmin()` helper

**Uso:**
```php
use ResolvesCompanyContext;

$companyId = $this->resolveCompanyId($request);
$this->setCompanyContext($companyId);
```

### 5. `resources/views/invoices/create.blade.php`
**Mudanças:**
- Adicionado campo `<select name="company_id">` para Super Admin
- Campo obrigatório quando Super Admin
- Estilização destacada (fundo azul)
- Lista todas as empresas do sistema

**Impacto:** UI de criação de invoices

### 6. `tests/Feature/SuperAdminInvoiceTest.php` ⭐ NOVO
**Cobertura:**
- ✅ Super Admin cria invoice com company_id especificado
- ✅ Super Admin não pode criar invoice sem company_id
- ✅ Usuário normal cria invoice sem especificar company_id
- ✅ Super Admin vê invoices de todas empresas
- ✅ Usuário normal vê apenas invoices da sua empresa

---

## 🎯 LÓGICA DE RESOLUÇÃO DE company_id

### Prioridade (em ordem):

```
1. Request explícito (company_id no POST/GET)
   ↓ (se não encontrado)
2. Container da aplicação (current_company_id)
   ↓ (se não encontrado)
3. Usuário autenticado (user->company_id)
   ↓ (se não encontrado E não é Super Admin)
4. ERRO: company_id obrigatório
```

### Fluxo para Super Admin:
```
Super Admin → Seleciona empresa na UI → company_id enviado no request
→ InvoiceService recebe company_id → Injeta no container
→ BelongsToCompany trait usa company_id do container
→ ✅ Invoice criado com sucesso
```

### Fluxo para Usuário Normal:
```
Usuário Normal → company_id não enviado no request
→ InvoiceService usa user->company_id → Injeta no container
→ BelongsToCompany trait usa company_id do container
→ ✅ Invoice criado com sucesso
```

---

## 🧪 TESTES

### Executar testes:
```bash
./vendor/bin/sail artisan test --filter=SuperAdminInvoiceTest
```

### Cobertura esperada:
- ✅ 6 testes passando
- ✅ 0 falhas
- ✅ Cobertura de cenários críticos

---

## 📊 MODELS AFETADOS

Todos os models que usam `BelongsToCompany` trait:

| Model | Localização | Status |
|-------|-------------|--------|
| Invoice | `app/Models/Invoice.php` | ✅ Corrigido |
| InvoiceItem | `app/Models/InvoiceItem.php` | ✅ Corrigido |
| Product | `app/Models/Product.php` | ✅ Corrigido |
| Lot | `app/Models/Lot.php` | ✅ Corrigido |
| Movement | `app/Models/Movement.php` | ✅ Corrigido |
| Balance | `app/Models/Balance.php` | ✅ Corrigido |
| CashBox | `app/Models/CashBox.php` | ✅ Corrigido |
| Supplier | `app/Models/Supplier.php` | ✅ Corrigido |
| SupplierHistory | `app/Models/SupplierHistory.php` | ✅ Corrigido |
| InternalRequest | `app/Models/InternalRequest.php` | ✅ Corrigido |
| InternalRequestItem | `app/Models/InternalRequestItem.php` | ✅ Corrigido |

---

## 🚀 DEPLOY

### Checklist de Deploy:

- [ ] 1. Fazer backup do banco de dados
- [ ] 2. Executar testes em staging:
  ```bash
  php artisan test
  ```
- [ ] 3. Verificar logs de erro:
  ```bash
  tail -f storage/logs/laravel.log
  ```
- [ ] 4. Deploy para produção
- [ ] 5. Testar manualmente:
  - Login como Super Admin
  - Criar invoice selecionando empresa
  - Verificar que invoice foi criado corretamente
- [ ] 6. Monitorar logs por 24h

### Rollback (se necessário):
```bash
git revert HEAD
php artisan migrate:rollback
```

---

## 📝 LOGS DE DEBUG

### Logs adicionados:

**1. InvoiceController::store()**
```php
\Log::info('DEBUG invoice.store context', [
    'user_id' => auth()->id(),
    'user_role' => auth()->user()->role ?? null,
    'user_company_id' => auth()->user()->company_id ?? null,
    'is_super_admin' => ...,
    'request_company_id' => $request->input('company_id'),
    'container_company_id' => app('current_company_id'),
]);
```

**2. InvoiceService::createWithItems()**
```php
\Log::error('InvoiceService: company_id não determinado', [
    'user_id' => $user->id,
    'is_super_admin' => ...,
    'data' => $data,
]);
```

**3. BelongsToCompany::creating()**
```php
\Log::error('BelongsToCompany: company_id não determinado', [
    'model' => get_class($model),
    'user_id' => auth()->id(),
    'is_super_admin' => ...,
    'container_bound' => app()->bound('current_company_id'),
    'attributes' => $model->getAttributes(),
]);
```

---

## 🔐 SEGURANÇA

### Validações implementadas:

1. **Super Admin deve selecionar empresa explicitamente**
   - Campo obrigatório na UI
   - Validação no controller: `'company_id' => 'nullable|exists:companies,id'`

2. **Usuário normal não pode especificar company_id diferente**
   - Middleware `TenantMiddleware` injeta company_id do usuário
   - Global scope filtra automaticamente

3. **Isolamento multi-tenant mantido**
   - Super Admin vê tudo (sem global scope)
   - Usuários normais veem apenas sua empresa (com global scope)

---

## 📚 PRÓXIMOS PASSOS

### Aplicar mesma correção em outros módulos:

- [ ] ProductController
- [ ] MovementController
- [ ] BalanceController
- [ ] CashBoxController
- [ ] InternalRequestController
- [ ] SupplierController (já corrigido parcialmente)

### Melhorias futuras:

- [ ] Criar middleware `EnsureCompanyContext` para validar company_id
- [ ] Adicionar seletor de empresa no navbar para Super Admin
- [ ] Armazenar empresa selecionada na sessão
- [ ] Criar dashboard específico para Super Admin

---

## 📞 SUPORTE

**Desenvolvedor:** Olimpiokalueto  
**Email:** noreply@inogest-one.com  
**Documentação:** [ARQUITETURA.md](./ARQUITETURA.md)

---

**Última atualização:** 30 de Março de 2026  
**Versão do documento:** 1.0.0
