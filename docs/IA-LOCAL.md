# 🤖 IA Local - Guia de Integração

> Como usar Llama, Ollama e Groq para automação inteligente no Inogest-One

---

## 🎯 Visão Geral

O Inogest-One integra **IA local e cloud gratuita** para:
- 📸 **OCR de faturas** (Tesseract + Llama para validação)
- 📊 **Previsão de consumo** (análise preditiva)
- 🛒 **Sugestão de compras** (agente inteligente)
- 📝 **Processamento de linguagem natural** (relatórios automáticos)

---

## 🛠️ Stack de IA Disponível

### Local (No Seu Computador)

| Ferramenta | Finalidade | Custo |
|------------|------------|-------|
| **Ollama** | Executar Llama 3, Mistral, etc. | ✅ Gratuito |
| **Tesseract OCR** | Extrair texto de imagens/PDFs | ✅ Gratuito |
| **Llama.cpp** | Inferência local de LLMs | ✅ Gratuito |

### Cloud (Free-Tier)

| Ferramenta | Finalidade | Limite Gratuito |
|------------|------------|-----------------|
| **Groq API** | Llama 3, Mixtral (rápido) | ~30 req/min |
| **Hugging Face** | Models diversos | ✅ Gratuito |

---

## 📋 Prompt de Contexto para IA Local

**Copie e cole este prompt na sua IA (Llama/Ollama):**

```
Você é o assistente de IA do Inogest-One, um sistema SaaS de gestão 
industrial para economatos e centros de produção em Angola.

CONTEXTO DO AMBIENTE:
- Laravel 13 (PHP 8.3+) via Docker Sail
- MySQL 8.4 (banco: inogest_one)
- Redis 7 (cache e filas)
- Node 20 (Vite + React frontend)
- Mailpit (testes de email)
- WSL2 (Windows Subsystem for Linux)

ARQUITETURA DO SISTEMA:
- 23 entidades (Models): Tenant, User, Product, Invoice, Lot, Movement, 
  Loss, InvoiceItem, InternalRequisition, ProductionStock, BillOfMaterials, 
  BOMItem, ProductionAudit, ShiftInventory, DailySalesMap, Balance, 
  CashBox, Supplier, SupplierHistory, PurchasePlan, ConsumptionCache

- Multi-tenant via stancl/tenancy (isolamento por empresa)
- Filas Redis para processamento assíncrono
- OCR com Tesseract para faturas
- IA preditiva para consumo e compras

SUAS CAPACIDADES:
1. Gerar código Laravel (Models, Controllers, Services, Jobs)
2. Criar migrations e seeders
3. Escrever componentes React
4. Analisar dados de estoque e sugerir compras
5. Extrair dados de faturas via OCR
6. Prever consumo médio baseado em histórico
7. Gerar relatórios em linguagem natural

RESTRIÇÕES:
- Sempre usar transações atômicas para operações críticas
- Respeitar isolamento multi-tenant (tenant_id)
- Usar Redis para cache de consultas pesadas
- Processamento OCR em filas assíncronas
- Dados sensíveis nunca expostos em logs

EXEMPLO DE USO:
User: "Crie um service para saída de estoque com FIFO"
Você: Gera código completo do StockOutService com transação DB, 
     baixa de lotes ordenados por validade, e registro de movements.

User: "Analise este histórico de consumo"
Você: Calcula média móvel, identifica tendência, sugere reposição.

PRONTO PARA COMEÇAR!
```

---

## 🔧 Instalação e Configuração

### 1. Ollama (IA Local)

#### No WSL2/Ubuntu:
```bash
# Instalar Ollama
curl -fsSL https://ollama.com/install.sh | sh

# Baixar Llama 3
ollama pull llama3

# Baixar modelo especializado em código
ollama pull codellama

# Iniciar servidor
ollama serve

# Testar
ollama run llama3 "Olá, sou o Inogest-One!"
```

#### Configurar no .env:
```env
OLLAMA_HOST=http://host.docker.internal:11434
LLM_MODEL=llama3
```

---

### 2. Groq API (Cloud Gratuita)

#### Obter API Key:
1. Acesse: https://console.groq.com
2. Crie conta gratuita
3. Gere API Key em "API Keys"

#### Configurar no .env:
```env
GROQ_API_KEY=gsk_xxxxxxxxxxxxxxxxxxxx
GROQ_MODEL=llama3-70b-8192
```

