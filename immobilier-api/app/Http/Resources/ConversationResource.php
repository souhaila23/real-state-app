<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
     public function toArray($request): array {
        return [
            'id' => $this->id,
            'agent' => $this->agent->name,
            'client' => $this->client->name,
            'messages' => MessageResource::collection($this->messages),
        ];
    }
}
