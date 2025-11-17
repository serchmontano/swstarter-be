<?php

namespace App\Console\Commands;

use App\Models\Film;
use App\Models\Person;
use App\Services\StarWarsApiService;
use Illuminate\Console\Command;

class SyncStarWarsData extends Command
{
    protected $signature = 'swapi:sync {resources?* : Resources to sync (people, films). Leave empty to sync enabled resources} {--force : Force sync even if data exists}';
    protected $description = 'Sync Star Wars data from SWAPI to local database';

    private StarWarsApiService $swapiService;

    public function __construct(StarWarsApiService $swapiService)
    {
        parent::__construct();
        $this->swapiService = $swapiService;
    }

    public function handle()
    {
        $this->info('🌟 Starting SWAPI Sync...');

        $requestedResources = $this->argument('resources');
        $resourcesToSync = empty($requestedResources)
            ? config('swapi.enabled_resources')
            : $requestedResources;

        foreach ($resourcesToSync as $resource) {
            if (!$this->isValidResource($resource)) {
                $this->error("❌ Invalid resource: {$resource}");
                continue;
            }

            $this->info("\n📥 Syncing {$resource}...");
            $this->syncResource($resource);
        }

        $this->info("\n✨ Sync completed!");
        return 0;
    }

    private function isValidResource(string $resource): bool
    {
        return in_array($resource, ['people', 'films']);
    }

    private function syncResource(string $resource)
    {
        $data = $this->swapiService->fetchAll($resource);

        if (empty($data)) {
            $this->warn("⚠️  No data found for {$resource}");
            return;
        }

        $progressBar = $this->output->createProgressBar(count($data));
        $progressBar->start();

        $synced = 0;
        foreach ($data as $item) {
            $id = $this->swapiService->extractIdFromUrl($item['url']);

            if (!$id) {
                $this->warn("\n⚠️  Could not extract ID from URL: {$item['url']}");
                continue;
            }

            if ($resource === 'people') {
                Person::updateOrCreate(
                    ['id' => $id],
                    [
                        'name' => $item['name'],
                        'height' => $item['height'],
                        'mass' => $item['mass'],
                        'hair_color' => $item['hair_color'],
                        'skin_color' => $item['skin_color'],
                        'eye_color' => $item['eye_color'],
                        'birth_year' => $item['birth_year'],
                        'gender' => $item['gender'],
                        'homeworld' => $item['homeworld'],
                        'films' => $item['films'],
                        'species' => $item['species'],
                        'vehicles' => $item['vehicles'],
                        'starships' => $item['starships'],
                        'url' => $item['url'],
                    ]
                );
            } elseif ($resource === 'films') {
                Film::updateOrCreate(
                    ['id' => $id],
                    [
                        'title' => $item['title'],
                        'episode_id' => $item['episode_id'],
                        'opening_crawl' => $item['opening_crawl'],
                        'director' => $item['director'],
                        'producer' => $item['producer'],
                        'release_date' => $item['release_date'],
                        'characters' => $item['characters'],
                        'planets' => $item['planets'],
                        'starships' => $item['starships'],
                        'vehicles' => $item['vehicles'],
                        'species' => $item['species'],
                        'url' => $item['url'],
                    ]
                );
            }

            $synced++;
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->info("\n✅ Synced {$synced} {$resource}");
    }
}
