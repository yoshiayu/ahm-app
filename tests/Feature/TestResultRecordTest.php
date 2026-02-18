<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TestResultRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_create_test_result_with_file_metadata(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $staff = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff',
            'email' => 'test_staff@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);
        $animal = Animal::create([
            'tenant_id' => $tenant->id,
            'animal_code' => 'A-0200',
            'name' => 'Mimi',
            'species' => 'cat',
            'status' => 'active',
        ]);

        $response = $this->actingAs($staff)->postJson('/animals/' . $animal->id . '/test-results', [
            'test_type' => 'blood',
            'tested_on' => '2026-02-16',
            'result_text' => 'No critical issue',
            'files' => [
                [
                    's3_key' => 'tenants/1/tests/abc123.pdf',
                    'original_name' => 'abc123.pdf',
                    'mime_type' => 'application/pdf',
                    'size' => 10240,
                ],
            ],
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('test_results', ['tenant_id' => $tenant->id, 'test_type' => 'blood']);
        $this->assertDatabaseHas('test_result_files', ['tenant_id' => $tenant->id, 'original_name' => 'abc123.pdf']);
        $this->assertDatabaseHas('audit_logs', ['tenant_id' => $tenant->id, 'target_type' => 'App\\Models\\TestResult']);
    }
}
