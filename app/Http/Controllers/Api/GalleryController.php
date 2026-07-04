<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class GalleryController extends Controller
{
    /**
     * Display a listing of active galleries with filtering and sorting.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'api_galleries_' . md5($request->fullUrl());

        $galleries = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Gallery::where('is_active', true)
                ->withCount('images');

            // Filter by associated event
            if ($request->filled('event_id')) {
                $query->where('event_id', $request->input('event_id'));
            }

            // Search by title or description
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'sort_order'); // sort_order | created_at
            $sortDir = $request->input('sort_dir', 'asc');
            $query->orderBy($sortBy, $sortDir);

            // Eager load event (but NOT images in listing for performance)
            $query->with('event');

            $perPage = $request->input('per_page', 12);
            return $query->paginate($perPage);
        });

        return GalleryResource::collection($galleries);
    }

    /**
     * Display a single gallery with all images (sorted by sort_order).
     */
    public function show(Gallery $gallery): GalleryResource
    {
        $cacheKey = "api_gallery_{$gallery->id}";

        $cachedGallery = Cache::remember($cacheKey, 3600, function () use ($gallery) {
            $gallery->load(['event', 'images' => fn ($q) => $q->orderBy('sort_order')]);
            return $gallery;
        });

        return new GalleryResource($cachedGallery);
    }
}
