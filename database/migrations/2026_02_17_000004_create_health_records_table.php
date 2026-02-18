<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('animal_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamp('recorded_at');
            $table->unsignedInteger('weight_g')->nullable();
            $table->decimal('temperature_c', 4, 1)->nullable();
            $table->unsignedInteger('pulse')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('memo')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'animal_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
