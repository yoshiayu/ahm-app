<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use App\Models\User;
use App\Models\VisitProcedure;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class VisitProcedureService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function create(Animal $animal, array $attributes, User $actor): VisitProcedure
    {
        return DB::transaction(function () use ($animal, $attributes, $actor): VisitProcedure {
            $record = VisitProcedure::create(Arr::only($attributes, [
                'performed_at',
                'content',
                'note',
            ]) + [
                'tenant_id' => $actor->tenant_id,
                'animal_id' => $animal->id,
                'staff_user_id' => $actor->id,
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
