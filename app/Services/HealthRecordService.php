<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use App\Models\HealthRecord;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class HealthRecordService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function create(Animal $animal, array $attributes, User $actor): HealthRecord
    {
        return DB::transaction(function () use ($animal, $attributes, $actor): HealthRecord {
            $record = HealthRecord::create(Arr::only($attributes, [
                'recorded_at',
                'weight_g',
                'temperature_c',
                'pulse',
                'symptoms',
                'memo',
            ]) + [
                'tenant_id' => $actor->tenant_id,
                'animal_id' => $animal->id,
                'recorded_by' => $actor->id,
            ]);

            $this->auditLogService->record(
                actor: $actor,
                action: 'create',
                target: $record,
                before: null,
                after: $record->toArray(),
            );

            return $record;
        });
    }
}
