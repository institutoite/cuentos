<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;

class OpenAIController extends Controller
{
    public function ping()
    {
        $apiKey = Config::get('services.openai.key');
        if (!$apiKey) {
            return new JsonResponse([
                'ok' => false,
                'error' => 'Falta OPENAI_API_KEY en .env'
            ], 500);
        }

        $model = Config::get('openai.model', 'gpt-4o-mini');
        $temperature = (float) Config::get('openai.temperature', 0.8);

        try {
            $response = Http::timeout(20)->withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'Eres un asistente de verificación.'],
                    ['role' => 'user', 'content' => 'Responde exactamente: OK']
                ],
                'temperature' => $temperature,
            ]);

            if ($response->failed()) {
                return new JsonResponse([
                    'ok' => false,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ], $response->status());
            }

            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? null;

            return new JsonResponse([
                'ok' => true,
                'reply' => $reply,
                'model' => $data['model'] ?? $model,
                'usage' => $data['usage'] ?? null,
            ], 200);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'ok' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
