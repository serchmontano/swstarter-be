<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'id',
        'title',
        'episode_id',
        'opening_crawl',
        'director',
        'producer',
        'release_date',
        'characters',
        'planets',
        'starships',
        'vehicles',
        'species',
        'url',
    ];

    protected $casts = [
        'characters' => 'array',
        'planets' => 'array',
        'starships' => 'array',
        'vehicles' => 'array',
        'species' => 'array',
        'release_date' => 'date',
    ];
}
