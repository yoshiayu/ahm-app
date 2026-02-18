<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AttendanceRecord;
use App\Models\User;

class AttendanceRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, AttendanceRecord $record): bool
    {
        return $user->isAdmin() || (int) $user->id === (int) $record->user_id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, AttendanceRecord $record): bool
    {
        return $user->isAdmin() || (int) $user->id === (int) $record->user_id;
    }

    public function delete(User $user, AttendanceRecord $record): bool
    {
        return $user->isAdmin() || (int) $user->id === (int) $record->user_id;
    }
}
