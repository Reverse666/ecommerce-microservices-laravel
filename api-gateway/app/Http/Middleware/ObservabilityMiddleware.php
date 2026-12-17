<?php

namespace App\Http\Middleware;

use App\Services\ObservabilityService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ObservabilityMiddleware
{
    private const MAX_LATENCIES = 200;

    private const MAX_TRACES = 15;

    public function __construct(private readonly ObservabilityService $observabilityService)
    {
    }

    /**
     * Handle an incoming request, propagate X-Trace-Id, and record metrics.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $traceId = $request->header('X-Trace-Id');
        if (empty($traceId)) {
            $traceId = 'trace-' . Str::random(12);
        }

        $request->headers->set('X-Trace-Id', $traceId);

        $startTime = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);

        $response->headers->set('X-Trace-Id', $traceId);

        if (! $this->shouldIgnore($request)) {
            $this->recordObservabilityData($request, $response, $traceId, $durationMs);
        }

        return $response;
    }

    private function shouldIgnore(Request $request): bool
    {
        return $request->is('dashboard', 'api/metrics', 'api/auth/test-tokens');
    }

    private function recordObservabilityData(
        Request $request,
        Response $response,
        string $traceId,
        float $durationMs
    ): void {
        $data = $this->observabilityService->readRawData();
        $status = $response->getStatusCode();

        $data['total_requests']++;

        if ($status >= 400) {
            $data['error_4xx_5xx']++;
        }

        if ($status === 401) {
            $data['jwt_rejected']++;
        }

        $data['latencies_ms'][] = $durationMs;
        if (count($data['latencies_ms']) > self::MAX_LATENCIES) {
            $data['latencies_ms'] = array_slice($data['latencies_ms'], -self::MAX_LATENCIES);
        }

        $endpoint = '/' . ltrim($request->path(), '/');

        $traceEntry = [
            'trace_id' => $traceId,
            'timestamp' => now()->toIso8601String(),
            'method' => $request->method(),
            'endpoint' => $endpoint,
            'status' => $status,
            'duration_ms' => $durationMs,
            'hops' => $this->resolveHops($request->method(), $endpoint),
        ];

        array_unshift($data['traces'], $traceEntry);
        if (count($data['traces']) > self::MAX_TRACES) {
            $data['traces'] = array_slice($data['traces'], 0, self::MAX_TRACES);
        }

        Storage::put(ObservabilityService::STORAGE_PATH, json_encode($data, JSON_PRETTY_PRINT));
    }

    /**
     * Determine the cross-service hop flow for the request.
     *
     * @return array<int, string>
     */
    private function resolveHops(string $method, string $endpoint): array
    {
        if (str_starts_with($endpoint, '/api/pesanan')) {
            if (strtoupper($method) === 'POST') {
                return [
                    'api-gateway (:8000)',
                    'service-pesanan (:8002)',
                    'service-katalog (:8001) [Cek & Kurangi Stok]',
                ];
            }

            return [
                'api-gateway (:8000)',
                'service-pesanan (:8002)',
            ];
        }

        if (str_starts_with($endpoint, '/api/pembayaran')) {
            if (strtoupper($method) === 'POST') {
                return [
                    'api-gateway (:8000)',
                    'service-pembayaran (:8003)',
                    'service-pesanan (:8002) [Validasi Pesanan]',
                ];
            }

            return [
                'api-gateway (:8000)',
                'service-pembayaran (:8003)',
            ];
        }

        if (str_starts_with($endpoint, '/api/produk')) {
            return [
                'api-gateway (:8000)',
                'service-katalog (:8001)',
            ];
        }

        return ['api-gateway (:8000)'];
    }
}
