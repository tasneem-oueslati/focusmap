<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function suggestSteps(Request $request)
    {
        $request->validate([
            'goal_description' => 'required|string|max:500',
        ]);

        $key = env('OPENAI_API_KEY');
        if (! $key) {
            return response()->json([
                'error' => "La clé OPENAI_API_KEY n'est pas configurée dans le fichier .env.",
            ], 503);
        }

        $response = Http::withToken($key)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
            'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "Tu es un coach. Découpe l'objectif de l'utilisateur en étapes concrètes. "
                        . 'Réponds uniquement par une liste numérotée de 3 à 5 étapes courtes, en français.',
                ],
                ['role' => 'user', 'content' => $request->goal_description],
            ],
            'max_tokens' => 250,
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            return response()->json([
                'error' => "Le service d'IA n'a pas répondu. Vérifiez la clé et réessayez.",
            ], 502);
        }

        return response()->json([
            'suggestions' => $this->parseResponse((string) $response->json('choices.0.message.content')),
        ]);
    }

    private function parseResponse(string $text): array
    {
        $steps = [];
        foreach (explode("\n", trim($text)) as $line) {
            if (preg_match('/^\d+[\.\)]\s*(.+)/', trim($line), $matches)) {
                $steps[] = $matches[1];
            }
        }

        return array_slice($steps, 0, 5);
    }
}
