<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\DataTransferObjects\MetricPayload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Metrics\MetricsByDateRequest;
use App\Http\Requests\Metrics\SaveMetricsRequest;
use App\Http\Resources\MetricResource;
use App\Models\Metric;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class MetricsController extends Controller
{
    public function store(SaveMetricsRequest $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $payload = MetricPayload::fromArray([
            ...$request->validated(),
            'captured_at' => $request->date('captured_at')?->toIso8601String(),
        ]);

        $metric = Metric::create($payload->toArray($user->id));

        return response()->json([
            'message' => 'Metrics stored successfully.',
            'metric' => new MetricResource($metric),
        ], 201);
    }

    public function latest(): MetricResource
    {
        $metric = Metric::query()
            ->where('user_id', auth()->id())
            ->latest('captured_at')
            ->firstOrFail();

        return new MetricResource($metric);
    }

    public function byDate(MetricsByDateRequest $request): JsonResponse
    {
        $query = Metric::query()->where('user_id', auth()->id());

        if ($request->filled('start_date')) {
            $query->whereDate('captured_at', '>=', Carbon::parse($request->get('start_date')));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('captured_at', '<=', Carbon::parse($request->get('end_date')));
        }

        $metrics = $query->orderByDesc('captured_at')->limit(60)->get();

        return response()->json([
            'data' => MetricResource::collection($metrics),
        ]);
    }
}
