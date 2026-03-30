<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {

            $table->string('id')->primary(); // IMPORTANT CHANGE

            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('institution')->nullable();
            $table->string('level');
            $table->string('speciality')->nullable();
            $table->string('academic_year');
            $table->string('status');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};