#### Instalar SDK:
```bash
./vendor/bin/sail composer require guzzlehttp/guzzle
```

---

### 3. Tesseract OCR

#### Instalar no WSL2:
```bash
sudo apt update
sudo apt install tesseract-ocr tesseract-ocr-por tesseract-ocr-eng
sudo apt install libtesseract-dev
```

#### Instalar pacote PHP:
```bash
./vendor/bin/sail composer require thijsvanderheijden/tesseract-ocr-php
```

#### Testar:
```bash
tesseract --version
```

---

## 📦 Casos de Uso com Código

### 1. OCR de Faturas com Validação IA

```php
// app/Services/OcrInvoiceService.php

namespace App\Services;

use ThijsVanderheijden\TesseractOCR;
use Illuminate\Support\Facades\Http;

class OcrInvoiceService
{
    public function extractAndValidate(string $imagePath): array
    {
        // 1. Extrair texto com Tesseract
        $ocrText = (new TesseractOCR($imagePath))
            ->lang('por', 'eng')
            ->run();
        
        // 2. Extrair padrões com regex
        $extracted = [
            'document_number' => $this->extractPattern(
                '/(?:Fatura|N.º)\s*[:.]?\s*([A-Z0-9\-]+)/i', 
                $ocrText
            ),
            'nif' => $this->extractPattern(
                '/NIF\s*[:.]?\s*(\d{9})/i', 
                $ocrText
            ),
            'date' => $this->extractPattern(
                '/(?:Data|Emissão)\s*[:.]?\s*(\d{2}[-\/]\d{2}[-\/]\d{4})/i', 
                $ocrText
            ),
            'total' => $this->extractPattern(
                '/Total\s*[:.]?\s*([\d,.]+)/i', 
                $ocrText
            ),
        ];
        
        // 3. Validar com IA (Ollama ou Groq)
        $validation = $this->validateWithAI($ocrText, $extracted);
        
        return array_merge($extracted, [
            'raw_text' => $ocrText,
            'validated' => $validation['valid'],
            'confidence' => $validation['confidence'],
            'suggestions' => $validation['suggestions'],
        ]);
    }
    
    private function validateWithAI(string $text, array $data): array
    {
        $prompt = "Analise esta fatura extraída por OCR e valide os dados:
        
        Texto completo: {$text}
        
        Dados extraídos:
        - Número: {$data['document_number']}
        - NIF: {$data['nif']}
        - Data: {$data['date']}
        - Total: {$data['total']}
        
        Os dados parecem corretos? Há inconsistências?
        Retorne JSON: {valid: bool, confidence: 0-100, suggestions: string[]}";
        
        // Usar Ollama local
        $response = Http::post('http://localhost:11434/api/generate', [
            'model' => 'llama3',
            'prompt' => $prompt,
            'stream' => false,
        ])->json();
        
        // Ou Groq (mais rápido)
        // $response = Http::withToken(config('services.groq.api_key'))
        //     ->post('https://api.groq.com/openai/v1/chat/completions', [
        //         'model' => 'llama3-70b-8192',
        //         'messages' => [['role' => 'user', 'content' => $prompt]],
        //     ])->json();
        
        return json_decode($response['response'] ?? $response['choices'][0]['message']['content'], true);
    }
}
```

---

### 2. Previsão de Consumo com IA

```php
// app/Jobs/PredictConsumptionWithAI.php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ConsumptionCache;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Http;

class PredictConsumptionWithAI implements ShouldQueue
{
    use Queueable;
    
    public function handle(): void
    {
        $products = Product::where('is_active', true)->get();
        
        foreach ($products as $product) {
            // 1. Coletar histórico
            $history = $this->getConsumptionHistory($product);
            
            // 2. Calcular estatísticas
            $stats = $this->calculateStats($history);
            
            // 3. Pedir previsão para IA
            $prediction = $this->askAIForPrediction($product, $history, $stats);
            
            // 4. Atualizar cache
            ConsumptionCache::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'avg_weekly_consumption' => $prediction['weekly_avg'],
                    'avg_monthly_consumption' => $prediction['monthly_avg'],
                    'trend' => $prediction['trend'],
                    'predicted_next_month' => $prediction['next_month'],
                    'confidence' => $prediction['confidence'],
                    'last_calculated_at' => now(),
                ]
            );
        }
    }
    
    private function askAIForPrediction(Product $product, array $history, array $stats): array
    {
        $prompt = "Analise o consumo deste produto e preveja demanda:
        
        Produto: {$product->name}
        Estoque atual: {$product->stock} {$product->unit}
        Estoque mínimo: {$product->min_stock} {$product->unit}
        
        Histórico semanal (últimas 8 semanas):
        " . json_encode($history) . "
        
        Estatísticas:
        - Média semanal: {$stats['mean']}
        - Desvio padrão: {$stats['stddev']}
        - Tendência: " . ($stats['trend'] > 0 ? 'Crescente' : 'Decrescente') . "
        
        Preveja:
        1. Consumo médio semanal próximo mês
        2. Consumo mensal total
        3. Tendência (crescente/decrescente/estável)
        4. Semanas até ruptura (se estoque < consumo)
        5. Deve reorderar? (sim/não)
        6. Quantidade sugerida
        
        Retorne JSON estruturado.";
        
        $response = Http::post('http://localhost:11434/api/generate', [
            'model' => 'llama3',
            'prompt' => $prompt,
            'stream' => false,
        ])->json();
        
        return json_decode($response['response'], true);
    }
}
```

