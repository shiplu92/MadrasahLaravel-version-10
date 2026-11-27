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
        Schema::create('payment_detals', function (Blueprint $table) {
            $table->id();
             $table->string('student_id')->nullable();
               $table->string('student_Name')->nullable();
                $table->string('status')->nullable();
                 $table->string('date')->nullable();
                 $table->string('Amount')->nullable();
                 $table->string('Applications_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_detals');
    }
};
