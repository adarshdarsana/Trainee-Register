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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('pen')->unique();
            $table->string('designation');
            $table->string('rank_number')->nullable();
            $table->string('station_office');
            $table->string('district');
            $table->string('region');
            $table->enum('executive_status', ['Executive', 'Non-Executive']);
            $table->date('date_of_entry');
            $table->date('date_of_birth');
            $table->date('date_of_retirement');
            $table->string('academic_qualification');
            $table->string('technical_qualification')->nullable();
            $table->text('home_address');
            $table->text('particulars_remarks')->nullable();
            $table->text('general_remarks')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('district');
            $table->index('region');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
