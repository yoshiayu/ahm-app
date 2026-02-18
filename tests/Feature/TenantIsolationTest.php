<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_view_animal_from_another_tenant(): void
    {
        $tenantA = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'Tenant B', 'code' => 'T-B', 'status' => 'active']);

        $userB = User::create([
            'tenant_id' => $tenantB->id,
            'name' => 'User B',
            'email' => 'userb@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $animalA = Animal::create([
            'tenant_id' => $tenantA->id,
            'animal_code' => 'A-0002',
            'name' => 'Kuro',
            'species' => 'dog',
            'status' => 'active',
        ]);

        $response = $this->actingAs($userB)->getJson('/animals/' . $animalA->id);

        $this->assertContains($response->status(), [403, 404]);
    }
}
