<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\AttendanceRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AttendanceRepository
{
    public function findByUserAndDate(int $userId, string $workDate): ?AttendanceRecord
    {
        return AttendanceRecord::query()
            ->where('user_id', $userId)
            ->whereDate('work_date', $workDate)
            ->first();
    }

    public function paginateForIndex(array $filters, bool $isAdmin, int $userId, int $perPage = 31): LengthAwarePaginator
    {
        $query = AttendanceRecord::query()->with('user')->latest('work_date');

        if (! $isAdmin) {
            $query->where('user_id', $userId);
        } elseif (! empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if (! empty($filters['month'])) {
            $month = (string) $filters['month'];
            if (preg_match('/^\\d{4}-\\d{2}$/', $month) === 1) {
                $monthStart = $month . '-01';
                $nextMonth = date('Y-m-d', strtotime($monthStart . ' +1 month'));
                $query->where('work_date', '>=', $monthStart)
                    ->where('work_date', '<', $nextMonth);
            }
        }

        return $query->paginate($perPage);
    }
}
