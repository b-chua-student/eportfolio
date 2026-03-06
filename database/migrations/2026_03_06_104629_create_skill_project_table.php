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

        Schema::create('skill_project', function (Blueprint $table) {
            $table->bigInteger('skill_id');
            $table->foreign('skill_id')->references('id')->on('skills');
            $table->bigInteger('project_id');
            $table->foreign('project_id')->references('id')->on('projects');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_project');
    }
};
