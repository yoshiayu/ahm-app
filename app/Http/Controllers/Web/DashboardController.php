<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AlertTask;
use App\Models\Animal;
use App\Models\AttendanceRecord;
use App\Models\HealthRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', Animal::class);

        $metrics = [
            'animals' => Animal::query()->count(),
            'recent_health_records' => HealthRecord::query()->where('recorded_at', '>=', now()->subDays(7))->count(),
            'today_attendance' => AttendanceRecord::query()->whereDate('work_date', now()->toDateString())->count(),
            'open_alerts' => AlertTask::query()->where('status', 'open')->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json(['data' => $metrics]);
        }

        return view('dashboard', $metrics);
    }
}
