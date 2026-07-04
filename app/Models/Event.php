<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'featured' => 'boolean',
        'date' => 'date',
        // time doesn't necessarily need a cast, but string is fine
    ];

    public function speakers()
    {
        return $this->belongsToMany(Speaker::class);
    }
}
