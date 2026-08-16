<?php

namespace AiDevOps\Agent;

use AiDevOps\Agent\Api\ApiClient;
use AiDevOps\Agent\Collectors\SystemCollector;
use GuzzleHttp\Client;

class Agent
{
    private ApiClient $client;

    private SystemCollector $collector;

    private Config $config;

    private Logger $logger;

    public function __construct()
    {
        $this->config = new Config();

        $this->logger = new Logger();

        $this->client = new ApiClient(
            new Client([
                'base_uri' => $this->config->apiUrl(),
                'timeout' => 10,
            ]),
            $this->config->agentToken(),
        );

        $this->collector = new SystemCollector();
    }

    public function runOnce(): void
    {
        $snapshot = $this->collector->collect();

        $this->client->heartbeat(
            $snapshot->heartbeatPayload()
        );

        $this->logger->info('Heartbeat sent');

        $this->client->sendMetrics(
            $snapshot->metricsPayload()
        );

        $this->logger->info('Metrics sent');

        $this->output($snapshot);
    }

    public function daemon(): void
    {
        $this->logger->info('AI DevOps Agent started');

        while (true) {
            try {
                $this->runOnce();

                $this->logger->info('Cycle completed');
            } catch (\Throwable $e) {
                $this->logger->error(
                    $e::class . ': ' . $e->getMessage()
                );
            }

            sleep($this->config->metricsInterval());
        }
    }

    private function sendHeartbeat(): void
    {
        $metrics = $this->collector->collect();

        $this->client->heartbeat([
            'hostname' => $metrics['hostname'],
            'cpu_cores' => $metrics['cpu_cores'],
        ]);

        echo '[' . date('Y-m-d H:i:s') . "] Heartbeat OK\n";
    }

    private function sendMetrics(): void
    {
        $metrics = $this->collector->collect();

        $this->client->sendMetrics([
            'cpu_percent' => $metrics['cpu_percent'],
            'memory_percent' => $metrics['memory_percent'],
            'disk_percent' => $metrics['disk_percent'],
            'load_1m' => $metrics['load_1m'],
        ]);

        echo '[' . date('Y-m-d H:i:s') . "] Metrics OK\n";
    }

    private function output(SystemSnapshot $snapshot): void
    {
        print_r($snapshot->toArray());
    }
}
