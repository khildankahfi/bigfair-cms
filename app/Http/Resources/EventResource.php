<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class EventResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'thumbnail_url' => $this->thumbnail ? Storage::url($this->thumbnail) : null,
            'banner_url' => $this->banner ? Storage::url($this->banner) : null,
            'description' => $this->description,
            'date' => $this->date ? $this->date->format('Y-m-d') : null,
            'time' => $this->time,
            'location' => $this->location,
            'google_maps_url' => $this->google_maps_url,
            'registration_url' => $this->registration_url,
            'category' => $this->category,
            'status' => $this->status,
            'featured' => $this->featured,
            'created_at' => $this->created_at,
        ];
    }
}
