<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();

            // Infos de base envoyées depuis le formulaire de contact
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');

            // Métadonnées utiles pour le suivi
            $table->string('source')->nullable(); // ex: 'contact_page', 'support', etc.

            // Statut du traitement
            $table->string('status')->default('new'); 
            // valeurs possibles: new, in_progress, done, archived

            $table->timestamp('read_at')->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->unsignedBigInteger('handled_by_user_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
