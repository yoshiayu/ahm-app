<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\MedicationVaccinationRecord;
use App\Models\User;

class MedicationVaccinationRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, MedicationVaccinationRecord $record): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, MedicationVaccinationRecord $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function delete(User $user, MedicationVaccinationRecord $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }
}
