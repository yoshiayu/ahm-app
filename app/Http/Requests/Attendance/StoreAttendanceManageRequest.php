<?php

declare(strict_types=1);

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttendanceManageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'work_date' => ['required', 'date'],
            'clock_in_time' => ['required', 'date_format:H:i'],
            'clock_out_time' => ['nullable', 'date_format:H:i'],
            'break_minutes' => ['nullable', 'integer', 'min:0', 'max:720'],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('break_minutes')) {
            $this->merge(['break_minutes' => (int) $this->input('break_minutes')]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $user = $this->user();
            if ($user === null) {
                return;
            }

            $targetUserId = $this->filled('user_id') ? (int) $this->input('user_id') : (int) $user->id;
            if (! $user->isAdmin() && $targetUserId !== (int) $user->id) {
                $validator->errors()->add('user_id', '他ユーザーの勤怠は登録できません。');
            }

            if ($this->filled('clock_in_time') && $this->filled('clock_out_time')) {
                if ((string) $this->input('clock_out_time') < (string) $this->input('clock_in_time')) {
                    $validator->errors()->add('clock_out_time', '退勤時刻は出勤時刻以降にしてください。');
                }
            }
        });
    }
}
