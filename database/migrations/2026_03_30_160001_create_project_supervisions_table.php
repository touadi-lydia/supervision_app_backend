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
            $table->string('intern1_id'); // matches students.id
            $table->string('intern2_id')->nullable();
            $table->string('supervisor1_id'); // matches researchers.researcher_id
            $table->string('supervisor2_id')->nullable();
            $table->enum('type', ['pfe','spe','master']);
            $table->text('title');
            $table->string('theme');
            $table->text('summary')->nullable();
            $table->text('key_words')->nullable();
            $table->date('start_date');
            $table->date('planned_end_date')->nullable();
            $table->date('real_end_date')->nullable();
            $table->enum('status', ['completed','in_progress','cancelled','extended']);
            $table->timestamps();

            $table->foreign('intern1_id')->references('id')->on('students')->cascadeOnDelete();
            $table->foreign('intern2_id')->references('id')->on('students')->nullOnDelete();
            $table->foreign('supervisor1_id')->references('researcher_id')->on('researchers')->cascadeOnDelete();
            $table->foreign('supervisor2_id')->references('researcher_id')->on('researchers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_supervisions');
    }
};