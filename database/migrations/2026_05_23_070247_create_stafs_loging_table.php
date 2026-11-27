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
        Schema::create('stafs_loging', function (Blueprint $table) {
            $table->id();
             $table->string('Employee_id')->nullable();
           
            $table->string('username')->nullable();
            $table->string('password')->nullable();
             $table->string('Amount')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stafs_loging');
    }
};
