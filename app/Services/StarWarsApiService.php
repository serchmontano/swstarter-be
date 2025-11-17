<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StarWarsApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('swapi.base_url');
    }

    public function fetchAll(string $resource): array
    {
        $allResults = [];
        $page = 1;
        $hasMore = true;

        Log::info("🌟 Fetching all {$resource} from SWAPI...");

        while ($hasMore) {
            try {
                $response = Http::timeout(30)->get("{$this->baseUrl}/{$resource}/", [
                    'page' => $page
                ]);

                if (!$response->successful()) {
                    Log::error("Failed to fetch {$resource} page {$page}: " . $response->status());
                    break;
                }

                $data = $response->json();

                if (isset($data['results']) && is_array($data['results'])) {
                    $allResults = array_merge($allResults, $data['results']);
                    Log::info("  ✓ Fetched page {$page}: " . count($data['results']) . ' items');
                }

                $hasMore = !empty($data['next']);
                $page++;
            } catch (\Exception $e) {
                Log::error("Error fetching {$resource} page {$page}: " . $e->getMessage());
                break;
            }
        }

        Log::info("✅ Total {$resource} fetched: " . count($allResults));
        return $allResults;
    }

    public function extractIdFromUrl(string $url): ?int
    {
        if (preg_match('/\/(\d+)\/$/', $url, $matches)) {
            return (int) $matches[1];
        }
        return null;
    }
}
