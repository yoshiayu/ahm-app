<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('animal_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('test_type', 100);
            $table->text('result_text')->nullable();
            $table->date('tested_on');
            $table->string('judgement', 50)->nullable();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'animal_id', 'tested_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};
