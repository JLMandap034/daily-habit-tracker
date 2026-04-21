<?php

namespace App\Http\Requests;

use App\Models\Habit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHabitCheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Habit|null $habit */
        $habit = $this->route('habit');

        if ($habit) {
            return $this->user()?->can('update', $habit) ?? false;
        }

        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'habit_id' => ['sometimes', 'integer', 'exists:habits,id'],
            'log_date' => ['nullable', 'date'],
            'completed' => ['nullable', 'boolean'],
            'progress_count' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('completed')) {
            $this->merge([
                'completed' => $this->boolean('completed'),
            ]);
        }
    }
}
