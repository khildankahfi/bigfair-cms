<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HeroSectionResource;
use App\Models\HeroSection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class HeroSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $heroes = Cache::remember('api_heroes_active', 3600, function () {
            return HeroSection::where('is_active', true)->get();
        });

        return HeroSectionResource::collection($heroes);
    }
}
