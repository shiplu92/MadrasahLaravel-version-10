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
        Schema::create('student_attandances', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable();
             $table->string('date')->nullable();
              $table->string('subject_id')->nullable();
               $table->string('student_Name')->nullable();
                $table->string('student_Roll')->nullable();
                 $table->string('Attendances_status')->nullable();
                 $table->integer('group_name')->nullable();
                 $table->integer('year')->nullable();
                 $table->integer('class')->nullable();





                 
                 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_attandances');
    }
};
