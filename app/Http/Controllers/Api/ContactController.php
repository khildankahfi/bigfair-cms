<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;

class ContactController extends Controller
{
    /**
     * Display the global contact information.
     */
    public function index(): ContactResource
    {
        $contact = Cache::remember('api_contact', 86400, function () {
            return Contact::first() ?? new Contact();
        });

        return new ContactResource($contact);
    }
}
