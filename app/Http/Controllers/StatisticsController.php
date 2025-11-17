<?php

namespace App\Http\Controllers;

use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index()
    {
        $statistics = Statistic::latest('computed_at')->first();

        if (!$statistics) {
            return response()->json([
                'success' => false,
                'message' => 'No statistics available yet. They will be computed every 5 minutes.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'top_queries' => $statistics->top_queries,
                'avg_response_time_ms' => $statistics->avg_response_time_ms,
                'popular_hours' => $statistics->popular_hours,
                'resource_distribution' => $statistics->resource_distribution,
                'total_searches' => $statistics->total_searches,
                'computed_at' => $statistics->computed_at->toISOString(),
            ],
        ]);
    }
}
