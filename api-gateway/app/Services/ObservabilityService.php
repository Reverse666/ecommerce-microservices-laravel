<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ObservabilityService
{
    public const STORAGE_PATH = 'observability.json';

    /**
     * Read raw observability data from persistent storage.
     *
     * @return array{
     *     total_requests: int,
     *     error_4xx_5xx: int,
     *     jwt_rejected: int,
     *     latencies_ms: array<int, float|int>,
     *     traces: array<int, array<string, mixed>>
     * }
     */
    public function readRawData(): array
    {
        $default = [
            'total_requests' => 0,
            'error_4xx_5xx' => 0,
            'jwt_rejected' => 0,
            'latencies_ms' => [],
            'traces' => [],
        ];

        if (! Storage::exists(self::STORAGE_PATH)) {
            return $default;
        }

        $decoded = json_decode((string) Storage::get(self::STORAGE_PATH), true);

        if (! is_array($decoded)) {
            return $default;
        }

        return [
            'total_requests' => (int) ($decoded['total_requests'] ?? 0),
            'error_4xx_5xx' => (int) ($decoded['error_4xx_5xx'] ?? 0),
            'jwt_rejected' => (int) ($decoded['jwt_rejected'] ?? 0),
            'latencies_ms' => is_array($decoded['latencies_ms'] ?? null) ? $decoded['latencies_ms'] : [],
            'traces' => is_array($decoded['traces'] ?? null) ? $decoded['traces'] : [],
        ];
    }

    /**
     * Compute the 5 core observability metrics and recent traces.
     *
     * @return array<string, mixed>
     */
    public function getMetricsSummary(): array
    {
        $raw = $this->readRawData();
        $totalRequests = $raw['total_requests'];
        $errorCount = $raw['error_4xx_5xx'];
        $jwtRejected = $raw['jwt_rejected'];

        $errorRatePercent = $totalRequests > 0
            ? round(($errorCount / $totalRequests) * 100, 2)
            : 0.0;

        $latencyP95 = $this->calculatePercentile($raw['latencies_ms'], 95);

        return [
            'metrics' => [
                'total_requests' => $totalRequests,
                'latency_p95_ms' => $latencyP95,
                'error_rate_percent' => $errorRatePercent,
                'error_4xx_5xx_count' => $errorCount,
                'jwt_rejected_count' => $jwtRejected,
                'service_health' => $this->checkServiceHealth(),
            ],
            'traces' => $raw['traces'],
        ];
    }

    /**
     * Calculate the Nth percentile from an array of numeric latencies.
     *
     * @param array<int, float|int> $values
     */
    private function calculatePercentile(array $values, float $percentile): float
    {
        if (empty($values)) {
            return 0.0;
        }

        $numeric = array_map('floatval', $values);
        sort($numeric);

        $count = count($numeric);
        $index = (int) ceil(($percentile / 100) * $count) - 1;
        $index = max(0, min($count - 1, $index));

        return round($numeric[$index], 2);
    }

    /**
     * Check /up health endpoints of downstream microservices with 1-second timeout.
     *
     * @return array<string, array{port: int, status: string, url: string}>
     */
    private function checkServiceHealth(): array
    {
        $services = [
            'service-katalog' => ['port' => 8001, 'url' => 'http://127.0.0.1:8001/up'],
            'service-pesanan' => ['port' => 8002, 'url' => 'http://127.0.0.1:8002/up'],
            'service-pembayaran' => ['port' => 8003, 'url' => 'http://127.0.0.1:8003/up'],
        ];

        $results = [];

        foreach ($services as $name => $config) {
            $status = 'DOWN';

            try {
                $response = Http::timeout(1)->get($config['url']);
                if ($response->successful()) {
                    $status = 'UP';
                }
            } catch (\Throwable) {
                $status = 'DOWN';
            }

            $results[$name] = [
                'port' => $config['port'],
                'status' => $status,
                'url' => $config['url'],
            ];
        }

        return $results;
    }
}
