<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        $users = User::where('app', 'attendance')->get();

        return view('admin.attendance.user.create', compact('users'));
    }

    public function show($id)
    {
        $user = User::where(['app' => 'attendance', 'id' => $id])
            ->select('id', 'app', 'name', 'state_id')
            ->firstOrFail();

        return view('admin.attendance.user.show', compact('user'));
    }

    public function resetPassword()
    {
        for ($i = 4; $i <= 40; $i++) {
            $pass = (string) rand(1000, 9999);

            User::where('id', $i)->update([
                'password' => Hash::make($pass),
                'plain_password' => $pass,
            ]);
        }

        $users = User::where('app', 'attendance')
            ->select('id', 'name', 'phone', 'plain_password')
            ->get();

        return response()->json([
            'status' => true,
            'users' => $users,
        ]);
    }

    public function resetName()
    {
        User::where('app', 'attendance')->update([
            'name' => null,
        ]);

        $users = User::where('app', 'attendance')
            ->select('id', 'name', 'phone', 'plain_password')
            ->get();

        return response()->json([
            'status' => true,
            'users' => $users,
        ]);
    }
}
