<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_modules', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('position'); // header, sidebar-left, sidebar-right, footer…

            // simple v1 : module de type “custom_html”
            $table->enum('type', ['custom_html'])->default('custom_html');

            $table->longText('content')->nullable(); // HTML via éditeur riche

            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('ordering')->default(0);

            // éventuellement scope par menu/route plus tard
            $table->json('visibility_rules')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_modules');
    }
};
