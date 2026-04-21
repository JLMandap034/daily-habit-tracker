<?php

namespace App\Http\Requests;

use App\Models\Habit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHabitRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Habit|null $habit */
        $habit = $this->route('habit');

        return $habit ? ($this->user()?->can('update', $habit) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'icon' => ['nullable', 'string', 'max:50'],
            'frequency_type' => ['required', Rule::in([Habit::FREQUENCY_DAILY, Habit::FREQUENCY_SPECIFIC_DAYS])],
            'frequency_days' => ['nullable', 'array'],
            'frequency_days.*' => ['integer', 'between:1,7'],
            'target_count' => ['required', 'integer', 'min:1', 'max:1000'],
            'active' => ['required', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $frequencyDays = collect($this->input('frequency_days', []))
            ->filter(fn ($day) => $day !== null && $day !== '')
            ->map(fn ($day) => (int) $day)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $this->merge([
            'active' => $this->boolean('active'),
            'frequency_days' => $frequencyDays,
        ]);
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if (
                    $this->input('frequency_type') === Habit::FREQUENCY_SPECIFIC_DAYS
                    && empty($this->input('frequency_days', []))
                ) {
                    $validator->errors()->add('frequency_days', 'Select at least one active day.');
                }
            },
        ];
    }
}
