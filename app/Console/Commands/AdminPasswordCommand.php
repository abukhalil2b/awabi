<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminPasswordCommand extends Command
{
    protected $signature = 'admin:password
                            {password? : كلمة المرور الجديدة}
                            {--user=1 : رقم الحساب (id) أو اسم/رقم الدخول الحالي}
                            {--login= : تغيير اسم أو رقم المستخدم للدخول أيضاً (اختياري)}';

    protected $description = 'تغيير كلمة المرور (واسم/رقم الدخول اختيارياً) لحساب الإدارة من سطر الأوامر';

    public function handle(): int
    {
        $identifier = (string) $this->option('user');

        $user = User::whereIn('app', ['super-admin', 'attendance-admin', 'remote-admin'])
            ->where(function ($q) use ($identifier) {
                $q->where('id', $identifier)->orWhere('phone', $identifier);
            })
            ->first();

        if (!$user) {
            $this->error("لم يتم العثور على حساب إدارة بالمعرّف: {$identifier}");
            $this->table(
                ['ID', 'الاسم', 'النوع', 'اسم/رقم الدخول الحالي'],
                User::whereIn('app', ['super-admin', 'attendance-admin', 'remote-admin'])
                    ->get(['id', 'name', 'app', 'phone'])
                    ->toArray()
            );

            return self::FAILURE;
        }

        $password = $this->argument('password');
        if (blank($password)) {
            $password = $this->secret("أدخل كلمة المرور الجديدة لحساب «{$user->name}» (الدخول الحالي: {$user->phone})");
        }

        if (blank($password) || mb_strlen($password) < 4) {
            $this->error('كلمة المرور يجب ألا تقل عن 4 خانات.');

            return self::FAILURE;
        }

        $newLogin = $this->option('login');
        if (filled($newLogin)) {
            $newLogin = trim((string) $newLogin);
            $exists = User::where('phone', $newLogin)->where('id', '!=', $user->id)->exists();
            if ($exists) {
                $this->error("اسم/رقم الدخول «{$newLogin}» مستخدم في حساب آخر.");

                return self::FAILURE;
            }
            $user->phone = $newLogin;
        }

        $user->password = Hash::make($password);
        $user->plain_password = '';
        $user->save();

        $loginUrl = $user->app === 'remote-admin'
            ? url('/login') . '  (أو ' . url('/remote/login') . ')'
            : url('/login');

        $this->info('تم تحديث بيانات دخول الإدارة بنجاح:');
        $this->line("  • الحساب: {$user->name} (#{$user->id} - {$user->app})");
        $this->line("  • رابط دخول الإدارة: {$loginUrl}");
        $this->line("  • رقم / اسم المستخدم: {$user->phone}");

        return self::SUCCESS;
    }
}
