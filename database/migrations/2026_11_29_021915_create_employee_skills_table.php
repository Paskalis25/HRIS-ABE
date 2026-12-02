<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->decimal('years_experience', 4, 1)->default(0);
            $table->timestamps();

            $table->unique(['employee_id', 'skill_id'], 'employee_skill_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_skills');
    }
};
