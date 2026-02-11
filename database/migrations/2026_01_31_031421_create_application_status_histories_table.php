<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('application_status_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('application_id');
            $table->string('status', 50);               // draft, submitted, processing, approved, refused...
            $table->string('label', 120)->nullable();   // "Dossier soumis", "En traitement", etc.
            $table->text('comment')->nullable();        // détail / message
            $table->boolean('is_public')->default(true);// visible côté client ou non

            $table->unsignedBigInteger('changed_by')->nullable(); // admin/agent/user
            $table->timestamp('changed_at')->nullable();          // date réelle d’action
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnDelete();
            $table->index(['application_id', 'status']);
            $table->index(['application_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_histories');
    }
};
