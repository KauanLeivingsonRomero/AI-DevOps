<?php

namespace App\Http\Middleware;

use App\Models\Server;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAgent
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Agent token is required.',
            ], 401);
        }

        $tokenHash = hash('sha256', $token);

        $server = Server::where('agent_token_hash', $tokenHash)->first();

        if (!$server) {
            return response()->json([
                'message' => 'Invalid agent token.',
            ], 401);
        }

        $request->attributes->set('server', $server);

        return $next($request);
    }
}
