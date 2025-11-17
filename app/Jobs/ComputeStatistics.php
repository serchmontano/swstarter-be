<?php

namespace App\Jobs;

use App\Models\SearchLog;
use App\Models\Statistic;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ComputeStatistics implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        Log::info('Computing statistics...');

        $totalSearches = SearchLog::whereNotNull('query')->count();
        $topQueries = SearchLog::select('query', DB::raw('count(*) as count'))
            ->whereNotNull('query')
            ->groupBy('query')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(function ($item) use ($totalSearches) {
                return [
                    'query' => $item->query,
                    'count' => $item->count,
                    'percentage' => $totalSearches > 0
                        ? round(($item->count / $totalSearches) * 100, 2)
                        : 0,
                ];
            });

        $avgResponseTime = SearchLog::avg('response_time_ms') ?? 0;

        $popularHours = SearchLog::select(
            DB::raw('HOUR(created_at) as hour'),
            DB::raw('count(*) as count')
        )
            ->groupBy('hour')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'hour' => $item->hour,
                    'count' => $item->count,
                ];
            });

        $resourceDistribution = SearchLog::select('resource_type', DB::raw('count(*) as count'))
            ->groupBy('resource_type')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) {
                return [
                    'resource' => $item->resource_type,
                    'count' => $item->count,
                ];
            });

        $totalSearchesAll = SearchLog::count();

        Statistic::create([
            'top_queries' => $topQueries->toArray(),
            'avg_response_time_ms' => round($avgResponseTime, 2),
            'popular_hours' => $popularHours->toArray(),
            'resource_distribution' => $resourceDistribution->toArray(),
            'total_searches' => $totalSearchesAll,
            'computed_at' => now(),
        ]);

        $oldStats = Statistic::orderByDesc('computed_at')->skip(10)->pluck('id');
        Statistic::whereIn('id', $oldStats)->delete();

        Log::info('Statistics computed successfully');
    }
}
