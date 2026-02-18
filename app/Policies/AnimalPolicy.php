<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Animal;
use App\Models\User;

class AnimalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Animal $animal): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $animal->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Animal $animal): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $animal->tenant_id;
    }

    public function delete(User $user, Animal $animal): bool
    {
        return $user->is_active && (int) $user->tenant_id === (int) $animal->tenant_id;
    }
}
