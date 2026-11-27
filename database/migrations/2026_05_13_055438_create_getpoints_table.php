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
        Schema::create('getpoints', function (Blueprint $table) {
            $table->id();

               $table->string('Grade_name')->nullable();
             $table->string('Grade_point')->nullable();
              $table->integer('start_mark')->nullable();
               $table->integer('end_mark')->nullable();

                 $table->string('start_point')->nullable();
               $table->string('end_point')->nullable();

                $table->string('point_range')->nullable();
                 $table->string('Remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('getpoints');
    }
};
