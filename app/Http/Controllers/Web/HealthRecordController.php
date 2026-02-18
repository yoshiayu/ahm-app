<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\HealthRecord\StoreHealthRecordRequest;
use App\Models\Animal;
use App\Models\HealthRecord;
use App\Repositories\HealthRecordRepository;
use App\Services\HealthRecordService;
use Illuminate\Http\JsonResponse;

class HealthRecordController extends Controller
{
    public function __construct(
        private readonly HealthRecordService $healthRecordService,
        private readonly HealthRecordRepository $healthRecordRepository,
    ) {
    }

    public function index(Animal $animal): JsonResponse
    {
        $this->authorize('view', $animal);

        $records = $this->healthRecordRepository->paginateByAnimal((int) $animal->id);

        return response()->json(['data' => $records]);
    }

    public function store(StoreHealthRecordRequest $request, Animal $animal): JsonResponse
    {
        $this->authorize('create', HealthRecord::class);
        $this->authorize('view', $animal);

        $record = $this->healthRecordService->create($animal, $request->validated(), $request->user());

        return response()->json(['data' => $record], 201);
    }
}
