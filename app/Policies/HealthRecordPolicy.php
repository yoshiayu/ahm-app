<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\HealthRecord;
use App\Models\User;

class HealthRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, HealthRecord $record): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, HealthRecord $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function delete(User $user, HealthRecord $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }
}
