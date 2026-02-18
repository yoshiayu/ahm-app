<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\HealthRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class HealthRecordRepository
{
    public function paginateByAnimal(int $animalId, int $perPage = 20): LengthAwarePaginator
    {
        return HealthRecord::query()
            ->where('animal_id', $animalId)
            ->latest('recorded_at')
            ->paginate($perPage);
    }
}
