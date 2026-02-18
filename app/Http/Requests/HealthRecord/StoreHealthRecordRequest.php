<?php

declare(strict_types=1);

namespace App\Http\Requests\HealthRecord;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recorded_at' => ['required', 'date', 'before_or_equal:now'],
            'weight_g' => ['nullable', 'integer', 'min:1', 'max:300000'],
            'temperature_c' => ['nullable', 'numeric', 'min:35.0', 'max:43.0'],
            'pulse' => ['nullable', 'integer', 'min:1', 'max:500'],
            'symptoms' => ['nullable', 'string', 'max:2000'],
            'memo' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
