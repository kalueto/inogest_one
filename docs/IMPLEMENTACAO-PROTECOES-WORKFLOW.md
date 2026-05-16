# 🛡️ IMPLEMENTAÇÃO DE PROTEÇÕES CRÍTICAS
## Workflow Automation Engine — Recomendações Pós-Auditoria

---

## 📋 RESUMO EXECUTIVO

A auditoria crítica identificou **4 riscos potenciais** que devem ser mitigados antes de activar workflows em produção:

| Risco | Severidade | Status | Prazo |
|-------|-----------|--------|-------|
| Race Conditions | 🔴 CRÍTICO | ⏳ Pendente | Semana 1 |
| Loops Infinitos | 🔴 CRÍTICO | ⏳ Pendente | Semana 1 |
| Falta de Rollback | 🟠 ALTO | ⏳ Pendente | Semana 2 |
| Rate Limiting | 🟡 MÉDIO | ⏳ Pendente | Semana 2 |

---

## 🔒 PROTEÇÃO 1: Locks Pessimistas (Race Conditions)

### Problema
Se 2 workflows tentarem actualizar o mesmo produto simultaneamente:

```
Workflow A: reduz stock de 50 para 30
Workflow B: reduz stock de 50 para 25 (leu antes de A guardar)
Resultado: Stock fica 25 em vez de 5 (PERDA DE 25 UNIDADES!)
```

### Solução
Usar `lockForUpdate()` para bloquear a linha durante a transação:

```php
// ✅ CORRECTO — Com lock pessimista
DB::transaction(function() use ($product) {
    $product = Product::lockForUpdate()->find($product->id);
    $product->decrement('quantity', 20);
    // Nenhuma outra transação pode ler/escrever até aqui
});

// ❌ ERRADO — Sem lock (race condition)
$product = Product::find($product->id);
$product->decrement('quantity', 20);
```

### Implementação

**Arquivo:** `app/Services/Workflow/WorkflowRuntimeSecure.php` (já criado)

```php
private function executeStepWithLock(WorkflowStep $step): void
{
    DB::transaction(function () use ($step) {
        // Lock pessimista: bloqueia a linha
        $step = WorkflowStep::lockForUpdate()->find($step->id);
        
        $step->update(['status' => 'running']);
        
        try {
            $output = $this->executeAction($step);
            $step->update(['status' => 'completed', 'output_data' => $output]);
        } catch (\Exception $e) {
            $step->update(['status' => 'failed']);
            throw $e;
        }
    });
}
```

### Teste de Validação

```bash
# Executar teste de race condition
php artisan workflow:test --scenario=race_condition

# Esperado: Ambas as transações completam sem perda de dados
```

---

## 🔄 PROTEÇÃO 2: Guard Anti-Loop (Loops Infinitos)

### Problema
Se um workflow dispara outro que dispara o primeiro:

```
Workflow "Stock Baixo" cria requisição
    ↓
Requisição dispara "Aprovar Requisição"
    ↓
Aprovação dispara "Actualizar Stock"
    ↓
Stock baixo dispara "Stock Baixo" novamente... ∞
```

### Solução
Manter stack de execução e detectar loops:

```php
private static $executionStack = [];

public function resolve($event, $context)
{
    $hash = md5($event . json_encode($context));
    
    // Se já está no stack → é um loop!
    if (in_array($hash, self::$executionStack)) {
        Log::warning("Loop detectado", ['event' => $event]);
        return; // Bloquear re-execução
    }
    
    self::$executionStack[] = $hash;
    // ... executar workflow
    array_pop(self::$executionStack);
}
```

### Implementação

**Arquivo:** `app/Services/Workflow/TriggerResolver.php`

