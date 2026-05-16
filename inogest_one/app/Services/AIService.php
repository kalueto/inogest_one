<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Tenta perguntar à IA usando o melhor provedor disponível.
     * Ordem de preferência: Gemini -> Groq -> Ollama
     */
    public function ask(string $prompt, ?string $provider = null)
    {
        if ($provider) {
            return $this->callProvider($provider, $prompt);
        }

        // Tenta Gemini primeiro
        if (config('services.gemini.key')) {
            $response = $this->askGemini($prompt);
            if (!str_contains($response, 'Erro')) return $response;
        }

        // Tenta Groq segundo
        if (config('services.groq.key')) {
            $response = $this->askGroq($prompt);
            if (!str_contains($response, 'Erro')) return $response;
        }

        // Fallback para Ollama
        return $this->askOllama($prompt);
    }

    private function callProvider(string $provider, string $prompt)
    {
        return match ($provider) {
            'gemini' => $this->askGemini($prompt),
            'groq'   => $this->askGroq($prompt),
            'ollama' => $this->askOllama($prompt),
            default  => $this->askOllama($prompt),
        };
    }

    private function askOllama($prompt)
    {
        try {
            $response = Http::timeout(60)->post(config('services.ollama.url') . '/api/generate', [
                'model' => config('services.ollama.model'),
                'prompt' => $prompt,
                'stream' => false,
            ]);

            return json_decode($response->body(), true)['response'] ?? "Erro na resposta da IA Local.";
        } catch (\Exception $e) {
            Log::error("Ollama Offline: " . $e->getMessage());
            return "Erro ao conectar com IA Local.";
        }
    }

    private function askGroq($prompt)
    {
        try {
            $response = Http::withoutVerifying()
                ->withToken(config('services.groq.key'))
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => config('services.groq.model'),
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'] ?? "Resposta vazia do Groq.";
            }

            Log::error("Groq Error: " . $response->status() . " - " . $response->body());
            return "Erro na resposta da Cloud (Groq).";
        } catch (\Exception $e) {
            Log::error("Groq Exception: " . $e->getMessage());
            return "Erro ao conectar com Groq.";
        }
    }

    private function askGemini($prompt)
    {
        try {
            $key = config('services.gemini.key');
            $model = config('services.gemini.model');
            
            $response = Http::withoutVerifying()
                ->post("https://generativelanguage.googleapis.com/v1/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Resposta vazia do Gemini.";
            }

            Log::error("Gemini Error: " . $response->status() . " - " . $response->body());
            return "Erro na resposta do Gemini (HTTP " . $response->status() . ").";
        } catch (\Exception $e) {
            Log::error("Gemini Exception: " . $e->getMessage());
            return "Erro ao conectar com Gemini.";
        }
    }
}