<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SpeakerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'photo_url' => $this->photo ? Storage::url($this->photo) : null,
            'position' => $this->position,
            'company' => $this->company,
            'biography' => $this->biography,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'events' => EventResource::collection($this->whenLoaded('events')),
        ];
    }
}
