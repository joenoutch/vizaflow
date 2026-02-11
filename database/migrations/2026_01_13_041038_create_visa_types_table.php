<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visa_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();

            $table->string('code')->unique();  // ex: TOURIST-SHORT-STAY
            $table->string('name_fr');         // ex: Tourisme court séjour
            $table->string('name_en');         // ex: Short-stay tourism

            $table->integer('default_duration_days')->nullable(); // 90j, etc.
            $table->boolean('requires_appointment')->default(true);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visa_types');
    }
};
