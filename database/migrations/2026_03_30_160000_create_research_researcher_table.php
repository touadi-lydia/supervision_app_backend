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

            $table->string('researcher_id'); // matches researchers table
            $table->unsignedBigInteger('research_id');

            $table->enum('role', ['member', 'teamleader'])->default('member');

            $table->timestamps();

            // foreign keys
            $table->foreign('researcher_id')
                  ->references('researcher_id')->on('researchers')
                  ->cascadeOnDelete();
            $table->foreign('research_id')
                  ->references('id')->on('previous_researches')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_researcher');
    }  
};