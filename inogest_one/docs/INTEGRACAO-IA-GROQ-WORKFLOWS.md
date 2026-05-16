# 🤖 Integração IA Groq - Módulo de Automação & Workflows

**Status:** ✅ Concluído  
**Data:** 30 de Março de 2026  
**Tecnologia:** Groq API (llama-3.3-70b-versatile)

---

## 📋 Resumo da Implementação

A IA Groq foi integrada no módulo **Automação & Workflows** do Inogest-One, fornecendo:

- ✅ Insights inteligentes em tempo real
- ✅ Análise preditiva de tarefas
- ✅ Sugestões de aprovação
- ✅ Detecção de anomalias
- ✅ Chat interativo com assistente

---

## 🏗️ Arquitetura

### 1. Serviço Principal
**Arquivo:** `app/Services/Workflow/AIWorkflowAssistant.php`

Funcionalidades:
- `generateInsights()` - Gera insights sobre workflows (cache 5min)
- `analyzePriority(SmartTask)` - Analisa prioridade de tarefas
- `suggestApprovalDecision(ApprovalFlow)` - Sugere aprovação/rejeição
- `predictCompletionTime(WorkflowRun)` - Prevê tempo de conclusão
- `detectAnomalies()` - Detecta execuções anómalas

### 2. Controller
**Arquivo:** `app/Http/Controllers/AutomationController.php`

Novos endpoints:
```php
// Análise de tarefa
GET /automation/ai/task/{task}/analyze

// Sugestão de aprovação
GET /automation/ai/approval/{flow}/suggest

// Previsão de conclusão
GET /automation/ai/workflow/{run}/predict

// Detecção de anomalias
GET /automation/ai/anomalies

// Chat com IA
POST /automation/ai/chat
```

### 3. Helper Global
**Arquivo:** `app/Helpers/helpers.php`

```php
workflowInsights() // Retorna insights de IA (usa Groq)
```

---

## 🎨 Interface de Utilizador

### 1. Dashboard Principal
**View:** `resources/views/dashboard/automation/index.blade.php`

**Adicionado:**
- Widget de chat interativo com IA
- Badge "AI Operational Insight (Groq)" no header
- Insights gerados automaticamente pela IA

### 2. Componente Reutilizável
**Arquivo:** `resources/views/components/ai-button.blade.php`

Uso:
```blade
<x-ai-button 
    endpoint="{{ route('automation.ai.task.analyze', $task) }}"
    label="Analisar Prioridade"
    icon="sparkles"
/>
```

---

## ⚙️ Configuração

### Variáveis de Ambiente (.env)
```env
# Groq API
GROQ_API_KEY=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
GROQ_MODEL=llama-3.3-70b-versatile
```

### Arquivo de Configuração
**Arquivo:** `config/services.php`

```php
'groq' => [
    'key'   => env('GROQ_API_KEY', ''),
    'model' => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
],
```

---

## 🚀 Funcionalidades Implementadas

### 1. Insights Automáticos
- Análise de métricas de workflows
- Sugestões de otimização
- Alertas de gargalos operacionais
- Cache de 5 minutos para performance

### 2. Análise de Tarefas
**Endpoint:** `GET /automation/ai/task/{task}/analyze`

**Resposta:**
```json
{
  "success": true,
  "analysis": {
    "priority": "high",
    "reasoning": "Tarefa crítica com prazo próximo",
    "estimated_time": "30 minutos"
  }
}
```

### 3. Sugestão de Aprovação
**Endpoint:** `GET /automation/ai/approval/{flow}/suggest`

**Resposta:**
```json
{
  "success": true,
  "suggestion": {
    "recommendation": "approve",
    "confidence": 0.85,
    "reasoning": "Todos os critérios foram atendidos",
    "risk_factors": []
  }
}
```

### 4. Previsão de Conclusão
**Endpoint:** `GET /automation/ai/workflow/{run}/predict`

**Resposta:**
```json
{
  "success": true,
  "prediction": {
    "estimated_minutes": 45,
    "confidence": 0.75,
    "bottlenecks": ["aprovação financeira"],
    "suggestion": "Priorizar aprovações pendentes"
  }
}
```

