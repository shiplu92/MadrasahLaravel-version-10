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
        Schema::create('students_monthly_frees', function (Blueprint $table) {
            $table->id();

   $table->string('student_id')->nullable();
    $table->string('student_name')->nullable();
   
             $table->string('student_phone')->nullable();

  $table->string('present_address')->nullable();
             
  $table->string('student_Father')->nullable();

               $table->string('Monthly_free')->nullable();
            $table->string('Amount')->nullable();
            $table->string('year_id')->nullable();
            $table->string('class_id')->nullable();
            $table->string('roll_no')->nullable();
            $table->string('group_id')->nullable();
            $table->string('date')->nullable();
            $table->integer('status')->nullable();
















            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students_monthly_frees');
    }
};
