<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('gross', 15, 2)->default(0);
            $table->decimal('deductions', 15, 2)->default(0);
            $table->decimal('net', 15, 2)->default(0);
            $table->string('currency', 3)->default('IDR');
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->unique(['payroll_period_id', 'employee_id'], 'payroll_record_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_records');
    }
};
