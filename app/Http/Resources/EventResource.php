<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'description' => $this->description,
            'price' => $this->price == 0 ? 'free' : $this->price,
            'guest_count' => $this->guest_count,
            'event_date' => $this->event_date,
            'created' => $this->created_at,
        ];
    }
}
