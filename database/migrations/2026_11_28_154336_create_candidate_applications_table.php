<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_posting_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('job_requisition_id')->nullable()->constrained()->nullOnDelete();
            $table->string('stage')->default('applied');
            $table->string('status')->default('active');
            $table->unsignedTinyInteger('screening_score')->nullable();
            $table->text('screening_notes')->nullable();
            $table->foreignId('shortlist_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('shortlist_approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_applications');
    }
};
