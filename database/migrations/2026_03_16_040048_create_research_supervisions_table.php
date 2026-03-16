<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_supervisions', function (Blueprint $table) {
            $table->id();
            $table->string('researcher1_id')->nullable();
            $table->string('supervisor1_id')->nullable();
            $table->string('supervisor2_id')->nullable();
            $table->enum('type', ['research', 'study', 'analysis'])->default('research');
            $table->string('title', 500);
            $table->string('theme')->nullable();
            $table->text('summary')->nullable();
            $table->string('key_words', 500)->nullable();
            $table->date('start_date')->nullable();
            $table->date('date')->nullable();
            $table->date('prevented_date')->nullable();
            $table->date('real_end_date')->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled', 'postponed'])->default('planned');
            $table->timestamps();
            
            $table->foreign('researcher1_id')->references('researcher_id')->on('researchers')->onDelete('set null');
            $table->foreign('supervisor1_id')->references('researcher_id')->on('researchers')->onDelete('set null');
            $table->foreign('supervisor2_id')->references('researcher_id')->on('researchers')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_supervisions');
    }
};