<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Animal\StoreAnimalRequest;
use App\Http\Requests\Animal\UpdateAnimalRequest;
use App\Models\Animal;
use App\Repositories\AnimalRepository;
use App\Services\AnimalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnimalController extends Controller
{
    public function __construct(
        private readonly AnimalService $animalService,
        private readonly AnimalRepository $animalRepository,
    ) {
    }

    public function index(Request $request): JsonResponse|View
    {
        $this->authorize('viewAny', Animal::class);

        $statusRaw = $request->filled('status') ? (string) $request->string('status') : null;
        $statusMap = [
            '稼働中' => 'active',
            '有効' => 'active',
            'active' => 'active',
            '停止' => 'inactive',
            '無効' => 'inactive',
            'inactive' => 'inactive',
            '死亡' => 'deceased',
            'deceased' => 'deceased',
        ];

        $filters = [
            'name' => $request->filled('name') ? (string) $request->string('name') : null,
            'species' => $request->filled('species') ? (string) $request->string('species') : null,
            'status' => $statusRaw !== null ? ($statusMap[$statusRaw] ?? $statusRaw) : null,
        ];
        $animals = $this->animalRepository->searchPaginated($filters);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $animals,
            ]);
        }

        return view('animals.index', [
            'animals' => $animals,
            'filters' => $filters,
            'speciesOptions' => $this->speciesOptions(),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Animal::class);

        return view('animals.create', [
            'speciesBreeds' => $this->speciesBreeds(),
            'sexOptions' => $this->sexOptions(),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function show(Request $request, Animal $animal): JsonResponse|View
    {
        $this->authorize('view', $animal);

        $animal->load(['healthRecords' => fn ($query) => $query->latest('recorded_at')->limit(20)]);

        if (! $request->expectsJson()) {
            return view('animals.show', ['animal' => $animal]);
        }

        return response()->json(['data' => $animal]);
    }

    public function store(StoreAnimalRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Animal::class);

        $animal = $this->animalService->create($request->validated(), $request->user());

        if (! $request->expectsJson()) {
            return redirect()
                ->route('animals.edit', $animal)
                ->with('success', '動物情報を登録しました。');
        }

        return response()->json(['data' => $animal], 201);
    }

    public function edit(Animal $animal): View
    {
        $this->authorize('update', $animal);

        return view('animals.edit', [
            'animal' => $animal,
            'speciesBreeds' => $this->speciesBreeds(),
            'sexOptions' => $this->sexOptions(),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function update(UpdateAnimalRequest $request, Animal $animal): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $animal);

        $animal = $this->animalService->update($animal, $request->validated(), $request->user());

        if (! $request->expectsJson()) {
            return redirect()
                ->route('animals.edit', $animal)
                ->with('success', '動物情報を更新しました。');
        }

        return response()->json(['data' => $animal]);
    }

    public function destroy(Request $request, Animal $animal): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $animal);

        $this->animalService->delete($animal, $request->user());

        if (! $request->expectsJson()) {
            return redirect()
                ->route('animals.index')
                ->with('success', '動物情報を削除しました。');
        }

        return response()->json(status: 204);
    }

    public function photo(Animal $animal): StreamedResponse
    {
        $this->authorize('view', $animal);

        if ($animal->photo_path === null || ! Storage::disk('public')->exists($animal->photo_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($animal->photo_path);
    }

    private function speciesBreeds(): array
    {
        $map = config('pet_taxonomy.species_breeds', []);

        return is_array($map) ? $map : [];
    }

    private function speciesOptions(): array
    {
        return array_keys($this->speciesBreeds());
    }

    private function sexOptions(): array
    {
        $map = config('pet_taxonomy.sexes', []);

        return is_array($map) ? $map : [];
    }

    private function statusOptions(): array
    {
        $map = config('pet_taxonomy.statuses', []);

        return is_array($map) ? $map : [];
    }
}
