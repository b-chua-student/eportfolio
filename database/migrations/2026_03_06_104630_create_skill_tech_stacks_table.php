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
        Schema::disableForeignKeyConstraints();

        Schema::create('skill_tech_stacks', function (Blueprint $table) {
            $table->foreignId('skills_id')->constrained('skills')->cascadeOnDelete();
            $table->foreignId('tech_stacks_id')->constrained('tech_stacks')->cascadeOnDelete();
            $table->primary(['skills_id', 'tech_stacks_id']);
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_tech_stack');
    }
};
