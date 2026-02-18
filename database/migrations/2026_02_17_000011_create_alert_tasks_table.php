<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alert_tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('alert_type', 50);
            $table->string('source_type', 100);
            $table->string('source_id', 100);
            $table->foreignId('animal_id')->nullable()->constrained()->nullOnDelete();
            $table->date('due_on');
            $table->string('status', 20)->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'status', 'due_on']);
            $table->index(['tenant_id', 'alert_type', 'due_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_tasks');
    }
};
