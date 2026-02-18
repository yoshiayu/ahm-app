<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::updateOrCreate(
            ['code' => 'default'],
            ['name' => '標準施設', 'status' => 'active'],
        );

        $admin = User::updateOrCreate(
            ['tenant_id' => $tenant->id, 'email' => 'admin@ahm.local'],
            [
                'name' => '管理者ユーザー',
                'password' => Hash::make('ChangeMe-StrongPassword-123!'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
        );

        $staff = User::updateOrCreate(
            ['tenant_id' => $tenant->id, 'email' => 'staff@ahm.local'],
            [
                'name' => '一般スタッフ',
                'password' => Hash::make('ChangeMe-StrongPassword-123!'),
                'role' => User::ROLE_STAFF,
                'is_active' => true,
            ],
        );

        $animal1 = Animal::updateOrCreate(
            ['tenant_id' => $tenant->id, 'animal_code' => 'A-0001'],
            [
                'name' => 'モモ',
                'species' => '猫',
                'breed' => '雑種',
                'sex' => 'female',
                'birth_date' => '2022-04-15',
                'status' => 'active',
                'memo' => '初期データ',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ],
        );

        $animal2 = Animal::updateOrCreate(
            ['tenant_id' => $tenant->id, 'animal_code' => 'A-0002'],
            [
                'name' => 'クロ',
                'species' => '犬',
                'breed' => '柴犬',
                'sex' => 'male',
                'birth_date' => '2021-10-08',
                'status' => 'active',
                'memo' => '初期データ',
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ],
        );

        $today = CarbonImmutable::today();
        $yesterday = $today->subDay();

        $upsertAttendance = function (int $userId, CarbonImmutable $day, int $inHour, int $inMinute, int $outHour, int $outMinute, int $breakMinutes) use ($tenant): void {
            $existing = AttendanceRecord::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $userId)
                ->whereDate('work_date', $day->toDateString())
                ->first();

            if ($existing === null) {
                AttendanceRecord::create([
                    'tenant_id' => $tenant->id,
                    'user_id' => $userId,
                    'work_date' => $day->toDateString(),
                    'clock_in_at' => $day->setTime($inHour, $inMinute),
                    'clock_out_at' => $day->setTime($outHour, $outMinute),
                    'break_minutes' => $breakMinutes,
                    'note' => '初期データ',
                ]);

                return;
            }

            $existing->fill([
                'clock_in_at' => $day->setTime($inHour, $inMinute),
                'clock_out_at' => $day->setTime($outHour, $outMinute),
                'break_minutes' => $breakMinutes,
                'note' => '初期データ',
            ])->save();
        };

        $upsertAttendance((int) $admin->id, $today, 9, 5, 18, 2, 60);
        $upsertAttendance((int) $staff->id, $yesterday, 8, 55, 17, 40, 45);

        AuditLog::updateOrCreate(
            ['request_id' => 'seed-init-animal-1'],
            [
                'tenant_id' => $tenant->id,
                'actor_user_id' => $admin->id,
                'action' => 'create',
                'target_type' => Animal::class,
                'target_id' => (string) $animal1->id,
                'before_json' => null,
                'after_json' => ['animal_code' => $animal1->animal_code, 'name' => $animal1->name],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'seed',
                'created_at' => $yesterday->setTime(10, 0),
            ],
        );

        AuditLog::updateOrCreate(
            ['request_id' => 'seed-init-animal-2'],
            [
                'tenant_id' => $tenant->id,
                'actor_user_id' => $admin->id,
                'action' => 'create',
                'target_type' => Animal::class,
                'target_id' => (string) $animal2->id,
                'before_json' => null,
                'after_json' => ['animal_code' => $animal2->animal_code, 'name' => $animal2->name],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'seed',
                'created_at' => $yesterday->setTime(10, 5),
            ],
        );

        AuditLog::updateOrCreate(
            ['request_id' => 'seed-init-attendance-1'],
            [
                'tenant_id' => $tenant->id,
                'actor_user_id' => $staff->id,
                'action' => 'clock-in',
                'target_type' => AttendanceRecord::class,
                'target_id' => (string) AttendanceRecord::query()
                    ->where('tenant_id', $tenant->id)
                    ->where('user_id', $staff->id)
                    ->whereDate('work_date', $yesterday->toDateString())
                    ->value('id'),
                'before_json' => null,
                'after_json' => ['work_date' => $yesterday->toDateString()],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'seed',
                'created_at' => $yesterday->setTime(8, 55),
            ],
        );
    }
}
