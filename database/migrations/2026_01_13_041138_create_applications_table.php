<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Multi-agences
            $table->foreignId('agency_id')
                ->constrained('agencies')
                ->cascadeOnDelete();

            // Agent qui gère le dossier
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Destination
            $table->foreignId('country_id')
                ->constrained('countries')
                ->cascadeOnDelete();

            $table->foreignId('visa_type_id')
                ->constrained('visa_types')
                ->cascadeOnDelete();

            // Identité du demandeur
            $table->string('applicant_full_name');
            $table->string('applicant_passport_number')->nullable();
            $table->date('applicant_passport_expiry_date')->nullable();
            $table->string('applicant_email')->nullable();
            $table->string('applicant_phone')->nullable();

            // Infos de voyage
            $table->date('travel_date')->nullable();
            $table->integer('stay_duration_days')->nullable();

            // Référence dossier interne
            $table->string('reference')->unique();

            // Statuts
            $table->string('status', 50)->default('draft'); // voir enum dans le modèle
            $table->string('payment_status', 30)->default('unpaid');

            // Montant global (agence choisit la devise)
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->string('currency', 3)->default('XAF');

            // Métadonnées diverses (JSON pour futurs besoins)
            $table->json('metadata')->nullable();
            $table->text('internal_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
