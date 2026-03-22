<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_supervisions', function (Blueprint $table) {
            $table->id();
            $table->string('supervisor1_id');
            $table->string('supervisor2_id')->nullable();
            $table->string('student1_id');
            $table->string('student2_id')->nullable();
            $table->enum('type', ['project', 'thesis', 'dissertation'])->default('project');
            $table->string('title', 500);
            $table->string('theme')->nullable();
            $table->text('summary')->nullable();
            $table->string('key_words', 500)->nullable();
            $table->date('start_date')->nullable();
            $table->date('prevented_date')->nullable();
            $table->date('real_end_date')->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled', 'postponed'])->default('planned');
            $table->timestamps();
            
            $table->foreign('supervisor1_id')->references('researcher_id')->on('researchers')->cascadeOnDelete();
            $table->foreign('supervisor2_id')->references('researcher_id')->on('researchers')->nullOnDelete();
            $table->foreign('student1_id')->references('student_id')->on('students')->cascadeOnDelete();
            $table->foreign('student2_id')->references('student_id')->on('students')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_supervisions');
    }
};