<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AnimalService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function create(array $attributes, User $actor): Animal
    {
        $storedPhotoPath = null;

        try {
            return DB::transaction(function () use ($attributes, $actor, &$storedPhotoPath): Animal {
                $photo = $this->extractPhoto($attributes);
                if ($photo !== null) {
                    $storedPhotoPath = $this->storePhoto($photo, (int) $actor->tenant_id);
                }

                $animal = Animal::create(Arr::only($attributes, [
                    'animal_code',
                    'name',
                    'species',
                    'breed',
                    'sex',
                    'birth_date',
                    'microchip_no',
                    'status',
                    'memo',
                ]) + [
                    'tenant_id' => $actor->tenant_id,
                    'photo_path' => $storedPhotoPath,
                    'created_by' => $actor->id,
                    'updated_by' => $actor->id,
                ]);

                $this->auditLogService->record(
                    actor: $actor,
                    action: 'create',
                    target: $animal,
                    before: null,
                    after: $animal->toArray(),
                );

                return $animal;
            });
        } catch (Throwable $e) {
            if ($storedPhotoPath !== null) {
                Storage::disk('public')->delete($storedPhotoPath);
            }

            throw $e;
        }
    }

    public function update(Animal $animal, array $attributes, User $actor): Animal
    {
        $newPhotoPath = null;
        $oldPhotoPathToDelete = null;

        try {
            $updatedAnimal = DB::transaction(function () use ($animal, $attributes, $actor, &$newPhotoPath, &$oldPhotoPathToDelete): Animal {
                $before = $animal->toArray();
                $photo = $this->extractPhoto($attributes);

                if ($photo !== null) {
                    $newPhotoPath = $this->storePhoto($photo, (int) $actor->tenant_id);
                    if ($animal->photo_path !== null && $animal->photo_path !== $newPhotoPath) {
                        $oldPhotoPathToDelete = $animal->photo_path;
                    }
                    $animal->photo_path = $newPhotoPath;
                } elseif ($this->shouldRemovePhoto($attributes) && $animal->photo_path !== null) {
                    $oldPhotoPathToDelete = $animal->photo_path;
                    $animal->photo_path = null;
                }

                $animal->fill(Arr::only($attributes, [
                    'name',
                    'species',
                    'breed',
                    'sex',
                    'birth_date',
                    'microchip_no',
                    'status',
                    'memo',
                ]));
                $animal->updated_by = $actor->id;
                $animal->save();

                $this->auditLogService->record(
                    actor: $actor,
                    action: 'update',
                    target: $animal,
                    before: $before,
                    after: $animal->fresh()?->toArray(),
                );

                return $animal;
            });
        } catch (Throwable $e) {
            if ($newPhotoPath !== null) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        if ($oldPhotoPathToDelete !== null) {
            Storage::disk('public')->delete($oldPhotoPathToDelete);
        }

        return $updatedAnimal;
    }

    public function delete(Animal $animal, User $actor): void
    {
        DB::transaction(function () use ($animal, $actor): void {
            $before = $animal->toArray();
            $animal->delete();

            $this->auditLogService->record(
                actor: $actor,
                action: 'delete',
                target: $animal,
                before: $before,
                after: null,
            );
        });
    }

    private function extractPhoto(array $attributes): ?UploadedFile
    {
        $photo = $attributes['photo'] ?? null;

        return $photo instanceof UploadedFile ? $photo : null;
    }

    private function shouldRemovePhoto(array $attributes): bool
    {
        return (bool) ($attributes['remove_photo'] ?? false);
    }

    private function storePhoto(UploadedFile $photo, int $tenantId): string
    {
        return $photo->store('animals/' . $tenantId, 'public');
    }
}
