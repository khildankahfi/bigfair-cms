<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TestimonialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'position'  => $this->position,
            'company'   => $this->company,
            'photo_url' => $this->photo ? Storage::url($this->photo) : null,
            'rating'    => $this->rating,
            'comment'   => $this->comment,
        ];
    }
}
