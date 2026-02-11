<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('application_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();

            // ex: draft, profile, documents, payment, appointment, biometrics, decision, delivery
            $table->string('key', 60);
            $table->string('label', 120);

            // pending | in_progress | done | blocked
            $table->string('state', 20)->default('pending');

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->unique(['application_id', 'key']);
            $table->index(['application_id', 'state']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_steps');
    }
};
