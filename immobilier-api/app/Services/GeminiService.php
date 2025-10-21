<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class GeminiService
{
    private $client;
    private $apiKey;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com/v1beta/',
        ]);

        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function sendMessage(string $message)
{
    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
    ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=" . env('GEMINI_API_KEY'), [
        'contents' => [
            [
                'parts' => [
                    ['text' => $message]
                ]
            ]
        ]
    ]);

    if ($response->failed()) {
        return ['error' => $response->body()];
    }

    $result = $response->json();

    return [
        'reply' => $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Pas de réponse'
    ];
}

}
