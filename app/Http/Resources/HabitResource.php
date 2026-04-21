<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HabitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'color' => $this->color,
            'icon' => $this->icon,
            'frequency_type' => $this->frequency_type,
            'frequency_days' => $this->frequency_days ?? [],
            'target_count' => $this->target_count,
            'active' => $this->active,
            'archived_at' => $this->archived_at?->toISOString(),
            'is_count_based' => $this->target_count > 1,
            'current_streak' => $this->when(isset($this->current_streak), $this->current_streak),
            'longest_streak' => $this->when(isset($this->longest_streak), $this->longest_streak),
            'completion_rate' => $this->when(isset($this->completion_rate), $this->completion_rate),
            'today_log' => $this->when(isset($this->today_log), fn () => new HabitLogResource($this->today_log)),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
