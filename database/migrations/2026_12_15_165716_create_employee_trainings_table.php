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
        Schema::create('employee_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->enum('category', ['basic', 'in_service', 'img', 'ncdc_nfsc', 'other']);
            $table->string('course_name');
            $table->string('stp_type')->nullable();
            $table->string('batch_number')->nullable();
            $table->string('order_details')->nullable();
            $table->string('station')->nullable();
            $table->string('duration_text')->nullable();
            $table->date('duration_from')->nullable();
            $table->date('duration_to')->nullable();
            $table->string('training_centre')->nullable();
            $table->string('station_attachment')->nullable();
            $table->string('conducted_by')->nullable();
            $table->string('result')->nullable();
            $table->unsignedInteger('theory_attempts')->nullable();
            $table->unsignedInteger('practical_attempts')->nullable();
            $table->string('result_order_details')->nullable();
            $table->text('remarks')->nullable();
            $table->string('employee_signature')->nullable();
            $table->string('officer_signature')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_trainings');
    }
};
