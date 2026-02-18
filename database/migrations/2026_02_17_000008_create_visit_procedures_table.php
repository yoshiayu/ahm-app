<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visit_procedures', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('animal_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamp('performed_at');
            $table->foreignId('staff_user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('content');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'animal_id', 'performed_at']);
            $table->index(['tenant_id', 'staff_user_id', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_procedures');
    }
};
