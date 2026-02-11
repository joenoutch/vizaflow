<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Fix duplicate table issue
        if (Schema::hasTable('application_status_histories')) {
            Schema::dropIfExists('application_status_histories_old');
        }
        
        // Add missing columns to applications table
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'current_step')) {
                $table->string('current_step')->default('creation')->after('payment_status');
            }
            if (!Schema::hasColumn('applications', 'progress_percentage')) {
                $table->integer('progress_percentage')->default(0)->after('current_step');
            }
            if (!Schema::hasColumn('applications', 'submission_date')) {
                $table->timestamp('submission_date')->nullable()->after('internal_notes');
            }
        });
        
        // Create centers table (missing from schema)
        if (!Schema::hasTable('centers')) {
            Schema::create('centers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->string('city');
                $table->text('address');
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('country')->default('CM');
                $table->boolean('is_active')->default(true);
                $table->integer('daily_capacity')->default(50);
                $table->time('opening_time')->default('08:00:00');
                $table->time('closing_time')->default('17:00:00');
                $table->json('working_days')->nullable(); // ['monday', 'tuesday', ...]
                $table->timestamps();
            });
        }
        
        // Create appointment slots table
        if (!Schema::hasTable('appointment_slots')) {
            Schema::create('appointment_slots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('center_id')->constrained()->onDelete('cascade');
                $table->date('date');
                $table->time('time');
                $table->integer('capacity')->default(1);
                $table->integer('booked')->default(0);
                $table->boolean('is_available')->default(true);
                $table->timestamps();
                
                $table->unique(['center_id', 'date', 'time']);
                $table->index(['date', 'is_available']);
            });
        }
        
        // Add foreign key to appointments if missing
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'slot_id')) {
                $table->foreignId('slot_id')->nullable()->after('application_id')
                    ->constrained('appointment_slots')->nullOnDelete();
            }
        });
    }
    
    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['current_step', 'progress_percentage', 'submission_date']);
        });
        
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['slot_id']);
            $table->dropColumn('slot_id');
        });
        
        Schema::dropIfExists('appointment_slots');
        Schema::dropIfExists('centers');
    }
};