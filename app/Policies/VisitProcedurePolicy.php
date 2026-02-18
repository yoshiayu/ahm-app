<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\VisitProcedure;

class VisitProcedurePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, VisitProcedure $record): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, VisitProcedure $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }

    public function delete(User $user, VisitProcedure $record): bool
    {
        return $user->isAdmin() && (int) $user->tenant_id === (int) $record->tenant_id;
    }
}
