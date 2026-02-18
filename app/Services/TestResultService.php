<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class TestResultService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function create(Animal $animal, array $attributes, User $actor): TestResult
    {
        return DB::transaction(function () use ($animal, $attributes, $actor): TestResult {
            $testResult = TestResult::create(Arr::only($attributes, [
                'test_type',
                'result_text',
                'tested_on',
                'judgement',
            ]) + [
                'tenant_id' => $actor->tenant_id,
                'animal_id' => $animal->id,
                'recorded_by' => $actor->id,
            ]);

            $files = Arr::get($attributes, 'files', []);
            if (is_array($files) && count($files) > 0) {
                $testResult->files()->createMany(array_map(
                    fn (array $file) => [
                        'tenant_id' => $actor->tenant_id,
                        's3_key' => $file['s3_key'],
                        'original_name' => $file['original_name'],
                        'mime_type' => $file['mime_type'],
                        'size' => $file['size'],
                        'uploaded_by' => $actor->id,
                    ],
                    $files,
                ));
            }

            $this->auditLogService->record(
                actor: $actor,
                action: 'create',
                target: $testResult,
                before: null,
                after: $testResult->load('files')->toArray(),
            );

            return $testResult;
        });
    }
}
