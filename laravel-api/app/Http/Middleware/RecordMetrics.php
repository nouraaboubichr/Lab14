<?php

namespace App\Http\Middleware;

use App\Services\Metrics;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecordMetrics
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('metrics')) {
            return $next($request);
        }

        $start = microtime(true);
        $sql = ['count' => 0, 'time' => 0];
        DB::listen(function ($query) use (&$sql) {
            $sql['count']++;
            $sql['time'] += $query->time / 1000;
        });

        $response = $next($request);
        $status = $response->getStatusCode();

        Metrics::add([
            "http_requests_total{status=\"$status\"}" => 1,
            'http_request_duration_seconds_count' => 1,
            'http_request_duration_seconds_sum' => microtime(true) - $start,
            'db_query_duration_seconds_count' => $sql['count'],
            'db_query_duration_seconds_sum' => $sql['time'],
        ]);
        if (! app()->runningUnitTests()) {
            file_put_contents('php://stderr', json_encode(['method' => $request->method(), 'status' => $status])."\n");
        }

        return $response;
    }
}
