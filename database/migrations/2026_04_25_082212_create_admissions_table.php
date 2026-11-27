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
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable();
            $table->string('name_bangla')->nullable();
              $table->string('name_english')->nullable();


  $table->string('guardian_mobile')->nullable();
              $table->string('father_name')->nullable();
  $table->string('father_name_bangla')->nullable();
              $table->string('father_nid')->nullable();




  $table->string('father_mobile')->nullable();
              $table->string('mother_name')->nullable();
  $table->string('mother_name_bangla')->nullable();
              $table->string('mother_nid')->nullable();




              
  $table->string('mother_mobile')->nullable();
              $table->string('nationality')->nullable();
  $table->string('date_of_birth')->nullable();
              $table->string('birth_certificate_no')->nullable();




  $table->string('gender')->nullable();
              $table->string('religion_id')->nullable();
  $table->string('blood_group_id')->nullable();
              $table->string('present_address')->nullable();


  $table->string('year')->nullable();
              $table->string('class_id')->nullable();
  $table->string('shift_id')->nullable();
              $table->string('group_id')->nullable();


  $table->string('date')->nullable();
              $table->string('second_guardian_name')->nullable();
  $table->string('guardian_relationship')->nullable();
              $table->string('second_guardian_mobile')->nullable();
$table->string('txtPhoto')->nullable();


$table->string('birth_certificate_photo')->nullable();


$table->string('rand_id')->nullable();


$table->string('Roll_no')->nullable();





            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
