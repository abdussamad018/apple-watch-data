<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

class MetricPayload
{
    public function __construct(
        public readonly array $heartRate,
        public readonly array $steps,
        public readonly array $calories,
        public readonly array $workouts,
        public readonly ?string $capturedAt = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            heartRate: $data['heart_rate'] ?? [],
            steps: $data['steps'] ?? [],
            calories: $data['calories'] ?? [],
            workouts: $data['workouts'] ?? [],
            capturedAt: $data['captured_at'] ?? null,
        );
    }

    public function toArray(int $userId): array
    {
        return [
            'user_id' => $userId,
            'captured_at' => $this->capturedAt ?: now(),
            'heart_rate' => $this->heartRate,
            'steps' => $this->steps,
            'calories' => $this->calories,
            'workouts' => $this->workouts,
        ];
    }
}