```php
<?php

namespace App\Services\Workflow;

use Illuminate\Support\Facades\Log;

class TriggerResolver
{
    private static array $executionStack = [];
    private const MAX_ITERATIONS = 100;

    public function resolve(string $event, array $context): void
    {
        $hash = md5($event . json_encode($context));

        // Detectar loop
        if (in_array($hash, self::$executionStack)) {
            Log::warning("Loop detectado no workflow", [
                'event' => $event,
                'stack_depth' => count(self::$executionStack)
            ]);
            return;
        }

        // Detectar iterações excessivas
        if (count(self::$executionStack) >= self::MAX_ITERATIONS) {
            Log::error("Máximo de iterações excedido", [
                'event' => $event,
                'iterations' => count(self::$executionStack)
            ]);
            return;
        }

        self::$executionStack[] = $hash;

        try {
            // Executar workflow
            $this->executeWorkflow($event, $context);
        } finally {
            array_pop(self::$executionStack);
        }
    }

    private function executeWorkflow(string $event, array $context): void
    {
        // Implementação existente
    }
}
```

### Teste de Validação

```bash
# Executar teste de loop
php artisan workflow:test --scenario=infinite_loop

# Esperado: Loop detectado e bloqueado após 100 iterações
```

---

## ↩️ PROTEÇÃO 3: Compensation Actions (Rollback Automático)

### Problema
Se um workflow tem 5 steps e falha no step 3:

```
Step 1: Stock actualizado ✅
Step 2: Factura criada ✅
Step 3: Email enviado ❌ (FALHA)
Resultado: Stock e factura ficam no sistema mas processo incompleto!
```

### Solução
Definir "compensation actions" para desfazer cada step:

```php
// Definição do workflow com compensation
[
    'steps' => [
        [
            'type' => 'reduce_stock',
            'product_id' => 123,
            'quantity' => 50,
            'compensation' => [
                'type' => 'revert_stock',
                'quantity' => 50
            ]
        ],
        [
            'type' => 'create_invoice',
            'supplier_id' => 456,
            'compensation' => [
                'type' => 'cancel_invoice'
            ]
        ]
    ]
]
```

### Implementação

**Arquivo:** `app/Services/Workflow/WorkflowRuntimeSecure.php` (já criado)

```php
private function rollback(WorkflowRun $run): void
{
    // Obter steps completados em ordem reversa
    $executedSteps = $run->steps()
        ->where('status', 'completed')
        ->orderByDesc('step_index')
        ->get();

    foreach ($executedSteps as $step) {
        try {
            $definition = $step->run->workflow->definition;
            $stepDef = $definition['steps'][$step->step_index] ?? null;

            if ($stepDef && isset($stepDef['compensation'])) {
                $this->executeCompensation(
                    $stepDef['compensation'],
                    $step->output_data
                );
            }
        } catch (\Exception $e) {
            Log::error('Erro ao executar compensation', [
                'step_id' => $step->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    $run->update(['status' => 'rolled_back']);
}

private function executeCompensation(array $compensation, array $stepOutput): void
{
    $type = $compensation['type'] ?? null;

    match ($type) {
        'revert_stock' => $this->revertStock($compensation, $stepOutput),
        'cancel_invoice' => $this->cancelInvoice($compensation, $stepOutput),
        'delete_record' => $this->deleteRecord($compensation, $stepOutput),
        default => Log::warning("Compensation desconhecida: {$type}")
    };
}
```

### Teste de Validação

```bash
# Executar teste de rollback
php artisan workflow:test --scenario=rollback

# Esperado: Todos os steps revertidos automaticamente
```

---

## ⏱️ PROTEÇÃO 4: Rate Limiting (APIs Externas)

### Problema
Se um workflow chama uma API externa 1000 vezes/segundo:
- API fica sobrecarregada
- Workflows falham
- Custos aumentam

### Solução
Implementar rate limiting com Redis:

```php
// app/Services/Workflow/RateLimiter.php
<?php

namespace App\Services\Workflow;

use Illuminate\Support\Facades\Redis;

class RateLimiter
{
    public static function checkLimit(string $key, int $limit, int $window = 60): bool
    {
        $current = Redis::incr($key);
        
        if ($current == 1) {
            Redis::expire($key, $window);
        }
        
        return $current <= $limit;
    }
}
```

### Implementação

```php
// Usar no workflow
if (!RateLimiter::checkLimit('api_calls_' . $apiName, 100, 60)) {
    throw new \RuntimeException("Rate limit excedido para {$apiName}");
}

// Chamar API
$response = Http::get($apiUrl);
```

### Configuração

