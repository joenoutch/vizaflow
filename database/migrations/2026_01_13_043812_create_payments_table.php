<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agency_id')
                ->constrained('agencies')
                ->cascadeOnDelete();

            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();

            // ex: mtn_momo, orange_money, cash, card…
            $table->string('provider', 50);

            // statut interne
            $table->string('status', 30)
                ->default('pending'); // pending, success, failed, refunded

            // Montant
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('XAF');

            // Références
            $table->string('internal_reference')->unique();   // ex: PAY-VF-XXXX
            $table->string('external_reference')->nullable(); // ID renvoyé par l’opérateur

            // Callback / données brutes opérateur
            $table->json('provider_payload')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
