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
        Schema::create('marks', function (Blueprint $table) {
            $table->id();


              $table->string('student_id')->nullable();
             $table->integer('subject_id')->nullable();
            $table->string('roll_id')->nullable();
            $table->integer('year_id')->nullable();
             $table->integer('class_id')->nullable();
              $table->integer('group_id')->nullable();
               $table->integer('examtype_id')->nullable();
                $table->string('marks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
