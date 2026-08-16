<?php

namespace AiDevOps\Agent\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class ApiClient
{
    public function __construct(
        private readonly Client $client,
        private readonly string $token,
    ) {
    }

    public function heartbeat(array $data = []): array
    {
        return $this->request(
            'POST',
            '/api/agent/heartbeat',
            $data
        );
    }

    public function sendMetrics(array $metrics): array
    {
        return $this->request(
            'POST',
            '/api/agent/metrics',
            $metrics
        );
    }

    private function request(
        string $method,
        string $uri,
        ?array $json = null,
    ): array {
        try {
            $response = $this->client->request($method, $uri, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept' => 'application/json',
                ],
                'json' => $json,
            ]);

            return json_decode(
                $response->getBody()->getContents(),
                true,
                flags: JSON_THROW_ON_ERROR
            );
        } catch (GuzzleException|\JsonException $e) {
            throw new RuntimeException(
                'Unable to communicate with AI DevOps API.',
                previous: $e
            );
        }
    }
}
