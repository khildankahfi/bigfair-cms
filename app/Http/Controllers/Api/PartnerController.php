<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PartnerResource;
use App\Models\Partner;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class PartnerController extends Controller
{
    /**
     * Display a listing of active partners.
     */
    public function index(): AnonymousResourceCollection
    {
        $partners = Cache::remember('api_partners_active', 3600, function () {
            return Partner::where('is_active', true)->orderBy('name')->get();
        });

        return PartnerResource::collection($partners);
    }
}
