<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHabitCheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        $habitLog = $this->route('habitLog');

        return $habitLog ? ($this->user()?->can('update', $habitLog) ?? false) : false;
    }

    public function rules(): array
    {
        return [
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
