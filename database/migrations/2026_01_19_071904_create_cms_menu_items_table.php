<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_menu_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('menu_id')
                ->constrained('cms_menus')
                ->cascadeOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('cms_menu_items')
                ->nullOnDelete();

            $table->string('title');

            // type de lien : article, section, url
            $table->enum('type', ['article', 'section', 'url'])->default('article');

            // reference vers article / section
            $table->unsignedBigInteger('reference_id')->nullable();

            // pour type=url
            $table->string('url')->nullable();
            $table->string('target')->default('_self');

            $table->unsignedInteger('ordering')->default(0);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_menu_items');
    }
};
