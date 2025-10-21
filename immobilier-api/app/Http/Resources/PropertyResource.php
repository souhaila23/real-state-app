<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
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
            'title'       => $this->title,
            'address'     => $this->address,
            'size'        => $this->size,
            'bedrooms'    => $this->bedrooms,
            'bathrooms'   => $this->bathrooms,
            'price'       => $this->price,
            'image'       => $this->image ? url('storage/' . $this->image) : null,
            'description' => $this->description,
            'type'        => $this->type,
            'status'      => $this->status,

            // Sécuriser l'accès à l'agent
            'agent'       => $this->agent ? [
                'id'    => $this->agent->id,
                'name'  => $this->agent->name,
                'email' => $this->agent->email,
            ] : null,

            'created_at'  => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
