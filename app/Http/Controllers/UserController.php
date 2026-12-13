<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * حسابات متسابقي المسابقة الحضورية — تُنشأ وتُدار من الإدارة فقط.
 */
class UserController extends Controller
{
    public function create()
    {
        $users = User::where('app', 'attendance')->orderBy('id')->get();

        return view('admin.attendance.user.create', compact('users'));
    }

    /**
     * إنشاء حساب أو عدة حسابات (اسم في كل سطر).
     * رقم المستخدم يُولّد تلقائياً، وكلمة المرور 4 أرقام عشوائية.
     */
    public function store(Request $request)
    {
        $request->validate([
            'names' => ['required', 'string', 'max:20000'],
        ], [
            'names.required' => 'يرجى إدخال اسم متسابق واحد على الأقل.',
        ]);

        $names = collect(preg_split('/\r\n|\r|\n/', $request->input('names')))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->values();

        if ($names->isEmpty()) {
            throw ValidationException::withMessages(['names' => 'يرجى إدخال اسم متسابق واحد على الأقل.']);
        }

        if ($names->count() > 200) {
            throw ValidationException::withMessages(['names' => 'الحد الأقصى 200 حساب في المرة الواحدة.']);
        }

        if ($names->contains(fn ($name) => mb_strlen($name) > 255)) {
            throw ValidationException::withMessages(['names' => 'أحد الأسماء أطول من المسموح (255 حرفاً).']);
        }

        $created = DB::transaction(function () use ($names) {
            $next = $this->nextUserNumber();

            return $names->map(function ($name) use (&$next) {
                $password = (string) random_int(1000, 9999);

                $user = User::create([
                    'app' => 'attendance',
                    'name' => $name,
                    'phone' => (string) $next++,
                    'password' => Hash::make($password),
                    'plain_password' => $password,
                ]);

                return $user;
            });
        });

        return redirect()->route('admin.attendance.user.create')
            ->with('status', 'تم إنشاء ' . $created->count() . ' حساب بنجاح. يمكنك طباعة بطاقات الدخول.')
            ->with('created_ids', $created->pluck('id')->all());
    }

    public function show($id)
    {
        $user = $this->findAttendanceUser($id);

        return view('admin.attendance.user.show', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = $this->findAttendanceUser($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:4', 'max:30'],
        ], [
            'name.required' => 'يرجى إدخال اسم المتسابق.',
            'password.min' => 'كلمة المرور يجب ألا تقل عن 4 خانات.',
        ]);

        $user->name = trim($data['name']);

        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
            $user->plain_password = $data['password'];
        }

        $user->save();

        return redirect()->route('admin.attendance.user.show', $user->id)
            ->with('status', 'تم حفظ بيانات المتسابق.');
    }

    public function destroy($id)
    {
        $user = $this->findAttendanceUser($id);

        DB::transaction(function () use ($user) {
            DB::table('user_roundplay')->where('user_id', $user->id)->delete();
            $user->delete(); // الإجابات السابقة تبقى في السجل (user_id = null)
        });

        return redirect()->route('admin.attendance.user.create')
            ->with('status', 'تم حذف حساب «' . ($user->name ?: $user->phone) . '».');
    }

    public function resetPassword()
    {
        User::where('app', 'attendance')->get()->each(function (User $user) {
            $pass = (string) random_int(1000, 9999);

            $user->update([
                'password' => Hash::make($pass),
                'plain_password' => $pass,
            ]);
        });

        return response()->json([
            'status' => true,
            'users' => $this->attendanceUsersForJson(),
        ]);
    }

    public function resetName()
    {
        User::where('app', 'attendance')->update([
            'name' => null,
        ]);

        return response()->json([
            'status' => true,
            'users' => $this->attendanceUsersForJson(),
        ]);
    }

    private function findAttendanceUser($id): User
    {
        return User::where(['app' => 'attendance', 'id' => $id])->firstOrFail();
    }

    private function attendanceUsersForJson()
    {
        return User::where('app', 'attendance')
            ->orderBy('id')
            ->select('id', 'name', 'phone', 'plain_password')
            ->get();
    }

    /** أول رقم مستخدم متاح (أكبر رقم رقمي مستخدم + 1) */
    private function nextUserNumber(): int
    {
        $max = User::query()
            ->whereRaw("phone REGEXP '^[0-9]+$'")
            ->lockForUpdate()
            ->get(['phone'])
            ->max(fn ($u) => (int) $u->phone);

        return max((int) $max, (int) User::max('id')) + 1;
    }
}
