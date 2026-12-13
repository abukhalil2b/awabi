<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->timestamp('closes_at')->nullable()->after('status');
            $table->unsignedInteger('paused_remaining')->nullable()->after('closes_at');
            $table->index(['status', 'closes_at']);
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex(['status', 'closes_at']);
            $table->dropColumn(['closes_at', 'paused_remaining']);
        });
    }
};
