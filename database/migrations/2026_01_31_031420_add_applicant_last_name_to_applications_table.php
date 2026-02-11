<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'applicant_last_name')) {
                $table->string('applicant_last_name', 255)->nullable()->after('applicant_full_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'applicant_last_name')) {
                $table->dropColumn('applicant_last_name');
            }
        });
    }
};
