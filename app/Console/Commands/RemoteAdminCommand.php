<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RemoteAdminCommand extends Command
{
    protected $signature = 'remote:admin
                            {password? : كلمة المرور لحساب المسابقة عن بُعد (يُنشأ عشوائياً إن تُرك فارغاً)}
                            {--login=remote : اسم أو رقم المستخدم لتسجيل الدخول}
                            {--name=إدارة المسابقة عن بُعد : الاسم المعروض للحساب}';

    protected $description = 'إنشاء أو تحديث حساب إدارة المسابقة عن بُعد بصلاحيات المسابقة عن بُعد فقط';

    public function handle(): int
    {
        $login = trim((string) $this->option('login'));
        $name = trim((string) $this->option('name'));

        if ($login === '') {
            $this->error('اسم/رقم الدخول لا يمكن أن يكون فارغاً.');

            return self::FAILURE;
        }

        $password = (string) ($this->argument('password') ?? '');
        $generated = false;
        if ($password === '') {
            $password = Str::password(12, symbols: false);
            $generated = true;
        } elseif (mb_strlen($password) < 6) {
            $this->error('كلمة المرور يجب ألا تقل عن 6 خانات.');

            return self::FAILURE;
        }

        $conflict = User::where('phone', $login)
            ->where('app', '!=', 'remote-admin')
            ->exists();

        if ($conflict) {
            $this->error("اسم/رقم الدخول «{$login}» مستخدم لحساب آخر غير مخصص للمسابقة عن بُعد.");

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($login, $name, $password) {
            $permission = Permission::firstOrCreate(
                ['slug' => 'remote.manage'],
                ['title' => 'إدارة المسابقة عن بُعد', 'cate' => 'remote']
            );

            $role = Role::where('title', 'إدارة نظام المسابقة عن بعد')->first();
            if (!$role) {
                $role = new Role();
                $role->title = 'إدارة نظام المسابقة عن بعد';
                $role->save();
            }

            // ضمان اقتصار هذا الدور على صلاحية المسابقة عن بُعد فقط
            $role->permissions()->sync([$permission->id]);

            $user = User::where('app', 'remote-admin')
                ->orderByRaw('CASE WHEN phone = ? THEN 0 ELSE 1 END', [$login])
                ->first();

            if (!$user) {
                $user = new User();
                $user->app = 'remote-admin';
            }

            $user->name = $name;
            $user->phone = $login;
            $user->password = Hash::make($password);
            $user->plain_password = '';
            $user->status = 'active';
            $user->save();

            // حصر صلاحيات الحساب في دور المسابقة عن بُعد فقط وإزالة أي صلاحيات مباشرة أخرى
            $user->roles()->sync([$role->id]);
            $user->permissions()->detach();

            return $user;
        });

        $this->info('تم تجهيز حساب إدارة المسابقة عن بُعد بنجاح (صلاحيات المسابقة عن بُعد فقط):');
        $this->line("  • رقم الحساب: #{$user->id} ({$user->app})");
        $this->line("  • الاسم: {$user->name}");
        $this->line('  • رابط الدخول: ' . url('/login'));
        $this->line("  • اسم المستخدم: {$user->phone}");
        $this->line("  • كلمة المرور: {$password}" . ($generated ? ' (مولّدة تلقائياً)' : ''));

        return self::SUCCESS;
    }
}
