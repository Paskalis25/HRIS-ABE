<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_runs', function (Blueprint $table) {
            $table->string('provider')->nullable()->after('agent_type');
            $table->unsignedInteger('prompt_tokens')->default(0)->after('summary');
            $table->unsignedInteger('completion_tokens')->default(0)->after('prompt_tokens');
            $table->decimal('cost_estimate', 12, 6)->default(0)->after('completion_tokens');
        });
    }

    public function down(): void
    {
        Schema::table('agent_runs', function (Blueprint $table) {
            $table->dropColumn(['provider', 'prompt_tokens', 'completion_tokens', 'cost_estimate']);
        });
    }
};
