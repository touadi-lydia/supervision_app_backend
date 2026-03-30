<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('researchers', function (Blueprint $table) {

            $table->string('researcher_id')->primary(); 

            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();

            $table->text('degree')->nullable();
            $table->string('original_institution')->nullable();

            $table->enum('role', [
                'teacher_researcher',
                'researcher',
                'phd_student'
            ]);

            $table->enum('research_grade', [
                'research_associate',
                'research_officer',
                'research_director'
            ])->nullable();

            $table->enum('status', ['active','inactive']);

            $table->integer('hindex')->default(0);

            $table->string('team')->nullable();

            $table->text('url_dblp')->nullable();
            $table->text('url_google_scholar')->nullable();
            $table->text('url_researchgate')->nullable();
            $table->text('url_personal')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('researchers');
    }
};