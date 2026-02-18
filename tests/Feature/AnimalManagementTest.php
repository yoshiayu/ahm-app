<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnimalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_animal_and_audit_log_is_recorded(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $admin = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->postJson('/animals', [
            'animal_code' => 'A-0001',
            'name' => 'Momo',
            'species' => 'cat',
            'status' => 'active',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('animals', [
            'tenant_id' => $tenant->id,
            'animal_code' => 'A-0001',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'tenant_id' => $tenant->id,
            'action' => 'create',
            'target_type' => 'App\\Models\\Animal',
        ]);
    }
}
