<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_articles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained('cms_sections')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('intro_text')->nullable();
            $table->longText('content')->nullable();

            $table->enum('status', ['draft', 'published', 'archived'])
                ->default('draft');

            $table->timestamp('published_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedInteger('ordering')->default(0);

            $table->boolean('is_featured')->default(false);

            $table->json('meta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_articles');
    }
};
