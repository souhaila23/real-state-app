<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Session;

class ChatController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        // Récupérer l'historique depuis la session (ou DB)
        $conversation = Session::get('chat_history', []);

        // Si déjà 5 messages, bloquer
        if (count($conversation) >= 5) {
            return response()->json([
                'error' => 'La conversation est limitée à 5 messages.'
            ], 403);
        }

        // Ajouter le message du client
        $conversation[] = ['role' => 'client', 'text' => $request->message];

        // Construire le prompt avec restriction sur l’immobilier
        $prompt = "Tu es un agent immobilier. 
        Tu ne dois répondre qu’aux sujets liés à l’immobilier 
        (achat, vente, location, visites, budget, localisation, etc.).
        Pose des questions au client pour mieux comprendre ses besoins.
        
        Historique :
        " . collect($conversation)->map(fn($m) => $m['role'] . ': ' . $m['text'])->implode("\n") . "
        
        Réponds comme un agent immobilier professionnel :";

        // Envoyer à Gemini
        $result = $this->gemini->sendMessage($prompt);
        dd($result);


        $reply = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Pas de réponse';

        // Ajouter la réponse du bot
        $conversation[] = ['role' => 'agent', 'text' => $reply];

        // Sauvegarder dans session
        Session::put('chat_history', $conversation);

        return response()->json([
            'reply' => $reply,
            'remaining' => 5 - count($conversation) // messages restants
        ]);
    }
}
