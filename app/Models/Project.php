<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'image',
        'url',
        'tech'
    ];

    // Optionally cast tech as array if stored json
    protected $casts = [
        'tech' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
