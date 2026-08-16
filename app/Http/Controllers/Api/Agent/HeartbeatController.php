<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Requests\Agent\HeartbeatRequest;
use Illuminate\Http\JsonResponse;

class HeartbeatController
{
    public function __invoke(HeartbeatRequest $request): JsonResponse
    {
        $server = $request->attributes->get('server');

        $data = $request->validated();

        $server->update([
            'hostname' => $data['hostname'] ?? $server->hostname,
            'cpu_cores' => $data['cpu_cores'] ?? $server->cpu_cores,
            'last_seen_at' => now(),
            'status' => 'online',
        ]);

        return response()->json([
            'status' => 'ok',
            'server' => [
                'id' => $server->id,
                'name' => $server->name,
                'hostname' => $server->hostname,
                'cpu_cores' => $server->cpu_cores,
                'status' => $server->status,
                'last_seen_at' => $server->last_seen_at,
            ],
        ]);
    }
}
