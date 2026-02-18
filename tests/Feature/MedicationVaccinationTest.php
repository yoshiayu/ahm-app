<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MedicationVaccinationTest extends TestCase
{
    use RefreshDatabase;

    public function test_next_due_date_before_administered_date_is_rejected(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $staff = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff',
            'email' => 'mv_staff@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);
        $animal = Animal::create([
            'tenant_id' => $tenant->id,
            'animal_code' => 'A-0100',
            'name' => 'Pochi',
            'species' => 'dog',
            'status' => 'active',
        ]);

        $response = $this->actingAs($staff)->postJson('/animals/' . $animal->id . '/medication-vaccinations', [
            'record_type' => 'vaccine',
            'item_name' => 'Rabies',
            'dosage' => '1',
            'administered_on' => '2026-02-17',
            'next_due_on' => '2026-02-01',
        ]);

        $response->assertStatus(422);
    }
}
