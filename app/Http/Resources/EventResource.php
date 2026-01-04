<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        return [
        'title' => $this->title,
        'description' => $this->description,
        'event_date' => $this->event_date,
        'time' => $this->time,
        'location' => $this->location,
        'capacity' => $this->capacity,
        'status' => $this->status,
        ];
    }
}
