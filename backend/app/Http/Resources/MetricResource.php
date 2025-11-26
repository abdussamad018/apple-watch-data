<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Metric;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Metric */
class MetricResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'captured_at' => optional($this->captured_at)?->toIso8601String(),
            'heart_rate' => $this->heart_rate,
            'steps' => $this->steps,
            'calories' => $this->calories,
            'workouts' => $this->workouts,
        ];
    }
}

