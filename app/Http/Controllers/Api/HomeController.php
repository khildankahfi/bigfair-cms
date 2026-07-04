<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\AboutSection;
use App\Models\Event;
use App\Models\Testimonial;
use App\Models\Setting;
use App\Models\Contact;
use App\Http\Resources\HeroSectionResource;
use App\Http\Resources\AboutSectionResource;
use App\Http\Resources\EventResource;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\SettingResource;
use App\Http\Resources\ContactResource;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Display a comprehensive payload for the landing page.
     * Cached for 1 hour to ensure high performance.
     */
    public function index()
    {
        // Fetch Active Hero
        $hero = HeroSection::where('is_active', true)->latest()->first();

        // Fetch Active About
        $about = AboutSection::where('is_active', true)->latest()->first();

        // Fetch 3 upcoming featured events
        $featuredEvents = Event::where('status', 'published')
            ->where('featured', true)
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        // Fetch 5 best testimonials
        $testimonials = Testimonial::where('is_active', true)
            ->orderByDesc('rating')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // Global configurations
        $settings = Setting::first();
        $contact = Contact::first();

        return response()->json([
            'hero'         => $hero ? new HeroSectionResource($hero) : null,
            'about'        => $about ? new AboutSectionResource($about) : null,
            'events'       => EventResource::collection($featuredEvents),
            'testimonials' => TestimonialResource::collection($testimonials),
            'settings'     => $settings ? new SettingResource($settings) : null,
            'contact'      => $contact ? new ContactResource($contact) : null,
        ]);
    }
}
