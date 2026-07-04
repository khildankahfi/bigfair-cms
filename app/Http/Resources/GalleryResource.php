<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GalleryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'slug'            => $this->slug,
            'description'     => $this->description,
            'cover_image_url' => $this->cover_image ? Storage::url($this->cover_image) : null,
            'sort_order'      => $this->sort_order,
            'event'           => $this->whenLoaded('event', fn () => [
                'id'    => $this->event->id,
                'title' => $this->event->title,
                'slug'  => $this->event->slug,
            ]),
            'images'          => GalleryImageResource::collection($this->whenLoaded('images')),
            'images_count'    => $this->when(!$this->relationLoaded('images'), fn () => $this->images_count),
        ];
    }
}
