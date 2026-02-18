<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitProcedure\StoreVisitProcedureRequest;
use App\Models\Animal;
use App\Models\VisitProcedure;
use App\Services\VisitProcedureService;
use Illuminate\Http\JsonResponse;

class VisitProcedureController extends Controller
{
    public function __construct(private readonly VisitProcedureService $service)
    {
    }

    public function index(Animal $animal): JsonResponse
    {
        $this->authorize('view', $animal);

        $records = VisitProcedure::query()
            ->where('animal_id', $animal->id)
            ->latest('performed_at')
            ->paginate(20);

        return response()->json(['data' => $records]);
    }

    public function store(StoreVisitProcedureRequest $request, Animal $animal): JsonResponse
    {
        $this->authorize('create', VisitProcedure::class);
        $this->authorize('view', $animal);

        $record = $this->service->create($animal, $request->validated(), $request->user());

        return response()->json(['data' => $record], 201);
    }
}
