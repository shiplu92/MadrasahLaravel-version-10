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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

             $table->string('phone')->nullable();
              $table->boolean('is_admin')->nullable();



            $table->integer('role_id')->defualt(0)->nullable();
            $table->integer('operatior')->defualt(0)->nullable();
            $table->integer('teacher')->defualt(0)->nullable();

            $table->integer('website')->defualt(0)->nullable();

            $table->string('student_exam')->default(0)->nullable();




               $table->string('student_monthly')->nullable();
           
            $table->integer('student_admission')->default(0)->nullable();
          
            $table->integer('student_mark')->default(0)->nullable();
           
            $table->integer('student_allresult')->default(0)->nullable();
$table->integer('student_certificated')->default(0)->nullable();
$table->integer('student_question')->default(0)->nullable();
$table->integer('student_mcq')->default(0)->nullable();

            $table->integer('student_idcard')->default(0)->nullable();
            $table->integer('student_admitcard')->default(0)->nullable();
           $table->integer('Employee')->default(0)->nullable();
           $table->integer('othercost')->default(0)->nullable();

            $table->integer('report')->default(0)->nullable();
            $table->integer('setting')->default(0)->nullable();
            $table->integer('userrole')->default(0)->nullable();
            $table->integer('status')->default(0)->nullable();
            $table->integer('studentList')->default(0)->nullable();
            $table->integer('status-2')->default(0)->nullable();
            $table->integer('status-3')->default(0)->nullable();



















            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