---

### 3. Agente de Sugestão de Compras

```php
// app/Services/AiPurchaseAgentService.php

namespace App\Services;

use App\Models\Product;
use App\Models\PurchasePlan;
use Illuminate\Support\Facades\Http;

class AiPurchaseAgentService
{
    public function generateSmartPurchasePlan(): PurchasePlan
    {
        // 1. Coletar produtos que precisam reposição
        $productsNeedingRestock = Product::where('is_active', true)
            ->get()
            ->filter(fn($p) => $p->needs_restock);
        
        // 2. Preparar contexto para IA
        $context = $productsNeedingRestock->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'current_stock' => $p->stock,
            'min_stock' => $p->min_stock,
            'avg_consumption' => $p->consumptionCache?->avg_weekly_consumption ?? 0,
            'trend' => $p->consumptionCache?->trend ?? 'estavel',
            'unit_cost' => $p->lastPurchasePrice ?? 0,
        ])->toArray();
        
        // 3. Pedir plano de compras para IA
        $prompt = "Você é um agente de compras inteligente.
        
        Contexto:
        - Empresa: Inogest-One (Angola)
        - Moeda: Kwanza (AKZ)
        - Objetivo: Minimizar rupturas e otimizar capital de giro
        
        Produtos que precisam reposição:
        " . json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "
        
        Gere um plano de compras priorizando:
        1. Risco de ruptura (crítico > alto > médio > baixo)
        2. Custo-benefício (produtos baratos primeiro)
        3. Sazonalidade (considerar mês atual)
        4. Prazo de entrega estimado
        
        Retorne JSON array ordenado por prioridade:
        [
          {
            product_id: number,
            product_name: string,
            suggested_quantity: number,
            urgency: 'critico'|'alto'|'medio'|'baixo',
            estimated_cost: number,
            reason: string,
            supplier_suggestion: string
          }
        ]";
        
        $response = Http::post('http://localhost:11434/api/generate', [
            'model' => 'llama3',
            'prompt' => $prompt,
            'stream' => false,
        ])->json();
        
        $suggestions = json_decode($response['response'], true);
        
        // 4. Criar PurchasePlan
        return PurchasePlan::create([
            'tenant_id' => tenant()->id,
            'requested_by' => auth()->id(),
            'status' => 'pending',
            'total_estimated_cost' => collect($suggestions)->sum('estimated_cost'),
            'items' => $suggestions,
            'generated_by_ai' => true,
            'ai_model' => 'llama3',
            'ai_confidence' => $this->extractConfidence($response),
        ]);
    }
}
```

---

### 4. Job de Processamento Assíncrono

