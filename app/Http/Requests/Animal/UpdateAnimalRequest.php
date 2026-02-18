<?php

declare(strict_types=1);

namespace App\Http\Requests\Animal;

use App\Models\Animal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $animal = $this->route('animal');

        return $animal instanceof Animal && $this->user()?->can('update', $animal) === true;
    }

    public function rules(): array
    {
        $tenantId = (int) $this->user()->tenant_id;
        $speciesMap = config('pet_taxonomy.species_breeds', []);
        $speciesList = array_keys(is_array($speciesMap) ? $speciesMap : []);
        /** @var Animal $animal */
        $animal = $this->route('animal');

        return [
            'name' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:100', Rule::in($speciesList)],
            'breed' => [
                'required',
                'string',
                'max:100',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $species = (string) $this->input('species');
                    $allowedBreeds = config("pet_taxonomy.species_breeds.{$species}", []);
                    if (! is_array($allowedBreeds) || ! in_array((string) $value, $allowedBreeds, true)) {
                        $fail('品種は選択肢から選んでください。');
                    }
                },
            ],
            'sex' => ['nullable', Rule::in(['male', 'female', 'unknown'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'microchip_no' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('animals', 'microchip_no')
                    ->ignore($animal->id)
                    ->where(fn ($query) => $query->where('tenant_id', $tenantId)->whereNull('deleted_at')),
            ],
            'status' => ['required', Rule::in(['active', 'inactive', 'deceased'])],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_photo' => ['nullable', 'boolean'],
            'memo' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
