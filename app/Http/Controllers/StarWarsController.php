<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Person;
use App\Models\SearchLog;
use Illuminate\Http\Request;

class StarWarsController extends Controller
{
    public function resources()
    {
        return response()->json([
            'success' => true,
            'resources' => config('swapi.enabled_resources'),
        ]);
    }

    public function search(Request $request, string $resource)
    {
        $request->validate([
            'query' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);

        if (!in_array($resource, config('swapi.enabled_resources'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid resource type',
            ], 400);
        }

        $startTime = microtime(true);
        $query = $request->query('query');
        $perPage = 10;

        try {
            $results = $this->performSearch($resource, $query, $perPage);
            $responseTime = (microtime(true) - $startTime) * 1000;

            SearchLog::create([
                'resource_type' => $resource,
                'query' => $query,
                'response_time_ms' => (int) $responseTime,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'count' => $results->total(),
                'results' => $results->items(),
                'pagination' => [
                    'current_page' => $results->currentPage(),
                    'per_page' => $results->perPage(),
                    'total' => $results->total(),
                    'last_page' => $results->lastPage(),
                ],
                'meta' => [
                    'resource' => $resource,
                    'query' => $query,
                    'response_time_ms' => (int) $responseTime,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, string $resource, int $id)
    {
        if (!in_array($resource, config('swapi.enabled_resources'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid resource type',
            ], 400);
        }

        $startTime = microtime(true);
        try {
            $result = $this->findById($resource, $id);

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resource not found',
                ], 404);
            }

            $responseTime = (microtime(true) - $startTime) * 1000;

            SearchLog::create([
                'resource_type' => $resource,
                'resource_id' => $id,
                'response_time_ms' => (int) $responseTime,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'result' => $result,
                'meta' => [
                    'resource' => $resource,
                    'id' => $id,
                    'response_time_ms' => (int) $responseTime,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function batch(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer',
            'resource_type' => 'required|string',
        ]);

        $ids = $request->input('ids');
        $resourceType = $request->input('resource_type');

        if (!in_array($resourceType, config('swapi.enabled_resources'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid resource type',
            ], 400);
        }

        try {
            $model = $this->getModel($resourceType);
            $results = $model::whereIn('id', $ids)->get();

            $nameField = $resourceType === 'films' ? 'title' : 'name';

            $formattedResults = $results->map(function ($item) use ($nameField, $resourceType) {
                return [
                    'id' => $item->id,
                    'name' => $item->$nameField ?? null,
                    'resource_type' => $resourceType,
                ];
            });

            return response()->json([
                'success' => true,
                'count' => $formattedResults->count(),
                'results' => $formattedResults,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching resources',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function performSearch(string $resource, ?string $query, int $perPage)
    {
        $model = $this->getModel($resource);
        $queryBuilder = $model::query();

        if ($query) {
            $nameField = $resource === 'films' ? 'title' : 'name';
            $queryBuilder->where($nameField, 'LIKE', "%{$query}%");
        }

        return $queryBuilder->paginate($perPage);
    }

    private function findById(string $resource, int $id)
    {
        $model = $this->getModel($resource);
        return $model::find($id);
    }

    private function getModel(string $resource)
    {
        return match ($resource) {
            'people' => Person::class,
            'films' => Film::class,
            default => throw new \Exception('Invalid resource'),
        };
    }
}
