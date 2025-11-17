<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'SWStarter API',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/starwars/resources' => 'List available resources',
            'GET /api/starwars/{resource}' => 'Search resources',
            'GET /api/starwars/{resource}/{id}' => 'Get resource by ID',
            'GET /api/statistics' => 'Get search statistics',
        ],
    ]);
});
