<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('external_channel_accounts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('external_id')->constrained()->nullOnDelete();
            $table->string('external_user_id')->nullable()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('external_channel_accounts', function (Blueprint $table) {
            $table->dropColumn(['external_user_id', 'user_id']);
        });
    }
};
