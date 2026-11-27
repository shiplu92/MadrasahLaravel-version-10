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
        Schema::create('emploeaves', function (Blueprint $table) {
            $table->id();
              $table->string('em_name')->nullable();
              $table->string('perpuse')->nullable();
               $table->string('Start_leave')->nullable();
                $table->string('End_leave')->nullable();
                  $table->string('date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emploeaves');
    }
};
