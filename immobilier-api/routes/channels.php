<?php
use Illuminate\Support\Facades\Broadcast;

// Canal privé pour les messages d'une conversation
Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    // Vérifier si l'utilisateur fait partie de la conversation
    return true; // ajouter une logique réelle si nécessaire
});

// Canal Presence pour les utilisateurs en ligne
Broadcast::channel('online', function ($user) {
    return ['id' => $user->id, 'name' => $user->name];
});
