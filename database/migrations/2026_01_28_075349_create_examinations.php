<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('patient_id');
            $table->string('examination_code', 50)->unique();
            $table->enum('eye_type', ['left', 'right', 'both'])->default('both');
            $table->json('images');
            $table->json('original_images');
            $table->json('ai_analysis')->nullable();
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'review_needed'])->default('pending');
            $table->text('technician_notes')->nullable();
            $table->date('examination_date');
            $table->time('examination_time');
            $table->string('device_info', 255)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index('patient_id');
            $table->index('examination_code');
            $table->index('status');
            $table->index('created_by');
            $table->index('examination_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('examinations');
    }
};