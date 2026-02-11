<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('agency_id')
                ->nullable()
                ->after('id')
                ->constrained('agencies')
                ->nullOnDelete();

            $table->string('role', 30)
                ->default('agent')
                ->after('email');

            $table->boolean('is_active')
                ->default(true)
                ->after('role');

            // préférence de langue pour l’utilisateur : fr ou en
            $table->string('locale', 5)
                ->default('fr')
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
            $table->dropColumn(['role', 'is_active', 'locale']);
        });
    }
};
