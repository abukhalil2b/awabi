<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // توحيد أي حالة غير قياسية (إن وجدت) قبل تحويل العمود إلى ENUM
        DB::table('questions')
            ->whereNotIn('status', ['close', 'open', 'ready', 'archive'])
            ->update(['status' => 'ready']);

        // تحديث status = archive في questions_bk قبل النقل، ثم نقل محتوياته إلى questions
        if (Schema::hasTable('questions_bk') && DB::table('questions_bk')->exists()) {
            DB::transaction(function () {
                DB::table('questions_bk')->update(['status' => 'archive']);

                DB::statement("
                    INSERT INTO `questions` (`content`, `A`, `B`, `C`, `D`, `ans`, `duration`, `status`, `cate_id`, `created_at`, `updated_at`)
                    SELECT
                        `content`,
                        COALESCE(`A`, ''),
                        COALESCE(`B`, ''),
                        COALESCE(`C`, ''),
                        COALESCE(`D`, ''),
                        `ans`,
                        COALESCE(`duration`, 30),
                        `status`,
                        `cate_id`,
                        `created_at`,
                        `updated_at`
                    FROM `questions_bk`
                    ORDER BY `id` ASC
                ");

                DB::table('questions_bk')->delete();
            });
        }

        // إعادة بناء الحقل status كـ ENUM بالترتيب الذي يحافظ على ORDER BY status DESC (ready ثم open ثم close)
        DB::statement("
            ALTER TABLE `questions`
            MODIFY COLUMN `status` ENUM('close', 'open', 'ready', 'archive') NOT NULL DEFAULT 'ready'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE `questions`
            MODIFY COLUMN `status` VARCHAR(20) NOT NULL DEFAULT 'ready'
        ");
    }
};
