<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * المسابقة عن بُعد — نظام مستقل تماماً عن المسابقة الحضورية.
 * جداول مستقلة للمتسابقين والأسئلة والإجابات، وحارس دخول مستقل (contestant).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remote_contestants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->unique();
            $table->string('password');
            $table->foreignId('state_id')->nullable()->constrained('states')->nullOnDelete();
            $table->timestamp('agreed_terms_at')->nullable();
            $table->boolean('password_changed')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('remote_questions', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->string('A');
            $table->string('B');
            $table->string('C')->nullable();
            $table->string('D')->nullable();
            $table->char('ans', 1);
            $table->text('explanation')->nullable(); // معلومة إثرائية تظهر بعد إغلاق السؤال
            $table->unsignedSmallInteger('points')->default(10);
            $table->string('status', 10)->default('draft'); // draft - open - closed
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'opened_at']);
        });

        Schema::create('remote_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('remote_question_id')->constrained('remote_questions')->cascadeOnDelete();
            $table->foreignId('remote_contestant_id')->constrained('remote_contestants')->cascadeOnDelete();
            $table->char('choice', 1);
            $table->boolean('is_correct')->nullable(); // يُحتسب عند إغلاق السؤال
            $table->unsignedSmallInteger('points')->default(0);
            $table->unsignedInteger('response_seconds')->default(0); // الزمن من إرسال السؤال حتى الإجابة (لكسر التعادل)
            $table->timestamps();

            $table->unique(['remote_question_id', 'remote_contestant_id']);
        });

        if (!DB::table('permissions')->where('slug', 'remote.manage')->exists()) {
            DB::table('permissions')->insert([
                'title' => 'remote.manage',
                'slug' => 'remote.manage',
                'cate' => 'remote',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('permissions')->where('slug', 'remote.manage')->delete();
        Schema::dropIfExists('remote_answers');
        Schema::dropIfExists('remote_questions');
        Schema::dropIfExists('remote_contestants');
    }
};
