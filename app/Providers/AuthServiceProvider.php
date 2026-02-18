<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Animal;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\HealthRecord;
use App\Models\MedicationVaccinationRecord;
use App\Models\TestResult;
use App\Models\User;
use App\Models\VisitProcedure;
use App\Policies\AnimalPolicy;
use App\Policies\AttendanceRecordPolicy;
use App\Policies\AuditLogPolicy;
use App\Policies\HealthRecordPolicy;
use App\Policies\MedicationVaccinationRecordPolicy;
use App\Policies\TestResultPolicy;
use App\Policies\UserPolicy;
use App\Policies\VisitProcedurePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Animal::class => AnimalPolicy::class,
        HealthRecord::class => HealthRecordPolicy::class,
        AttendanceRecord::class => AttendanceRecordPolicy::class,
        AuditLog::class => AuditLogPolicy::class,
        MedicationVaccinationRecord::class => MedicationVaccinationRecordPolicy::class,
        TestResult::class => TestResultPolicy::class,
        User::class => UserPolicy::class,
        VisitProcedure::class => VisitProcedurePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('admin-only', fn (User $user): bool => $user->isAdmin());
    }
}
