<?php

namespace AiDevOps\Agent\Collectors;

use AiDevOps\Agent\SystemSnapshot;

class SystemCollector
{
    public function collect(): SystemSnapshot
    {
        return new SystemSnapshot(
            hostname: gethostname() ?: 'unknown',
            cpuCores: $this->cpuCores(),
            cpuPercent: $this->cpuPercent(),
            memoryPercent: $this->memoryPercent(),
            diskPercent: $this->diskPercent(),
            load1m: $this->loadAverage(),
        );
    }

    private function cpuCores(): int
    {
        $contents = @file_get_contents('/proc/cpuinfo');

        if ($contents === false) {
            return 1;
        }

        return max(
            1,
            substr_count($contents, 'processor')
        );
    }

    private function cpuPercent(): float
    {
        $first = $this->cpuSnapshot();

        usleep(100_000);

        $second = $this->cpuSnapshot();

        $idleDelta = $second['idle'] - $first['idle'];
        $totalDelta = $second['total'] - $first['total'];

        if ($totalDelta <= 0) {
            return 0.0;
        }

        return round(
            (1 - ($idleDelta / $totalDelta)) * 100,
            2
        );
    }

    private function cpuSnapshot(): array
    {
        $line = file('/proc/stat')[0];

        $values = preg_split('/\s+/', trim($line));

        $values = array_slice($values, 1);

        $user = (int) ($values[0] ?? 0);
        $nice = (int) ($values[1] ?? 0);
        $system = (int) ($values[2] ?? 0);
        $idle = (int) ($values[3] ?? 0);
        $iowait = (int) ($values[4] ?? 0);
        $irq = (int) ($values[5] ?? 0);
        $softirq = (int) ($values[6] ?? 0);
        $steal = (int) ($values[7] ?? 0);

        return [
            'idle' => $idle + $iowait,
            'total' => $user
                + $nice
                + $system
                + $idle
                + $iowait
                + $irq
                + $softirq
                + $steal,
        ];
    }

    private function memoryPercent(): float
    {
        $contents = file_get_contents('/proc/meminfo');

        preg_match('/MemTotal:\s+(\d+)/', $contents, $total);
        preg_match('/MemAvailable:\s+(\d+)/', $contents, $available);

        if (empty($total[1]) || empty($available[1])) {
            return 0.0;
        }

        return round(
            (1 - ((int) $available[1] / (int) $total[1])) * 100,
            2
        );
    }

    private function diskPercent(): float
    {
        $total = disk_total_space('/');
        $free = disk_free_space('/');

        if ($total <= 0) {
            return 0.0;
        }

        return round(
            (1 - ($free / $total)) * 100,
            2
        );
    }

    private function loadAverage(): float
    {
        $load = sys_getloadavg();

        return round($load[0] ?? 0, 2);
    }
}
