<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Cate;
use App\Models\Question;
use App\Models\Roundplay;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{

    public function adminDashboard(Request $request)
    {
        $activeRoundplay = Roundplay::where('status', 'active')->latest('id')->withCount('users')->first();
        $stats = [
            'cates' => Cate::where('app', 'attendance')->count(),
            'questions_ready' => Question::where('status', 'ready')->count(),
            'questions_open' => Question::where('status', 'open')->count(),
            'questions_archive' => Question::where('status', 'archive')->count(),
            'questions_total' => Question::whereNot('status', 'archive')->count(),
            'participants' => User::where('app', 'attendance')->count(),
            'roundplays' => Roundplay::count(),
        ];

        return view('admin.dashboard', [
            'user' => $request->user(),
            'activeRoundplay' => $activeRoundplay,
            'stats' => $stats,
        ]);
    }

    public function attendanceDashboard(Request $request)
    {
        $user = $request->user();

        $roundplay = Roundplay::where('status', 'active')->latest('id')->first();
        if (! $roundplay) {
            return view('attendance.roundplay.no_active_roundplay');
        }

        // Check permission
        $hasPermission = DB::table('user_roundplay')
            ->where(['user_id' => $user->id, 'roundplay_id' => $roundplay->id])
            ->first();
        if (! $hasPermission) {
            return view('attendance.roundplay.no_permission_on_roundplay', compact('user'));
        }

        // Set answer to null and get the open question
        $answer = null;
        $question = Question::where(['status' => 'open'])->first();
        if ($question) {
            $answer = Answer::where([
                'app'         => 'attendance',
                'question_id' => $question->id,
                'user_id'     => $user->id
            ])->first();
        }

        return view('attendance_dashboard', compact('question', 'answer', 'roundplay'));
    }

    public function getOpenQuestion(Request $request)
    {
        $user = $request->user();

        $question = Question::where(['status' => 'open'])->first();

        if (!$question) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد أسئلة مفتوحة حالياً.'
            ], 404);
        }

        $answer = Answer::where([
            'app'         => 'attendance',
            'question_id' => $question->id,
            'user_id'     => $user->id
        ])->first();

        return response()->json([
            'success'  => true,
            'question' => $question,
            'answer'   => $answer
        ]);
    }


    public function sendAnswer(Request $request)
    {
        $data = $request->validate([
            'question_id'  => ['required', 'exists:questions,id'],
            'user_id'      => ['required', 'exists:users,id'],
            'roundplay_id' => ['required', 'exists:roundplays,id'],
            'ans'          => ['required', 'string'],
        ]);

        $question = Question::find($data['question_id']);

        // Early return if question not found (extra safety)
        if (!$question) {
            return response()->json(['success' => false, 'message' => 'السؤال غير موجود.'], 404);
        }

        $correct = $data['ans'] === $question->ans ? 1 : 0;

        // Check user permission in `user_roundplay` table
        $userRoundplay = DB::table('user_roundplay')
            ->where([
                'user_id'      => $data['user_id'],
                'roundplay_id' => $data['roundplay_id']
            ])->first();

        if (!$userRoundplay) {
            return response()->json([
                'success' => false,
                'message' => 'ليس لديك إذن بالإجابة على هذا السؤال.'
            ], 403);
        }

        // Use a database transaction to ensure data consistency
        DB::transaction(function () use ($data, $correct, $userRoundplay) {
            Answer::create([
                'app'          => 'attendance',
                'roundplay_id' => $data['roundplay_id'],
                'question_id'  => $data['question_id'],
                'user_id'      => $data['user_id'],
                'ans'          => $data['ans'],
                'correct'      => $correct,
            ]);

            if ($correct) {
                DB::table('user_roundplay')
                    ->where([
                        'user_id'      => $data['user_id'],
                        'roundplay_id' => $data['roundplay_id']
                    ])
                    ->update(['mark' => $userRoundplay->mark + 1]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => $correct
                ? 'إجابة صحيحة! تم تحديث درجاتك.'
                : 'إجابة خاطئة! حاول مرة أخرى.'
        ]);
    }

    public function editAdminAccount(Request $request)
    {
        return view('admin.account', [
            'user' => $request->user('web'),
        ]);
    }

    public function updateAdminAccount(Request $request)
    {
        $user = $request->user('web');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:100', Rule::unique('users', 'phone')->ignore($user->id)],
            'current_password' => ['required', 'current_password:web'],
            'password' => ['nullable', 'confirmed', 'min:6', 'max:100'],
        ], [
            'name.required' => 'يرجى إدخال الاسم.',
            'phone.required' => 'يرجى إدخال رقم أو اسم المستخدم للدخول.',
            'phone.unique' => 'رقم أو اسم المستخدم مستخدم مسبقاً في حساب آخر.',
            'current_password.required' => 'يرجى إدخال كلمة المرور الحالية لتأكيد التعديل.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.confirmed' => 'تأكيد كلمة المرور الجديدة غير مطابق.',
            'password.min' => 'كلمة المرور الجديدة يجب ألا تقل عن 6 أحرف أو أرقام.',
        ]);

        $user->name = trim($data['name']);
        $user->phone = trim($data['phone']);

        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
            $user->plain_password = '';
        }

        $user->save();

        return redirect()->route('admin.account.edit')
            ->with('status', 'تم تحديث بيانات الدخول لحساب الإدارة بنجاح.');
    }
}
