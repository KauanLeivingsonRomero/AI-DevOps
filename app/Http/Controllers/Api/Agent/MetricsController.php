<?php

namespace App\Http\Controllers\Api\Agent;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsController
{
    public function __invoke(Request $request): JsonResponse
    {
        $server = $request->attributes->get('server');

        $data = $request->validate([
            'cpu_percent' => ['required', 'numeric', 'min:0'],
            'memory_percent' => ['required', 'numeric', 'between:0,100'],
            'disk_percent' => ['required', 'numeric', 'between:0,100'],
            'load_1m' => ['nullable', 'numeric', 'min:0'],
        ]);

        $metric = $server->metrics()->create([
            ...$data,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'status' => 'ok',
            'metric' => [
                'id' => $metric->id,
                'recorded_at' => $metric->recorded_at,
            ],
        ]);
    }
}
