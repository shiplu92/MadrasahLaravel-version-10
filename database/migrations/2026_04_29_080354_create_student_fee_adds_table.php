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
        Schema::create('student_fee_adds', function (Blueprint $table) {
            $table->id();


               $table->string('free_catagores_name')->nullable();
            $table->string('Amount')->nullable();
            $table->string('year_id')->nullable();
            $table->string('class_id')->nullable();
            $table->string('shift_id')->nullable();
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
        Schema::dropIfExists('student_fee_adds');
    }
};
