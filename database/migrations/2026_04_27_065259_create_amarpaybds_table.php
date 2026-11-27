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
        Schema::create('amarpaybds', function (Blueprint $table) {
            $table->id();
            $table->string('payment_name')->nullable();
            $table->string('store_id')->nullable();
             $table->string('signature_key')->nullable();
             $table->string('Amount')->nullable();
             $table->string('status')->nullable();





            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amarpaybds');
    }
};
