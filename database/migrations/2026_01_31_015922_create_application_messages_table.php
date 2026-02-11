<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('application_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();

            // client | agent | admin | system
            $table->string('sender_type', 20)->default('client');
            $table->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->text('body');

            // optionnel: json pour pièces jointes, métadonnées
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->index(['application_id', 'sender_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_messages');
    }
};
