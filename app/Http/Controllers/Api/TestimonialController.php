<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class TestimonialController extends Controller
{
    /**
     * Display a listing of active testimonials.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'api_testimonials_' . md5($request->fullUrl());

        $testimonials = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Testimonial::where('is_active', true);

            // Filter by minimum rating
            if ($request->filled('min_rating')) {
                $query->where('rating', '>=', (int) $request->input('min_rating'));
            }

            // Filter by exact rating
            if ($request->filled('rating')) {
                $query->where('rating', (int) $request->input('rating'));
            }

            $query->orderByDesc('rating')->orderByDesc('created_at');

            $perPage = $request->input('per_page', 10);
            return $query->paginate($perPage);
        });

        return TestimonialResource::collection($testimonials);
    }
}
