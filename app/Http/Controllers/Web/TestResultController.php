<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestResult\StoreTestResultRequest;
use App\Models\Animal;
use App\Models\TestResult;
use App\Services\TestResultService;
use Illuminate\Http\JsonResponse;

class TestResultController extends Controller
{
    public function __construct(private readonly TestResultService $service)
    {
    }

    public function index(Animal $animal): JsonResponse
    {
        $this->authorize('view', $animal);

        $records = TestResult::query()
            ->with('files')
            ->where('animal_id', $animal->id)
            ->latest('tested_on')
            ->paginate(20);

        return response()->json(['data' => $records]);
    }

    public function store(StoreTestResultRequest $request, Animal $animal): JsonResponse
    {
        $this->authorize('create', TestResult::class);
        $this->authorize('view', $animal);

        $record = $this->service->create($animal, $request->validated(), $request->user());

        return response()->json(['data' => $record->load('files')], 201);
    }
}
