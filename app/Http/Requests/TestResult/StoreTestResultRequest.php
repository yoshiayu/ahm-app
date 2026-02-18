<?php

declare(strict_types=1);

namespace App\Http\Requests\TestResult;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'test_type' => ['required', 'string', 'max:100'],
            'result_text' => ['nullable', 'string', 'max:10000'],
            'tested_on' => ['required', 'date', 'before_or_equal:today'],
            'judgement' => ['nullable', 'string', 'max:50'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*.s3_key' => ['required_with:files', 'string', 'max:1024'],
            'files.*.original_name' => ['required_with:files', 'string', 'max:255'],
            'files.*.mime_type' => ['required_with:files', 'string', 'max:120'],
            'files.*.size' => ['required_with:files', 'integer', 'min:1', 'max:52428800'],
        ];
    }
}
