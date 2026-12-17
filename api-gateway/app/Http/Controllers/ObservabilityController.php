<?php

namespace App\Http\Controllers;

use App\Services\ObservabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ObservabilityController extends Controller
{
    public function __construct(private readonly ObservabilityService $observabilityService)
    {
    }

    public function dashboard(): View
    {
        $summary = $this->observabilityService->getMetricsSummary();

        return view('observability', [
            'metrics' => $summary['metrics'],
            'traces' => $summary['traces'],
        ]);
    }

    public function metrics(): JsonResponse
    {
        return response()->json($this->observabilityService->getMetricsSummary());
    }
}
