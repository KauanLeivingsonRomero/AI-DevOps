<?php

namespace App\Http\Controllers\Api\Agent;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HeartbeatController
{
    public function __invoke(Request $request): JsonResponse
    {
        $server = $request->attributes->get('server');

        $server->update([
            'last_seen_at' => now(),
            'status' => 'online',
        ]);

        return response()->json([
            'status' => 'ok',
            'server' => [
                'id' => $server->id,
                'name' => $server->name,
                'status' => $server->status,
                'last_seen_at' => $server->last_seen_at,
            ],
        ]);
    }
}
