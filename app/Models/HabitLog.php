<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitLog extends Model
{
    /** @use HasFactory<\Database\Factories\HabitLogFactory> */
    use HasFactory;

    protected $fillable = [
        'habit_id',
        'user_id',
        'log_date',
        'completed',
        'progress_count',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'completed' => 'boolean',
            'progress_count' => 'integer',
        ];
    }

    public function habit(): BelongsTo
    {
        return $this->belongsTo(Habit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
