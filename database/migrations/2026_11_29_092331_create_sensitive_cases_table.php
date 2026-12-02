<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensitive_cases', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('anonymous')->default(false);
            $table->string('category');
            $table->string('subject');
            $table->text('description');
            $table->string('classification')->default('confidential');
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensitive_cases');
    }
};
