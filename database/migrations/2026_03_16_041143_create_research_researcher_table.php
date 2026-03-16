<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_researcher', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('research_supervision_id');
            $table->string('researcher_id');
            $table->enum('role', ['member', 'team_leader'])->default('member');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('research_supervision_id')
                  ->references('id')
                  ->on('research_supervisions')
                  ->onDelete('cascade');
                  
            $table->foreign('researcher_id')
                  ->references('researcher_id')
                  ->on('researchers')
                  ->onDelete('cascade');
            
            // Prevent duplicates
            $table->unique(['research_supervision_id', 'researcher_id'], 'unique_research_researcher');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_researcher');
    }
};