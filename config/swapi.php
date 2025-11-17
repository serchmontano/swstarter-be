<?php

return [
    'base_url' => env('SWAPI_BASE_URL', 'https://swapi.dev/api'),
    
    'enabled_resources' => explode(',', env('SWAPI_ENABLED_RESOURCES', 'people,films')),
    
    'resources' => [
        'people' => [
            'endpoint' => 'people',
            'name_field' => 'name',
            'searchable_fields' => ['name', 'birth_year', 'gender'],
        ],
        'films' => [
            'endpoint' => 'films',
            'name_field' => 'title',
            'searchable_fields' => ['title', 'director', 'producer', 'opening_crawl'],
        ],
    ],
    
    'cache_ttl' => 3600,
];