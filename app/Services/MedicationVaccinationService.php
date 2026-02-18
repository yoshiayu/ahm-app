<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use App\Models\MedicationVaccinationRecord;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class MedicationVaccinationService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function create(Animal $animal, array $attributes, User $actor): MedicationVaccinationRecord
    {
        return DB::transaction(function () use ($animal, $attributes, $actor): MedicationVaccinationRecord {
            $record = MedicationVaccinationRecord::create(Arr::only($attributes, [
                'record_type',
                'item_name',
                'dosage',
                'unit',
                'administered_on',
                'next_due_on',
                'note',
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
