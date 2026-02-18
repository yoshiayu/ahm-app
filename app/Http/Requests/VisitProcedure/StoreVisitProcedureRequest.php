<?php

declare(strict_types=1);

namespace App\Http\Requests\VisitProcedure;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitProcedureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'performed_at' => ['required', 'date', 'before_or_equal:now'],
            'content' => ['required', 'string', 'max:5000'],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
