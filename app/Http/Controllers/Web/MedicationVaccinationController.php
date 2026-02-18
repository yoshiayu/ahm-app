<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicationVaccination\StoreMedicationVaccinationRequest;
use App\Models\Animal;
use App\Models\MedicationVaccinationRecord;
use App\Services\MedicationVaccinationService;
use Illuminate\Http\JsonResponse;

class MedicationVaccinationController extends Controller
{
    public function __construct(private readonly MedicationVaccinationService $service)
    {
    }

    public function index(Animal $animal): JsonResponse
    {
        $this->authorize('view', $animal);

        $records = MedicationVaccinationRecord::query()
            ->where('animal_id', $animal->id)
            ->latest('administered_on')
            ->paginate(20);

        return response()->json(['data' => $records]);
    }

    public function store(StoreMedicationVaccinationRequest $request, Animal $animal): JsonResponse
    {
        $this->authorize('create', MedicationVaccinationRecord::class);
        $this->authorize('view', $animal);

        $record = $this->service->create($animal, $request->validated(), $request->user());

        return response()->json(['data' => $record], 201);
    }
}
