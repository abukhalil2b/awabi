<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * إنشاء دور «إدارة نظام المسابقة عن بعد» وحساب مخصص لإدارة المسابقة عن بُعد فقط
 * دون أي صلاحية للاطلاع على المسابقة الحضورية أو إدارتها.
 */
return new class extends Migration
{
    public function up(): void
    {
        $permissionId = DB::table('permissions')->where('slug', 'remote.manage')->value('id');
        if (!$permissionId) {
            $permissionId = DB::table('permissions')->insertGetId([
                'title' => 'إدارة المسابقة عن بُعد',
                'slug' => 'remote.manage',
                'cate' => 'remote',
            ]);
        }

        $roleId = DB::table('roles')->where('title', 'إدارة نظام المسابقة عن بعد')->value('id');
        if (!$roleId) {
            $roleId = DB::table('roles')->insertGetId([
                'title' => 'إدارة نظام المسابقة عن بعد',
            ]);
        }

        // حصر صلاحيات الدور في remote.manage فقط
        DB::table('role_permission')->where('role_id', $roleId)->delete();
        DB::table('role_permission')->insert([
            'role_id' => $roleId,
            'permission_id' => $permissionId,
        ]);

        $remoteAdmin = DB::table('users')->where('app', 'remote-admin')->first();
        if (!$remoteAdmin) {
            $login = 'remote';
            if (DB::table('users')->where('phone', $login)->exists()) {
                $login = 'remote_admin';
            }

            $userId = DB::table('users')->insertGetId([
                'name' => 'إدارة المسابقة عن بُعد',
                'app' => 'remote-admin',
                'phone' => $login,
                'password' => Hash::make(Str::random(24)),
                'plain_password' => '',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $userId = $remoteAdmin->id;
        }

        DB::table('role_user')->where('user_id', $userId)->delete();
        DB::table('role_user')->insert([
            'role_id' => $roleId,
            'user_id' => $userId,
        ]);
        DB::table('user_permission')->where('user_id', $userId)->delete();
    }

    public function down(): void
    {
        $userIds = DB::table('users')->where('app', 'remote-admin')->pluck('id');
        if ($userIds->isNotEmpty()) {
            DB::table('role_user')->whereIn('user_id', $userIds)->delete();
            DB::table('user_permission')->whereIn('user_id', $userIds)->delete();
            DB::table('users')->whereIn('id', $userIds)->delete();
        }
    }
};
