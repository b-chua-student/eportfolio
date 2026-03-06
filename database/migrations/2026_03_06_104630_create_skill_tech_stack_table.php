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

        Schema::create('skill_tech_stack', function (Blueprint $table) {
            $table->bigInteger('skill_id');
            $table->foreign('skill_id')->references('id')->on('skills');
            $table->bigInteger('tech_stack_id');
            $table->foreign('tech_stack_id')->references('id')->on('tech_stack');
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
