# 🔧 INSTRUÇÕES PARA CORRIGIR AS ROTAS DO CASH BOX

## Problema Identificado
A rota `GET /cash-boxes/create` estava faltando no arquivo `routes/web.php`.

## Solução

### Passo 1: Abrir o arquivo de rotas
Arquivo: `routes/web.php`

### Passo 2: Localizar a seção de CashBox
Procure por:
```
// ── CashBox (Caixa Informal) ──────────────────────────────────────
Route::prefix('cash-boxes')->name('cash-boxes.')->group(function () {
```

### Passo 3: Substituir o bloco de rotas

**ANTES (Incorreto):**
```php
Route::prefix('cash-boxes')->name('cash-boxes.')->group(function () {
    Route::get('/',                                    [CashBoxController::class, 'index'])->name('index');
    Route::post('/',                                   [CashBoxController::class, 'store'])->name('store');
    Route::post('/{cashBox}/add-funds',                [CashBoxController::class, 'addFunds'])->name('add-funds');
    Route::post('/{cashBox}/purchase-product',         [CashBoxController::class, 'purchaseProduct'])->name('purchase-product');
    Route::delete('/{cashBox}',                        [CashBoxController::class, 'destroy'])->name('destroy');
    Route::get('/api/balance',                         [CashBoxController::class, 'getBalance'])->name('balance');
});
```

**DEPOIS (Correto):**
```php
Route::prefix('cash-boxes')->name('cash-boxes.')->group(function () {
    Route::get('/',                                    [CashBoxController::class, 'index'])->name('index');
    Route::get('/create',                              [CashBoxController::class, 'create'])->name('create');
    Route::post('/',                                   [CashBoxController::class, 'store'])->name('store');
    Route::post('/{cashBox}/add-funds',                [CashBoxController::class, 'addFunds'])->name('add-funds');
    Route::post('/{cashBox}/purchase-product',         [CashBoxController::class, 'purchaseProduct'])->name('purchase-product');
    Route::delete('/{cashBox}',                        [CashBoxController::class, 'destroy'])->name('destroy');
    Route::get('/api/balance',                         [CashBoxController::class, 'getBalance'])->name('balance');
});
```

### Passo 4: Salvar o arquivo

### Passo 5: Limpar cache de rotas (opcional)
```bash
php artisan route:cache
```

## Verificação

Após fazer a alteração, teste:

1. Acesse: `http://localhost/cash-boxes`
2. Clique no botão "Nova Caixa"
3. Você deve ser redirecionado para: `http://localhost/cash-boxes/create`
4. O formulário deve aparecer

## Resumo das Mudanças

| Rota | Método | Ação |
|------|--------|------|
| `/cash-boxes` | GET | Listar caixas |
| `/cash-boxes/create` | GET | **ADICIONADO** - Mostrar formulário |
| `/cash-boxes` | POST | Criar caixa |
| `/cash-boxes/{id}/add-funds` | POST | Adicionar fundos |
| `/cash-boxes/{id}/purchase-product` | POST | Registar compra |
| `/cash-boxes/{id}` | DELETE | Eliminar caixa |
| `/cash-boxes/api/balance` | GET | Obter saldo (API) |

---

**Status:** ✅ Pronto para implementar
