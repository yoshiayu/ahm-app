<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medication_vaccination_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('animal_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('record_type', 20);
            $table->string('item_name');
            $table->string('dosage', 100);
            $table->string('unit', 30)->nullable();
            $table->date('administered_on');
            $table->date('next_due_on')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'animal_id', 'administered_on']);
            $table->index(['tenant_id', 'next_due_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_vaccination_records');
    }
};
