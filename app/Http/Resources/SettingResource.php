<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'site_name'            => $this->site_name,
            'logo_url'             => $this->logo ? Storage::url($this->logo) : null,
            'favicon_url'          => $this->favicon ? Storage::url($this->favicon) : null,
            'primary_color'        => $this->primary_color,
            'footer_text'          => $this->footer_text,
            'seo_meta_title'       => $this->seo_meta_title,
            'seo_meta_description' => $this->seo_meta_description,
        ];
    }
}
