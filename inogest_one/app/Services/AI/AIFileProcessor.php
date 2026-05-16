<?php

namespace App\Services\AI;

use App\Services\AIService;
use Illuminate\Support\Facades\Log;

class AIFileProcessor
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Processa um arquivo e retorna os dados estruturados para o sistema.
     */
    public function processSalesFile($filePath)
    {
        try {
            // Carrega o arquivo CSV usando fgetcsv para evitar mime_content_type() deprecated
            $rows = [];
            $handle = fopen($filePath, 'r');

            if (!$handle) {
                throw new \Exception("Não foi possível abrir o arquivo.");
            }

            // Detectar separador
            $firstLine = fgets($handle);
            rewind($handle);
            $separator = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

            while (($row = fgetcsv($handle, 0, $separator)) !== false) {
                $rows[] = $row;
            }
            fclose($handle);

            // Pega os cabeçalhos e as primeiras 20 linhas para análise
            $headers = $rows[0] ?? [];
            $sample = array_slice($rows, 0, 21);
            $sampleJson = json_encode($sample);
            $headersJson = json_encode($headers);

            // Solicita ao modelo que retorne preferencialmente os nomes dos cabeçalhos
            // como mapeamento (strings), mas pode devolver índices numéricos como fallback.
            $prompt = "Analise esta amostra de dados de um relatório de vendas (JSON). A primeira linha é o cabeçalho:

            Cabeçalho: {$headersJson}

            Amostra: {$sampleJson}

            Identifique as colunas e mapeie-as para os seguintes campos (retorne os nomes exatos do cabeçalho quando possível; se não souber, retorne o índice da coluna, começando em 0):
            - product_code (Código ou Artigo)
            - product_name (Descrição ou Nome)
            - quantity (Quantidade)
            - total_amount (Total)
            - cost_amount (Custo)
            - sale_date (Data, formato YYYY-MM-DD)

            Retorne APENAS um JSON com esta estrutura:
            {
                \"mapping\": {\"product_code\": \"nome_cabecalho_ou_indice\", \"product_name\": \"nome_cabecalho_ou_indice\", \"quantity\": \"nome_cabecalho_ou_indice\", \"total_amount\": \"nome_cabecalho_ou_indice\", \"sale_date\": \"nome_cabecalho_ou_indice\"},
                \"date_format\": \"formato detectado\",
                \"confidence\": 0-1
            }";

            // Tenta obter a resposta da IA (usará Groq se Gemini falhar)
            $response = $this->aiService->ask($prompt);

            $cleanJson = $this->extractJson($response);
            $mappingData = json_decode($cleanJson, true);

            if (!$mappingData || !isset($mappingData['mapping'])) {
                throw new \Exception("Falha ao obter mapeamento da IA: " . $response);
            }

            return $mappingData;

        } catch (\Exception $e) {
            Log::error("AIFileProcessor Error: " . $e->getMessage());
            throw $e;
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
