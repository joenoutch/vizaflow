<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visa_applications', function (Blueprint $table) {
            $table->id();

            // Lien avec l'utilisateur connecté
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Référence de dossier
            $table->string('reference')->unique();

            // Infos de base du dossier
            $table->string('country');      // Pays de destination (France, Belgique, Canada…)
            $table->string('embassy');      // Ambassade / Consulat (ex: "Ambassade de France à Yaoundé")
            $table->string('visa_type');    // Tourisme, famille, études, etc.

            // Statut du dossier
            // Valeurs possibles : draft, submitted, in_review, approved, rejected
            $table->string('status')->default('draft');

            // Dates importantes (optionnelles pour le moment)
            $table->timestamp('submitted_at')->nullable();      // Date d’envoi du dossier
            $table->timestamp('appointment_at')->nullable();    // Date de rendez-vous biométrique
            $table->timestamp('decision_at')->nullable();       // Date de décision (visa accordé/refusé)

            // Zone libre pour stocker des infos supplémentaires (JSON)
            $table->json('meta')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_applications');
    }
};
