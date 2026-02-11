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
		Schema::table('cms_modules', function (Blueprint $table) {
			$table->string('page', 50)->nullable()->index()->after('position');
		});

		// Comme tes modules actuels sont ceux de l'accueil, on les rattache à "home"
		DB::table('cms_modules')->whereNull('page')->update(['page' => 'home']);
	}
	
	/**
     * Reverse the migrations.
     */
	public function down(): void
	{
		Schema::table('cms_modules', function (Blueprint $table) {
			$table->dropIndex(['page']);
			$table->dropColumn('page');
		});
	}

};
