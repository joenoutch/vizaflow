<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_menus', function (Blueprint $table) {
            $table->id();
			$table->string('name')->unique();
            $table->string('title');
            $table->string('location')->nullable(); // main, footer, sidebar-left…
			$table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
			$table->unsignedInteger('ordering')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_menus');
    }
};
