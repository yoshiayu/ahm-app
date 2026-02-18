<?php

declare(strict_types=1);

use App\Http\Controllers\Web\Admin\AuditLogController;
use App\Http\Controllers\Web\Admin\UserController;
use App\Http\Controllers\Web\AnimalController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AttendanceController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HealthRecordController;
use App\Http\Controllers\Web\MedicationVaccinationController;
use App\Http\Controllers\Web\TestResultController;
use App\Http\Controllers\Web\VisitProcedureController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SetCurrentTenant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/healthz', fn () => response()->json(['status' => 'ok']))->name('healthz');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', SetCurrentTenant::class])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/animals', [AnimalController::class, 'index'])->name('animals.index');
    Route::get('/animals/create', [AnimalController::class, 'create'])->name('animals.create');
    Route::post('/animals', [AnimalController::class, 'store'])->name('animals.store');
    Route::get('/animals/{animal}/edit', [AnimalController::class, 'edit'])->name('animals.edit');
    Route::get('/animals/{animal}/photo', [AnimalController::class, 'photo'])->name('animals.photo');
    Route::get('/animals/{animal}', [AnimalController::class, 'show'])->name('animals.show');
    Route::put('/animals/{animal}', [AnimalController::class, 'update'])->name('animals.update');
    Route::delete('/animals/{animal}', [AnimalController::class, 'destroy'])->name('animals.destroy');

    Route::get('/animals/{animal}/health-records', [HealthRecordController::class, 'index'])->name('animals.health-records.index');
    Route::post('/animals/{animal}/health-records', [HealthRecordController::class, 'store'])->name('animals.health-records.store');

    Route::get('/animals/{animal}/medication-vaccinations', [MedicationVaccinationController::class, 'index'])->name('animals.medication-vaccinations.index');
    Route::post('/animals/{animal}/medication-vaccinations', [MedicationVaccinationController::class, 'store'])->name('animals.medication-vaccinations.store');

    Route::get('/animals/{animal}/test-results', [TestResultController::class, 'index'])->name('animals.test-results.index');
    Route::post('/animals/{animal}/test-results', [TestResultController::class, 'store'])->name('animals.test-results.store');

    Route::get('/animals/{animal}/visit-procedures', [VisitProcedureController::class, 'index'])->name('animals.visit-procedures.index');
    Route::post('/animals/{animal}/visit-procedures', [VisitProcedureController::class, 'store'])->name('animals.visit-procedures.store');

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');
    Route::get('/attendance/{attendanceRecord}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
    Route::put('/attendance/{attendanceRecord}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('/attendance/{attendanceRecord}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

    Route::middleware([EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.update-status');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
    });
});
