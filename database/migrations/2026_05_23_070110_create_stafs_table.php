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
        Schema::create('stafs', function (Blueprint $table) {
            $table->id();
            $table->string('Employee_id')->nullable();
               $table->string('name_bangla')->nullable();
              $table->string('name_english')->nullable();


              $table->string('Phone_mobile')->nullable();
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


  $table->string('Desing')->nullable();
              $table->string('Salary')->nullable();
  $table->string('date')->nullable();
           
$table->string('txtPhoto')->nullable();


$table->string('birth_certificate_photo')->nullable();


$table->string('rand_id')->nullable();











            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stafs');
    }
};
