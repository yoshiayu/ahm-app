<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Animal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AnimalRepository
{
    public function searchPaginated(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $query = Animal::query()->orderByDesc('id');

        if (! empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (! empty($filters['species'])) {
            $query->where('species', $filters['species']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($perPage);
    }
}