### 5. Detecção de Anomalias
**Endpoint:** `GET /automation/ai/anomalies`

**Resposta:**
```json
{
  "success": true,
  "anomalies": [
    {
      "run_id": "uuid",
      "cause": "Timeout na etapa de validação",
      "severity": "high",
      "action": "Verificar conectividade com serviço externo"
    }
  ]
}
```

### 6. Chat Interativo
**Endpoint:** `POST /automation/ai/chat`

**Request:**
```json
{
  "message": "Quantas tarefas críticas tenho pendentes?"
}
```

**Resposta:**
```json
{
  "success": true,
  "response": "Você tem 3 tarefas críticas pendentes..."
}
```

---

## 📊 Fluxo de Dados

```
┌─────────────────┐
│  User Interface │
│   (Blade View)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│  AutomationCtrl │
│   (Controller)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│ AIWorkflowAsst  │
│    (Service)    │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│   AIService     │
│  (Groq Client)  │
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│   Groq API      │
│ (llama-3.3-70b) │
└─────────────────┘
```

---

## 🧪 Como Testar

### 1. Testar Chat
```bash
# Aceder ao dashboard
http://localhost/automation

# Escrever no widget de chat:
"Quantos workflows estão ativos?"
```

### 2. Testar Análise de Tarefa
```bash
curl http://localhost/automation/ai/task/1/analyze
```

### 3. Testar Detecção de Anomalias
```bash
curl http://localhost/automation/ai/anomalies
```

---

## 📈 Performance

- **Cache:** Insights são cacheados por 5 minutos
- **Timeout:** 60 segundos para chamadas à API
- **Fallback:** Se Groq falhar, usa Gemini ou Ollama
- **Rate Limit:** Groq free-tier: 30 req/min

---

## 🔒 Segurança

- ✅ CSRF Token em todas as requisições POST
- ✅ Validação de input (max 500 caracteres)
- ✅ Sanitização de respostas JSON
- ✅ API Key armazenada em .env (não versionada)

---

## 🎯 Próximos Passos

### Melhorias Futuras
- [ ] Adicionar histórico de conversas no chat
- [ ] Implementar sugestões proativas (push notifications)
- [ ] Criar dashboard de métricas de IA
- [ ] Adicionar fine-tuning com dados históricos
- [ ] Implementar feedback loop (usuário avalia sugestões)

### Otimizações
- [ ] Implementar queue para chamadas de IA
- [ ] Adicionar retry logic com exponential backoff
- [ ] Criar sistema de priorização de requests
- [ ] Implementar streaming de respostas

---

## 📝 Notas Técnicas

### Limitações Conhecidas
1. **Groq Free Tier:** 30 requisições/minuto
2. **Context Window:** 8192 tokens (llama-3.3-70b)
3. **Cache:** Insights podem estar desatualizados até 5min

### Dependências
- `guzzlehttp/guzzle` - HTTP client
- `illuminate/cache` - Sistema de cache
- `alpine.js` - Interatividade no frontend

---

## 🆘 Troubleshooting

### Erro: "Groq API Key inválida"
```bash
# Verificar .env
GROQ_API_KEY=gsk_...

# Limpar cache de config
php artisan config:clear
```

### Erro: "Timeout na resposta"
```php
// Aumentar timeout em AIService.php
Http::timeout(120)->post(...)
```

### Insights não aparecem
```bash
# Limpar cache
php artisan cache:clear

# Verificar logs
tail -f storage/logs/laravel.log
```

---

## ✅ Checklist de Implementação

- [x] Criar AIWorkflowAssistant service
- [x] Adicionar métodos no AutomationController
- [x] Configurar rotas de IA
- [x] Atualizar helper workflowInsights()
- [x] Adicionar widget de chat na view
- [x] Criar componente ai-button
- [x] Configurar variáveis de ambiente
- [x] Testar integração end-to-end
- [x] Documentar implementação

---

**Desenvolvido por:** Olimpiokalueto  
**Projeto:** Inogest-One  
**Versão:** 1.0.0-alpha
