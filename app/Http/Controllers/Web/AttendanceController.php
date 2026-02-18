<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Exceptions\DomainRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\ClockInRequest;
use App\Http\Requests\Attendance\ClockOutRequest;
use App\Http\Requests\Attendance\StoreAttendanceManageRequest;
use App\Http\Requests\Attendance\UpdateAttendanceManageRequest;
use App\Models\AttendanceRecord;
use App\Models\User;
use App\Repositories\AttendanceRepository;
use App\Services\AttendanceService;
use App\Services\AuditLogService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService,
        private readonly AttendanceRepository $attendanceRepository,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', AttendanceRecord::class);

        $filters = [
            'user_id' => $request->filled('user_id') ? (int) $request->integer('user_id') : null,
            'month' => $request->filled('month') ? (string) $request->string('month') : now()->format('Y-m'),
        ];

        $records = $this->attendanceRepository->paginateForIndex(
            filters: $filters,
            isAdmin: $request->user()->isAdmin(),
            userId: (int) $request->user()->id,
        );

        if ($request->expectsJson()) {
            return response()->json(['data' => $records]);
        }

        return view('attendance.index', [
            'records' => $records,
            'filters' => $filters,
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', AttendanceRecord::class);

        return view('attendance.create', [
            'users' => $this->selectableUsers($request),
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function store(StoreAttendanceManageRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', AttendanceRecord::class);

        $actor = $request->user();
        $validated = $request->validated();
        $targetUserId = $actor->isAdmin() && isset($validated['user_id']) ? (int) $validated['user_id'] : (int) $actor->id;
        $targetUser = User::query()
            ->where('tenant_id', $actor->tenant_id)
            ->findOrFail($targetUserId);

        $record = DB::transaction(function () use ($validated, $actor, $targetUser): AttendanceRecord {
            $workDate = (string) $validated['work_date'];
            $existing = AttendanceRecord::query()
                ->where('tenant_id', $actor->tenant_id)
                ->where('user_id', $targetUser->id)
                ->whereDate('work_date', $workDate)
                ->first();
            if ($existing !== null) {
                throw ValidationException::withMessages([
                    'work_date' => ['同一日の勤怠は既に登録されています。'],
                ]);
            }

            $clockInAt = $this->composeDateTime($workDate, (string) $validated['clock_in_time']);
            $clockOutAt = $this->composeDateTime($workDate, $validated['clock_out_time'] ?? null);

            $created = AttendanceRecord::create([
                'tenant_id' => $actor->tenant_id,
                'user_id' => $targetUser->id,
                'work_date' => $workDate,
                'clock_in_at' => $clockInAt,
                'clock_out_at' => $clockOutAt,
                'break_minutes' => (int) ($validated['break_minutes'] ?? 0),
                'note' => $validated['note'] ?? null,
            ]);

            $this->auditLogService->record(
                actor: $actor,
                action: 'create',
                target: $created,
                before: null,
                after: $created->toArray(),
            );

            return $created;
        });

        if ($request->expectsJson()) {
            return response()->json(['data' => $record], 201);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', '勤怠を登録しました。');
    }

    public function edit(AttendanceRecord $attendanceRecord): View
    {
        $this->authorize('update', $attendanceRecord);

        return view('attendance.edit', [
            'record' => $attendanceRecord,
            'users' => User::query()
                ->where('tenant_id', $attendanceRecord->tenant_id)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function update(UpdateAttendanceManageRequest $request, AttendanceRecord $attendanceRecord): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $attendanceRecord);

        $actor = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($attendanceRecord, $validated, $actor): void {
            $workDate = (string) $validated['work_date'];
            $conflict = AttendanceRecord::query()
                ->where('tenant_id', $attendanceRecord->tenant_id)
                ->where('user_id', $attendanceRecord->user_id)
                ->whereDate('work_date', $workDate)
                ->where('id', '!=', $attendanceRecord->id)
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'work_date' => ['同一日の勤怠は既に登録されています。'],
                ]);
            }

            $before = $attendanceRecord->toArray();
            $attendanceRecord->fill([
                'work_date' => $workDate,
                'clock_in_at' => $this->composeDateTime($workDate, (string) $validated['clock_in_time']),
                'clock_out_at' => $this->composeDateTime($workDate, $validated['clock_out_time'] ?? null),
                'break_minutes' => (int) ($validated['break_minutes'] ?? 0),
                'note' => $validated['note'] ?? null,
            ]);
            $attendanceRecord->save();

            $this->auditLogService->record(
                actor: $actor,
                action: 'update',
                target: $attendanceRecord,
                before: $before,
                after: $attendanceRecord->fresh()?->toArray(),
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['data' => $attendanceRecord->fresh()]);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', '勤怠を更新しました。');
    }

    public function destroy(Request $request, AttendanceRecord $attendanceRecord): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $attendanceRecord);

        DB::transaction(function () use ($attendanceRecord, $request): void {
            $before = $attendanceRecord->toArray();
            $attendanceRecord->delete();
            $this->auditLogService->record(
                actor: $request->user(),
                action: 'delete',
                target: $attendanceRecord,
                before: $before,
                after: null,
            );
        });

        if ($request->expectsJson()) {
            return response()->json(status: 204);
        }

        return redirect()
            ->route('attendance.index')
            ->with('success', '勤怠を削除しました。');
    }

    public function clockIn(ClockInRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $at = $request->filled('at') ? CarbonImmutable::parse((string) $request->input('at')) : null;
            $record = $this->attendanceService->clockIn($request->user(), $at);

            if (! $request->expectsJson()) {
                return redirect()
                    ->route('attendance.index')
                    ->with('success', '出勤打刻を登録しました。');
            }

            return response()->json(['data' => $record], 201);
        } catch (DomainRuleException $e) {
            if (! $request->expectsJson()) {
                return back()->withErrors(['attendance' => $e->getMessage()]);
            }

            return response()->json([
                'error' => [
                    'code' => 'ATTENDANCE_RULE_VIOLATION',
                    'message' => $e->getMessage(),
                ],
            ], 422);
        }
    }

    public function clockOut(ClockOutRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $at = $request->filled('at') ? CarbonImmutable::parse((string) $request->input('at')) : null;
            $record = $this->attendanceService->clockOut($request->user(), $at);

            if (! $request->expectsJson()) {
                return redirect()
                    ->route('attendance.index')
                    ->with('success', '退勤打刻を登録しました。');
            }

            return response()->json(['data' => $record]);
        } catch (DomainRuleException $e) {
            if (! $request->expectsJson()) {
                return back()->withErrors(['attendance' => $e->getMessage()]);
            }

            return response()->json([
                'error' => [
                    'code' => 'ATTENDANCE_RULE_VIOLATION',
                    'message' => $e->getMessage(),
                ],
            ], 422);
        }
    }

    private function selectableUsers(Request $request)
    {
        $query = User::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->where('is_active', true)
            ->orderBy('name');

        if (! $request->user()->isAdmin()) {
            $query->where('id', $request->user()->id);
        }

        return $query->get(['id', 'name']);
    }

    private function composeDateTime(string $workDate, ?string $time): ?CarbonImmutable
    {
        if ($time === null || $time === '') {
            return null;
        }

        return CarbonImmutable::parse($workDate . ' ' . $time . ':00');
    }
}
