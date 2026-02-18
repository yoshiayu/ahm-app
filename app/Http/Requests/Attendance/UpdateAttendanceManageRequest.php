<?php

declare(strict_types=1);

namespace App\Http\Requests\Attendance;

use App\Models\AttendanceRecord;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAttendanceManageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $record = $this->route('attendanceRecord');

        return $record instanceof AttendanceRecord && $this->user()?->can('update', $record) === true;
    }

    public function rules(): array
    {
        return [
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
            if ($this->filled('clock_in_time') && $this->filled('clock_out_time')) {
                if ((string) $this->input('clock_out_time') < (string) $this->input('clock_in_time')) {
                    $validator->errors()->add('clock_out_time', '退勤時刻は出勤時刻以降にしてください。');
                }
            }
        });
    }
}
