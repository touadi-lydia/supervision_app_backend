<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('researchers', function (Blueprint $table) {
            $table->string('researcher_id')->primary(); // Matricule ESI
            $table->foreignId('user_id')->unique()->cascadeOnDelete()->nullable();
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('diploma')->nullable();
            $table->string('original_institution')->nullable();
            $table->enum('quality', ['Teacher-Researcher', 'Researcher', 'PhD Student'])->nullable();
            $table->enum('research_grade', ['Research Associate', 'Research Fellow', 'Research Director'])->nullable();
            $table->enum('researcher_status', ['Active', 'Inactive'])->default('Active');
            $table->integer('hindex')->nullable();
            $table->string('team')->nullable();
            $table->text('dblp_url')->nullable();
            $table->text('google_scholar_url')->nullable();
            $table->text('researchgate_url')->nullable();
            $table->text('personal_website_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('researchers');
    }
};