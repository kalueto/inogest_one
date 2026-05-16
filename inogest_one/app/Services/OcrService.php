<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Log;
use App\Services\AIService;

class OcrService
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function processInvoice($imagePath)
    {
        try {
            // 1. Configurar o OCR
            $ocr = new TesseractOCR($imagePath);
            $ocr->executable(config('services.tesseract.path'));
            $ocr->lang(config('services.tesseract.lang', 'por')); 

            $textBruto = $ocr->run();

            if (empty($textBruto)) {
                return ['error' => 'Não foi possível extrair texto da imagem.'];
            }

            // 2. Usar AIService para estruturar os dados (tentará Groq/Gemini se Ollama falhar)
            $prompt = "Analise este texto de OCR de uma fatura e retorne APENAS um JSON estruturado. 
                       Texto: {$textBruto}
                       Campos: {empresa, nif, data, total_kz, itens: [{descricao, qtd, preco}]}";

            $response = $this->aiService->ask($prompt);

            return json_decode($this->extractJson($response), true) ?? ['raw_text' => $textBruto, 'ai_response' => $response];

        } catch (\Exception $e) {
            Log::error("Erro no OCR Inogest: " . $e->getMessage());
            return ['error' => 'Falha técnica no processamento da fatura: ' . $e->getMessage()];
        }
    }

    private function extractJson($text)
    {
        if (preg_match('/\{.*\}/s', $text, $matches)) {
            return $matches[0];
        }
        return $text;
    }
}