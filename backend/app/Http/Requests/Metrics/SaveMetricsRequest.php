<?php

declare(strict_types=1);

namespace App\Http\Requests\Metrics;

use Illuminate\Foundation\Http\FormRequest;

class SaveMetricsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'captured_at' => ['nullable', 'date'],
            'heart_rate' => ['required', 'array'],
            'heart_rate.summary' => ['required', 'array'],
            'heart_rate.summary.avg' => ['nullable', 'numeric'],
            'heart_rate.summary.min' => ['nullable', 'numeric'],
            'heart_rate.summary.max' => ['nullable', 'numeric'],
            'heart_rate.samples' => ['required', 'array'],
            'heart_rate.samples.*.value' => ['required', 'numeric'],
            'heart_rate.samples.*.unit' => ['required', 'string'],
            'heart_rate.samples.*.start' => ['required', 'date'],
            'heart_rate.samples.*.end' => ['required', 'date'],
            'steps' => ['required', 'array'],
            'steps.total' => ['required', 'numeric'],
            'steps.unit' => ['required', 'string'],
            'steps.samples' => ['array'],
            'calories' => ['required', 'array'],
            'calories.total' => ['required', 'numeric'],
            'calories.unit' => ['required', 'string'],
            'calories.samples' => ['array'],
            'workouts' => ['required', 'array'],
            'workouts.*.activity' => ['required', 'string'],
            'workouts.*.calories' => ['nullable', 'numeric'],
            'workouts.*.distance' => ['nullable', 'numeric'],
            'workouts.*.start' => ['required', 'date'],
            'workouts.*.end' => ['required', 'date'],
        ];
    }
}
