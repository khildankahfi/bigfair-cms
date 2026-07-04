<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AboutSectionResource;
use App\Models\AboutSection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class AboutSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $abouts = Cache::remember('api_abouts_active', 3600, function () {
            return AboutSection::where('is_active', true)->get();
        });

        return AboutSectionResource::collection($abouts);
    }
}
