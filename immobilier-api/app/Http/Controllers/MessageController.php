<?php
use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Envoyer un message
    public function sendMessage(SendMessageRequest $request)
    {
        try {
            $message = Message::create([
                'conversation_id' => $request->conversation_id,
                'sender_id' => $request->user()->id,
                'content' => $request->content,
            ]);

            // Émettre l'événement Pusher
            broadcast(new MessageSent($message))->toOthers();

            return (new MessageResource($message))->response()->setStatusCode(201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'envoi du message', 'message' => $e->getMessage()], 500);
        }
    }

    // Récupérer les messages d'une conversation
    public function getMessages(Request $request, $conversationId)
    {
        try {
            $messages = Message::where('conversation_id', $conversationId)->orderBy('created_at')->get();
            return MessageResource::collection($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la récupération des messages', 'message' => $e->getMessage()], 500);
        }
    }
}
