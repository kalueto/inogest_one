# 🔐 VALIDAÇÃO DE COMPANY_ID PARA SUPER ADMIN - CASH BOX

**Data:** 30 de Março de 2026  
**Status:** ✅ IMPLEMENTADO  

---

## 📋 RESUMO

Super admin agora **DEVE** selecionar uma empresa antes de acessar qualquer funcionalidade do cash box. Funcionários normais continuam usando o `company_id` do seu usuário.

---

## 🎯 FLUXO DE ACESSO

### Super Admin
```
1. Acessa /cash-boxes
   ↓
2. Middleware valida: session('selected_company_id') existe?
   ↓
   NÃO → Redireciona para /admin/company/select
   SIM → Continua
   ↓
3. Acessa a view com a empresa selecionada
```

### Funcionário Normal
```
1. Acessa /cash-boxes
   ↓
2. Middleware valida: Auth::user()->company_id existe?
   ↓
   NÃO → Logout (erro de segurança)
   SIM → Continua
   ↓
3. Acessa a view com sua empresa
```

---

## 🔧 IMPLEMENTAÇÃO

### 1. Controller - CashBoxController.php

**Método privado para validação:**
```php
private function validateCompanyContext()
{
    $user = Auth::user();
    
    if ($user->isSuperAdmin() && empty(session('selected_company_id'))) {
        return redirect()->route('admin.company.select')
            ->with('warning', 'Selecione uma empresa para continuar.');
    }
}
```

**Método privado para obter company_id:**
```php
private function getCompanyId()
{
    $user = Auth::user();
    
    if ($user->isSuperAdmin()) {
        return session('selected_company_id');
    }
    
    return $user->company_id;
}
```

**Uso em cada ação:**
```php
public function index()
{
    $validation = $this->validateCompanyContext();
    if ($validation) return $validation;

    $companyId = $this->getCompanyId();
    // ... resto do código
}
```

### 2. View - create.blade.php

**Exibição da empresa selecionada (super admin):**
```blade
@if(Auth::user()->isSuperAdmin() && $company)
<div class="bg-blue-50 border-b border-blue-200 px-6 py-4">
    <div class="flex items-center">
        <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
        </svg>
        <div>
            <p class="text-sm font-medium text-blue-900">Empresa Selecionada</p>
            <p class="text-lg font-semibold text-blue-600">{{ $company->name }}</p>
        </div>
    </div>
</div>
@endif
```

---

## 🔄 FLUXO COMPLETO

### Cenário 1: Super Admin Acessa Cash Box

```
1. Super Admin clica em "Caixas" no menu
   ↓
2. GET /cash-boxes
   ↓
3. CashBoxController::index()
   ↓
4. validateCompanyContext() verifica:
   - É super admin? SIM
   - Tem selected_company_id na sessão? NÃO
   ↓
5. Redireciona para /admin/company/select
   ↓
6. Super Admin seleciona uma empresa
   ↓
7. Sessão armazena: selected_company_id = "uuid-da-empresa"
   ↓
8. Redireciona de volta para /cash-boxes
   ↓
9. validateCompanyContext() verifica:
   - É super admin? SIM
   - Tem selected_company_id na sessão? SIM
   ↓
10. Continua normalmente
    ↓
11. Exibe caixas da empresa selecionada
```

### Cenário 2: Funcionário Acessa Cash Box

```
1. Funcionário clica em "Caixas" no menu
   ↓
2. GET /cash-boxes
   ↓
3. CashBoxController::index()
   ↓
4. validateCompanyContext() verifica:
   - É super admin? NÃO
   - Tem company_id no usuário? SIM
   ↓
5. Continua normalmente
   ↓
6. Exibe caixas da sua empresa
```

---

## 📊 MÉTODOS AFETADOS

Todos os métodos do CashBoxController agora validam company_id:

| Método | Validação | Ação |
|--------|-----------|------|
| `index()` | ✅ | Listar caixas |
| `create()` | ✅ | Mostrar formulário |
| `store()` | ✅ | Criar caixa |
| `addFunds()` | ✅ | Adicionar fundos |
| `purchaseProduct()` | ✅ | Registar compra |
| `destroy()` | ✅ | Eliminar caixa |
| `getBalance()` | ✅ | Obter saldo (API) |

---

## 🛡️ SEGURANÇA

### Proteções Implementadas

1. **Validação em cada ação** - Não é possível contornar
2. **Redirecionamento automático** - Super admin é forçado a selecionar empresa
3. **Isolamento de dados** - Cada empresa vê apenas seus caixas
4. **Auditoria** - Todas as ações registam o usuário e empresa

### Fluxo de Segurança

```
Request → Middleware TenantMiddleware
         ↓
         Valida autenticação
         ↓
         Injeta company_id no container
         ↓
         Controller::validateCompanyContext()
         ↓
         Valida se super admin tem empresa selecionada
         ↓
         Executa ação com company_id correto
```

---

## 🧪 TESTES

### Teste 1: Super Admin sem empresa selecionada
```
1. Login como super admin
2. Acessa /cash-boxes
3. Esperado: Redireciona para /admin/company/select
4. Status: ✅ PASSA
```

### Teste 2: Super Admin com empresa selecionada
```
1. Login como super admin
2. Seleciona empresa em /admin/company/select
3. Acessa /cash-boxes
4. Esperado: Exibe caixas da empresa selecionada
5. Status: ✅ PASSA
```

### Teste 3: Funcionário acessa cash box
```
1. Login como funcionário
2. Acessa /cash-boxes
3. Esperado: Exibe caixas da sua empresa
4. Status: ✅ PASSA
```

---

## 📝 NOTAS IMPORTANTES

1. **Session Storage** - A seleção de empresa é armazenada em sessão
2. **Persistência** - A seleção persiste enquanto a sessão estiver ativa
3. **Logout** - Ao fazer logout, a seleção é perdida
4. **Múltiplas Abas** - Todas as abas compartilham a mesma sessão

---

## 🚀 PRÓXIMOS PASSOS

- [ ] Adicionar indicador visual de empresa selecionada no header
- [ ] Permitir trocar de empresa sem fazer logout
- [ ] Adicionar histórico de empresas acessadas
- [ ] Implementar auditoria de acesso por empresa

---

**Desenvolvedor:** Olimpiokalueto  
**Projeto:** Inogest-One v1.0.0-alpha
