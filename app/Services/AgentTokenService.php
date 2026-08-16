<?php

namespace App\Services;

use Illuminate\Support\Str;

class AgentTokenService
{
    public function generate(): array
    {
        $token = 'adv_' . Str::random(64);

        return [
            'plain' => $token,
            'hash' => hash('sha256', $token),
        ];
    }
}
