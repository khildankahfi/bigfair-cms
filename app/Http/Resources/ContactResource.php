<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'email'       => $this->email,
            'phone'       => $this->phone,
            'whatsapp'    => $this->whatsapp,
            'instagram'   => $this->instagram,
            'linkedin'    => $this->linkedin,
            'address'     => $this->address,
            'google_maps' => $this->google_maps,
        ];
    }
}
