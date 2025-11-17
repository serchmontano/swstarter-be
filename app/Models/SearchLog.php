<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    protected $fillable = [
        'resource_type',
        'query',
        'resource_id',
        'response_time_ms',
        'ip_address',
    ];

    protected $casts = [
        'response_time_ms' => 'integer',
        'resource_id' => 'integer',
    ];
}
