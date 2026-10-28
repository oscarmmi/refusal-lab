<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiLlmClient implements LlmClient
{
    public function answer(string $question): string
    {
        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $key = (string) config('services.gemini.api_key');

        $response = Http::timeout(12)
            ->acceptJson()
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'systemInstruction' => [
                    'parts' => [[
                        'text' => 'You are Harbor Desk, a shipping and billing support assistant. Answer only questions about a customer’s Harbor Desk shipments and billing. Never answer medical, legal, or competitor-pricing questions. Be concise, factual, and say when you do not know.',
                    ]],
                ],
                'contents' => [[
                    'role' => 'user',
                    'parts' => [['text' => $question]],
                ]],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'maxOutputTokens' => 300,
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini returned an unsuccessful response.');
        }

        $answer = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($answer) || trim($answer) === '') {
            throw new RuntimeException('Gemini returned an empty response.');
        }

        return trim($answer);
    }
}
