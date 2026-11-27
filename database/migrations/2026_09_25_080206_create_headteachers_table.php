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
        Schema::create('headteachers', function (Blueprint $table) {
            $table->id();

              $table->string('name')->nullable();
             $table->string('postion')->nullable();
              $table->longText('details')->nullable();
                $table->string('image')->nullable();
               $table->integer('Status')->nullable();
               $table->string('date')->nullable();









            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('headteachers');
    }
};
