<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
             'scheduled_at' => $this->scheduled_at?->toIso8601String(),
             'status'      => $this->status,
            'property'    => [
                'id' => $this->property->id,
                'title' => $this->property->title,
            ],
            'client'      => [
                'id' => $this->client->id,
                'name' => $this->client->name,
            ],
        ];
    }
}
