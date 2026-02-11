<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agency_id')
                ->constrained('agencies')
                ->cascadeOnDelete();

            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            $table->date('date');
            $table->time('time');

            $table->string('location')->nullable();

            // statut rendez-vous
            $table->string('status', 30)
                ->default('scheduled'); // scheduled, completed, missed, cancelled

            // Option pour limiter les RDV par créneau + futur anti-surbooking
            $table->unsignedInteger('slot_capacity')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
