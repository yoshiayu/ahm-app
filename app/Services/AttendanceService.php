<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\DomainRuleException;
use App\Models\AttendanceRecord;
use App\Models\User;
use App\Repositories\AttendanceRepository;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
        private readonly AttendanceRepository $attendanceRepository,
    ) {
    }

    public function clockIn(User $actor, ?CarbonImmutable $at = null): AttendanceRecord
    {
        $at ??= CarbonImmutable::now();
        $workDate = $at->toDateString();

        return DB::transaction(function () use ($actor, $at, $workDate): AttendanceRecord {
            $existing = $this->attendanceRepository->findByUserAndDate((int) $actor->id, $workDate);

            if ($existing !== null && $existing->clock_in_at !== null) {
                throw new DomainRuleException('本日の出勤は既に打刻済みです。');
            }

            $record = $existing ?? new AttendanceRecord([
                'tenant_id' => $actor->tenant_id,
                'user_id' => $actor->id,
                'work_date' => $workDate,
            ]);

            $before = $record->exists ? $record->toArray() : null;
            $record->clock_in_at = $at;
            $record->save();

            $this->auditLogService->record(
                actor: $actor,
                action: 'clock-in',
                target: $record,
                before: $before,
                after: $record->toArray(),
            );

            return $record;
        });
    }

    public function clockOut(User $actor, ?CarbonImmutable $at = null): AttendanceRecord
    {
        $at ??= CarbonImmutable::now();
        $workDate = $at->toDateString();

        return DB::transaction(function () use ($actor, $at, $workDate): AttendanceRecord {
            $record = $this->attendanceRepository->findByUserAndDate((int) $actor->id, $workDate);

            if ($record === null || $record->clock_in_at === null) {
                throw new DomainRuleException('出勤打刻が先に必要です。');
            }

            if ($record->clock_out_at !== null) {
                throw new DomainRuleException('本日の退勤は既に打刻済みです。');
            }

            $before = $record->toArray();
            $record->clock_out_at = $at;
            $record->save();

            $this->auditLogService->record(
                actor: $actor,
                action: 'clock-out',
                target: $record,
                before: $before,
                after: $record->toArray(),
            );

            return $record;
        });
    }
}
