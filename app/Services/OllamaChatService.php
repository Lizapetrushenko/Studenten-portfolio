<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaChatService
{
    public function answer(array $messages): string
    {
        $response = Http::acceptJson()
            ->asJson()
            ->timeout(120)
            ->post(rtrim(config('services.ollama.url'), '/').'/api/chat', [
                'model' => config('services.ollama.model'),
                'messages' => $messages,
                'stream' => false,
            ]);

        if ($response->failed()) {
            $error = (string) $response->json('error');
            if ($response->status() === 404 && str_contains(strtolower($error), 'model')) {
                throw new RuntimeException('Het Ollama-model "'.config('services.ollama.model').'" is niet geïnstalleerd. Voer `ollama pull '.config('services.ollama.model').'` uit.');
            }

            throw new RuntimeException('Ollama antwoordde met HTTP '.$response->status().'. Controleer de lokale Ollama-server.');
        }

        $answer = $response->json('message.content');
        if (! is_string($answer) || trim($answer) === '') {
            throw new RuntimeException('Ollama stuurde geen antwoordtekst terug.');
        }

        return trim($answer);
    }
}
