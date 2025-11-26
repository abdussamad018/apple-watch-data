<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Metric extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'captured_at',
        'heart_rate',
        'steps',
        'calories',
        'workouts',
    ];

    protected $casts = [
        'captured_at' => 'datetime',
        'heart_rate' => 'array',
        'steps' => 'array',
        'calories' => 'array',
        'workouts' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