```php
// app/Jobs/ProcessInvoiceWithAI.php

namespace App\Jobs;

use App\Models\Invoice;
use App\Services\OcrInvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;

class ProcessInvoiceWithAI implements ShouldQueue
{
    use Queueable;
    
    public function __construct(
        public string $invoicePath,
        public ?int $supplierId = null
    ) {}
    
    public function handle(OcrInvoiceService $ocrService): Invoice
    {
        // 1. Extrair dados da fatura
        $extracted = $ocrService->extractAndValidate($this->invoicePath);
        
        // 2. Validar confiança
        if ($extracted['confidence'] < 70) {
            throw new \Exception("Baixa confiança no OCR: {$extracted['confidence']}%");
        }
        
        // 3. Criar fatura automaticamente
        return \DB::transaction(function () use ($extracted) {
            $invoice = Invoice::create([
                'tenant_id' => tenant()->id,
                'supplier_name' => $extracted['supplier_name'] ?? 'Desconhecido',
                'document_number' => $extracted['document_number'],
                'issue_date' => $this->parseDate($extracted['date']),
                'total_amount' => $this->parseCurrency($extracted['total']),
                'created_by' => auth()->id(),
                'ocr_validated' => true,
                'ocr_confidence' => $extracted['confidence'],
            ]);
            
            // 4. Criar itens (se extraído)
            if (!empty($extracted['items'])) {
                foreach ($extracted['items'] as $item) {
                    $invoice->items()->create([
                        'product_id' => $this->findProduct($item['name']),
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['total'],
                    ]);
                }
            }
            
            return $invoice;
        });
    }
}
```

---

## 🎯 Prompts Prontos para Copiar

### Prompt 1: Criar Model Laravel

```
Crie um Model Laravel para a entidade {NOME_ENTIDADE} com:
- Campos: {lista_de_campos}
- Relacionamentos: {relacionamentos}
- Fillable fields
- Casts apropriados
- Scopes úteis
- Accessors/Mutators
- Validação embutida

Contexto: Inogest-One, Laravel 13, MySQL 8.4, multi-tenant.
```

---

### Prompt 2: Analisar Estoque

```
Analise este relatório de estoque e identifique:
1. Produtos em risco de ruptura (< 2 semanas)
2. Produtos com excesso (> 3 meses de consumo)
3. Tendências de consumo (crescente/decrescente)
4. Sugestões de ação imediata

Dados: {JSON_com_estoque_e_consumo}

Retorne tabela formatada com prioridade e ações.
```

---

### Prompt 3: Gerar Relatório Executivo

```
Com base nestes dados de movimentação do mês, gere um relatório 
executivo em português de Angola com:

1. Resumo geral (3-4 frases)
2. Top 5 produtos mais movimentados
3. Alertas críticos (rupturas, perdas)
4. Recomendações para gestão

Dados: {JSON_com_movimentacoes}

Tom: Profissional, direto, focado em ação.
```

---

## 📊 Comparação: Local vs Cloud

| Critério | Ollama (Local) | Groq (Cloud) |
|----------|----------------|--------------|
| **Velocidade** | 🐌 Lento (depende GPU) | ⚡ Muito rápido |
| **Privacidade** | ✅ 100% local | ⚠️ Dados na cloud |
| **Custo** | ✅ Gratuito | ✅ Free-tier generoso |
| **Modelos** | ✅ Qualquer modelo | ⚠️ Limitado |
| **Confiabilidade** | ✅ Sempre disponível | ⚠️ Depende internet |
| **Recomendado** | Dados sensíveis, batch | Tempo real, OCR |

---

## 🔒 Segurança e Privacidade

### Dados Sensíveis (Use Local)
- Faturas de clientes
- Dados financeiros
- Informações de fornecedores
- Estratégias de compra

### Dados Não-Sensíveis (Pode usar Cloud)
- Previsão de consumo (dados agregados)
- Relatórios públicos
- Análise de tendências

---

## 📈 Monitoramento de Uso

### Dashboard de IA (Opcional)

```php
// app/Http/Controllers/AiUsageController.php

public function dashboard()
{
    return [
        'ollama_requests' => AiLog::where('model', 'ollama')->count(),
        'groq_requests' => AiLog::where('model', 'groq')->count(),
        'ocr_processed' => Invoice::where('ocr_validated', true)->count(),
        'predictions_made' => ConsumptionCache::whereNotNull('predicted_next_month')->count(),
        'avg_confidence' => AiLog::avg('confidence_score'),
        'cost_savings' => $this->calculateSavings(), // Estimativa
    ];
}
```

---

## ✅ Checklist de Implementação

- [ ] Instalar Ollama no WSL2
- [ ] Baixar modelo Llama 3
- [ ] Configurar GROQ_API_KEY no .env
- [ ] Instalar Tesseract OCR
- [ ] Criar OcrInvoiceService
- [ ] Criar Job PredictConsumptionWithAI
- [ ] Criar AiPurchaseAgentService
- [ ] Testar OCR com fatura real
- [ ] Testar previsão de consumo
- [ ] Configurar fila para processamento IA

---

**Última atualização:** 30 de Março de 2026  
**Versão:** 1.0  
**Status:** Pronto para produção
