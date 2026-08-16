<?php

namespace AiDevOps\Agent;

final readonly class SystemSnapshot
{
    public function __construct(
        public string $hostname,
        public int $cpuCores,
        public float $cpuPercent,
        public float $memoryPercent,
        public float $diskPercent,
        public float $load1m,
    ) {
    }

    public function heartbeatPayload(): array
    {
        return [
            'hostname' => $this->hostname,
            'cpu_cores' => $this->cpuCores,
        ];
    }

    public function metricsPayload(): array
    {
        return [
            'cpu_percent' => $this->cpuPercent,
            'memory_percent' => $this->memoryPercent,
            'disk_percent' => $this->diskPercent,
            'load_1m' => $this->load1m,
        ];
    }

    public function toArray(): array
    {
        return [
            'hostname' => $this->hostname,
            'cpu_cores' => $this->cpuCores,
            'cpu_percent' => $this->cpuPercent,
            'memory_percent' => $this->memoryPercent,
            'disk_percent' => $this->diskPercent,
            'load_1m' => $this->load1m,
        ];
    }
}
