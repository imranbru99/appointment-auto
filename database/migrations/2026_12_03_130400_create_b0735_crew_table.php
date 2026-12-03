<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0735_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->unsignedInteger('hours_week')->default(0);
            $table->string('skill_name');
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0735_crew');
    }
};
