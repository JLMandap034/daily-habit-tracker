<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    /** @use HasFactory<\Database\Factories\HabitFactory> */
    use HasFactory;

    public const FREQUENCY_DAILY = 'daily';

    public const FREQUENCY_SPECIFIC_DAYS = 'specific_days';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'color',
        'icon',
        'frequency_type',
        'frequency_days',
        'target_count',
        'active',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'frequency_days' => 'array',
            'target_count' => 'integer',
            'active' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(HabitLog::class)->orderByDesc('log_date');
    }

    public function scopeOwnedBy($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeUnarchived($query)
    {
        return $query->whereNull('archived_at');
    }

    public function isScheduledOn(CarbonInterface $date): bool
    {
        if ($this->frequency_type === self::FREQUENCY_DAILY) {
            return true;
        }

        return collect($this->frequency_days ?? [])
            ->map(fn ($day) => (int) $day)
            ->contains($date->dayOfWeekIso);
    }

    public function isCountBased(): bool
    {
        return $this->target_count > 1;
    }
}
