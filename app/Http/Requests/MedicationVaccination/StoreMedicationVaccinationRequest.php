<?php

declare(strict_types=1);

namespace App\Http\Requests\MedicationVaccination;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicationVaccinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'record_type' => ['required', Rule::in(['medication', 'vaccine'])],
            'item_name' => ['required', 'string', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'unit' => ['nullable', 'string', 'max:30'],
            'administered_on' => ['required', 'date'],
            'next_due_on' => ['nullable', 'date', 'after_or_equal:administered_on'],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
