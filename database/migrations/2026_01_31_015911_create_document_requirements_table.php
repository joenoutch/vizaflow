<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('document_requirements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->foreignId('visa_type_id')->constrained('visa_types')->cascadeOnDelete();

            $table->string('doc_key', 80);     // ex: passport, photo, bank_statement
            $table->string('name', 180);       // ex: Passeport (copie)
            $table->text('description')->nullable();

            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);

            // optionnel: lien vers modèle, exemple, etc.
            $table->string('sample_url')->nullable();

            $table->timestamps();

            $table->unique(['country_id', 'visa_type_id', 'doc_key']);
            $table->index(['country_id', 'visa_type_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_requirements');
    }
};
