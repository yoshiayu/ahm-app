<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\HealthRecord;
use App\Models\MedicationVaccinationRecord;
use App\Models\TestResult;
use App\Models\User;
use App\Models\VisitProcedure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', AuditLog::class);

        $actionNormalizeMap = $this->actionNormalizeMap();
        $targetCategoryMap = $this->targetCategoryMap();

        $query = AuditLog::query()->latest('created_at');
        $actionRaw = $request->filled('action') ? (string) $request->string('action') : null;

        if ($actionRaw !== null) {
            $query->where('action', $actionNormalizeMap[$actionRaw] ?? $actionRaw);
        }
        $targetCategoryRaw = $request->filled('target_category') ? (string) $request->string('target_category') : null;
        if ($targetCategoryRaw !== null && isset($targetCategoryMap[$targetCategoryRaw])) {
            $query->whereIn('target_type', $targetCategoryMap[$targetCategoryRaw]['target_types']);
        }
        if ($request->filled('actor_user_id')) {
            $query->where('actor_user_id', (int) $request->integer('actor_user_id'));
        }
        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->string('from') . ' 00:00:00');
        }
        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->string('to') . ' 23:59:59');
        }

        $summaryQuery = clone $query;
        $summaries = [
            'total' => (clone $summaryQuery)->count(),
            'animal_related' => (clone $summaryQuery)->whereIn('target_type', [
                Animal::class,
                HealthRecord::class,
                MedicationVaccinationRecord::class,
                TestResult::class,
                VisitProcedure::class,
            ])->count(),
            'attendance_related' => (clone $summaryQuery)->whereIn('target_type', [AttendanceRecord::class])->count(),
            'user_related' => (clone $summaryQuery)->whereIn('target_type', [User::class])->count(),
            'today' => (clone $summaryQuery)->whereDate('created_at', now()->toDateString())->count(),
        ];

        $logs = $query
            ->with(['actor:id,name'])
            ->paginate(50);
        $logs->getCollection()->transform(function (AuditLog $log): AuditLog {
            $log->setAttribute('change_summary', $this->changeSummary($log));

            return $log;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $logs,
                'meta' => ['summaries' => $summaries],
            ]);
        }

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'summaries' => $summaries,
            'actionOptions' => $this->actionOptions(),
            'targetCategoryOptions' => $targetCategoryMap,
            'actionLabels' => $this->actionLabels(),
            'targetTypeLabels' => $this->targetTypeLabels(),
            'filters' => [
                'action' => $actionRaw,
                'target_category' => $targetCategoryRaw,
                'actor_user_id' => $request->filled('actor_user_id') ? (int) $request->integer('actor_user_id') : null,
                'from' => $request->filled('from') ? (string) $request->string('from') : null,
                'to' => $request->filled('to') ? (string) $request->string('to') : null,
            ],
        ]);
    }

    public function show(AuditLog $auditLog): JsonResponse
    {
        $this->authorize('view', $auditLog);

        return response()->json(['data' => $auditLog]);
    }

    private function actionNormalizeMap(): array
    {
        return [
            '作成' => 'create',
            '更新' => 'update',
            '削除' => 'delete',
            '出勤打刻' => 'clock-in',
            '退勤打刻' => 'clock-out',
            'ステータス変更' => 'status-change',
            'create' => 'create',
            'update' => 'update',
            'delete' => 'delete',
            'clock-in' => 'clock-in',
            'clock-out' => 'clock-out',
            'status-change' => 'status-change',
        ];
    }

    private function actionOptions(): array
    {
        return [
            'create' => '作成',
            'update' => '更新',
            'delete' => '削除',
            'clock-in' => '出勤打刻',
            'clock-out' => '退勤打刻',
            'status-change' => 'ステータス変更',
        ];
    }

    private function actionLabels(): array
    {
        return $this->actionOptions();
    }

    private function targetTypeLabels(): array
    {
        return [
            Animal::class => '動物台帳',
            HealthRecord::class => '健康記録',
            MedicationVaccinationRecord::class => '投薬・ワクチン',
            TestResult::class => '検査結果',
            VisitProcedure::class => '通院・処置',
            AttendanceRecord::class => '勤怠',
            User::class => 'ユーザー管理',
        ];
    }

    private function targetCategoryMap(): array
    {
        return [
            'animal' => [
                'label' => '動物・診療',
                'target_types' => [
                    Animal::class,
                    HealthRecord::class,
                    MedicationVaccinationRecord::class,
                    TestResult::class,
                    VisitProcedure::class,
                ],
            ],
            'attendance' => [
                'label' => '勤怠',
                'target_types' => [AttendanceRecord::class],
            ],
            'user' => [
                'label' => 'ユーザー・権限',
                'target_types' => [User::class],
            ],
        ];
    }

    private function changeSummary(AuditLog $log): string
    {
        $before = is_array($log->before_json) ? $log->before_json : [];
        $after = is_array($log->after_json) ? $log->after_json : [];

        if ($log->action === 'create' || $before === []) {
            $keys = array_keys($after);
        } elseif ($log->action === 'delete' || $after === []) {
            $keys = array_keys($before);
        } else {
            $keys = [];
            foreach (array_unique(array_merge(array_keys($before), array_keys($after))) as $key) {
                if (($before[$key] ?? null) !== ($after[$key] ?? null)) {
                    $keys[] = $key;
                }
            }
        }

        if ($keys === []) {
            return '差分なし';
        }

        $labels = $this->auditedFieldLabels();
        $resolved = array_map(
            fn ($key): string => $labels[(string) $key] ?? (string) $key,
            array_slice($keys, 0, 4),
        );

        $suffix = count($keys) > 4 ? (' / ほか' . (count($keys) - 4) . '項目') : '';

        return implode(' / ', $resolved) . $suffix;
    }

    private function auditedFieldLabels(): array
    {
        return [
            'animal_code' => '個体コード',
            'name' => '名前',
            'species' => '種別',
            'breed' => '品種',
            'sex' => '性別',
            'status' => 'ステータス',
            'birth_date' => '生年月日',
            'microchip_no' => 'マイクロチップ番号',
            'memo' => 'メモ',
            'work_date' => '勤務日',
            'clock_in_at' => '出勤時刻',
            'clock_out_at' => '退勤時刻',
            'break_minutes' => '休憩分',
            'note' => '備考',
            'role' => 'ロール',
            'is_active' => '有効状態',
            'recorded_at' => '記録日時',
            'weight_kg' => '体重',
            'temperature_c' => '体温',
            'test_type' => '検査種別',
            'result_text' => '検査結果',
            'performed_at' => '実施日時',
            'content' => '内容',
        ];
    }
}
