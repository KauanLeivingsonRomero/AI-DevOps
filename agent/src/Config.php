<?php

namespace AiDevOps\Agent;

use Dotenv\Dotenv;
use RuntimeException;

class Config
{
    public function __construct()
    {
        $dotenv = Dotenv::createImmutable(dirname(__DIR__));

        $dotenv->load();
    }

    public function apiUrl(): string
    {
        return rtrim(
            $_ENV['AI_DEVOPS_API_URL'] ?? '',
            '/'
        );
    }

    public function agentToken(): string
    {
        $token = $_ENV['AI_DEVOPS_AGENT_TOKEN'] ?? '';

        if ($token === '') {
            throw new RuntimeException(
                'AI_DEVOPS_AGENT_TOKEN is not configured.'
            );
        }

        return $token;
    }

    public function heartbeatInterval(): int
    {
        return max(
            5,
            (int) ($_ENV['AI_DEVOPS_HEARTBEAT_INTERVAL'] ?? 30)
        );
    }

    public function metricsInterval(): int
    {
        return max(
            5,
            (int) ($_ENV['AI_DEVOPS_METRICS_INTERVAL'] ?? 15)
        );
    }
}
