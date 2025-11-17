<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    protected $fillable = [
        'top_queries',
        'avg_response_time_ms',
        'popular_hours',
        'resource_distribution',
        'total_searches',
        'computed_at',
    ];

    protected $casts = [
        'top_queries' => 'array',
        'popular_hours' => 'array',
        'resource_distribution' => 'array',
        'avg_response_time_ms' => 'float',
        'total_searches' => 'integer',
        'computed_at' => 'datetime',
    ];
}
