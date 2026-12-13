<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('leader_name');
            $table->string('leader_phone', 30);
            $table->unsignedSmallInteger('leader_age');
            $table->string('member_1');
            $table->string('member_2');
            $table->string('member_3')->nullable();
            $table->boolean('agreed_terms')->default(false);
            $table->timestamp('agreed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_registrations');
    }
};
