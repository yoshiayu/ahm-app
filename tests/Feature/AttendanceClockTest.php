<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AttendanceClockTest extends TestCase
{
    use RefreshDatabase;

    public function test_clock_out_before_clock_in_is_rejected(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $staff = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->postJson('/attendance/clock-out');

        $response->assertStatus(422);
        $response->assertJsonPath('error.code', 'ATTENDANCE_RULE_VIOLATION');
    }

    public function test_staff_can_clock_in_and_clock_out_once_per_day(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant A', 'code' => 'T-A', 'status' => 'active']);
        $staff = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Staff',
            'email' => 'staff2@example.com',
            'password' => Hash::make('password-password'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->actingAs($staff)->postJson('/attendance/clock-in')->assertCreated();
        $this->actingAs($staff)->postJson('/attendance/clock-out')->assertOk();
        $this->actingAs($staff)->postJson('/attendance/clock-in')->assertStatus(422);
    }
}
