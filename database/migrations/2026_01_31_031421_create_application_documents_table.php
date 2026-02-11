<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('application_id');

            $table->string('doc_key', 80);            // passport, photo, bank_statement...
            $table->string('doc_label', 160)->nullable();
            $table->string('file_path', 500);         // storage path
            $table->string('original_name', 255)->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->string('review_status', 30)->default('pending'); // pending, accepted, rejected
            $table->text('review_comment')->nullable();

            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnDelete();
            $table->index(['application_id', 'doc_key']);
            $table->index(['application_id', 'review_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};