```php
// config/workflow.php
return [
    'rate_limits' => [
        'groq_api' => ['limit' => 100, 'window' => 60],
        'ollama_api' => ['limit' => 50, 'window' => 60],
        'tesseract_ocr' => ['limit' => 200, 'window' => 60],
    ],
    'timeouts' => [
        'max_execution_time' => 300, // 5 minutos
        'step_timeout' => 60, // 1 minuto por step
    ]
];
```

---

## 📊 CHECKLIST DE IMPLEMENTAÇÃO

### Semana 1 — Proteções Críticas
- [ ] Implementar locks pessimistas em `WorkflowRuntime`
- [ ] Implementar guard anti-loop em `TriggerResolver`
- [ ] Testar race conditions
- [ ] Testar loops infinitos
- [ ] Documentar em ARQUITETURA.md

### Semana 2 — Proteções Avançadas
- [ ] Implementar compensation actions
- [ ] Implementar rate limiting
- [ ] Configurar timeouts
- [ ] Testar rollbacks
- [ ] Testar rate limiting

### Semana 3 — Monitorização
- [ ] Dashboard de workflows
- [ ] Alertas de falhas
- [ ] Métricas de performance
- [ ] Logs centralizados

### Semana 4 — Produção
- [ ] Activar workflows em staging
- [ ] Monitorar por 1 semana
- [ ] Activar em produção
- [ ] Suporte 24/7

---

## 🧪 TESTES AUTOMATIZADOS

### Teste 1: Race Condition
```bash
php artisan workflow:test --scenario=race_condition --iterations=1000
```

**Esperado:**
- ✅ Sem perda de dados
- ✅ Stock final correcto
- ✅ Sem deadlocks

### Teste 2: Loop Infinito
```bash
php artisan workflow:test --scenario=infinite_loop --max-iterations=100
```

**Esperado:**
- ✅ Loop detectado
- ✅ Execução parada
- ✅ Log de aviso

### Teste 3: Rollback
```bash
php artisan workflow:test --scenario=rollback --fail-at-step=3
```

**Esperado:**
- ✅ Steps 1-2 revertidos
- ✅ Status = rolled_back
- ✅ Dados originais restaurados

### Teste 4: Rate Limiting
```bash
php artisan workflow:test --scenario=rate_limit --requests=1000
```

**Esperado:**
- ✅ Máximo de 100 requests/minuto
- ✅ Resto enfileirado
- ✅ Sem erros de API

---

## 📈 MÉTRICAS DE SUCESSO

| Métrica | Target | Verificação |
|---------|--------|-------------|
| Taxa de sucesso | > 99% | `SELECT COUNT(*) WHERE status='completed' / COUNT(*)` |
| Tempo médio | < 5s | `SELECT AVG(EXTRACT(EPOCH FROM (completed_at - started_at)))` |
| Sem race conditions | 0 | Teste com 1000 iterações paralelas |
| Sem loops | 0 | Teste com workflows circulares |
| Rollback sucesso | 100% | Teste com falha forçada |
| Rate limit | 100% | Teste com 1000 requests |

---

## 🚀 PRÓXIMOS PASSOS

1. **Hoje:** Revisar este documento
2. **Amanhã:** Implementar locks pessimistas
3. **Dia 3:** Implementar guard anti-loop
4. **Dia 4:** Testar race conditions e loops
5. **Dia 5:** Implementar compensation actions
6. **Semana 2:** Implementar rate limiting
7. **Semana 3:** Monitorização
8. **Semana 4:** Produção

---

## 📞 SUPORTE

**Dúvidas sobre implementação?**
- Revisar `app/Services/Workflow/WorkflowRuntimeSecure.php`
- Consultar testes em `tests/Feature/WorkflowSecurityTest.php`
- Contactar equipa de desenvolvimento

**Problemas em produção?**
- Verificar logs: `storage/logs/laravel.log`
- Executar auditoria: `php audit-workflow-engine-fixed.php`
- Desactivar workflows: `php artisan workflow:disable --all`

---

**Última actualização:** 13 de Maio de 2026  
**Status:** ⏳ Pendente de Implementação  
**Prioridade:** 🔴 CRÍTICA
