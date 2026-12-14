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
        $user = $request->user();

        if ($user->app === 'remote-admin') {
            return redirect()->route('admin.remote.questions.index');
        }

        if ($user->id !== 1 && !in_array($user->app, ['super-admin', 'attendance-admin'], true)) {
            if ($user->hasPermission('remote.manage')) {
                return redirect()->route('admin.remote.questions.index');
            }

            abort(403);
        }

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

        // Set answer to null and get the open question (if time has not expired)
        $answer = null;
        $question = Question::where('status', 'open')->latest('id')->first();
        if ($question && $question->closeIfExpired()) {
            $question = null;
        }

        if ($question) {
            $answer = Answer::where([
                'app'         => 'attendance',
                'roundplay_id' => $roundplay->id,
                'question_id' => $question->id,
                'user_id'     => $user->id,
            ])->first() ?? Answer::where([
                'app'         => 'attendance',
                'question_id' => $question->id,
                'user_id'     => $user->id,
            ])->first();
        }

        return view('attendance_dashboard', compact('question', 'answer', 'roundplay'));
    }

    public function getOpenQuestion(Request $request)
    {
        $user = $request->user('web');
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'غير مصرح.'], 401);
        }
        if ($user->app === 'remote-admin') {
            return response()->json(['success' => false, 'message' => 'غير مصرح لحساب المسابقة عن بُعد.'], 403);
        }

        $question = Question::where('status', 'open')->latest('id')->first();

        if (!$question || $question->closeIfExpired()) {
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => 'انتهى وقت السؤال ولا توجد أسئلة مفتوحة حالياً.',
            ], 404);
        }

        $answer = Answer::where([
            'app'         => 'attendance',
            'question_id' => $question->id,
            'user_id'     => $user->id,
        ])->first();

        return response()->json([
            'success'           => true,
            'question'          => $question->only(['id', 'content', 'A', 'B', 'C', 'D', 'duration', 'status']),
            'answer'            => $answer,
            'remaining_seconds' => $question->remainingSeconds(),
            'paused'            => $question->paused_remaining !== null,
        ]);
    }

    public function sendAnswer(Request $request)
    {
        $user = $request->user('web');
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'يرجى تسجيل الدخول أولاً.'], 401);
        }
        if ($user->app === 'remote-admin') {
            return response()->json(['success' => false, 'message' => 'غير مصرح لحساب المسابقة عن بُعد.'], 403);
        }

        $data = $request->validate([
            'question_id'  => ['required', 'integer', 'exists:questions,id'],
            'roundplay_id' => ['required', 'integer', 'exists:roundplays,id'],
            'ans'          => ['required', 'string', Rule::in(['A', 'B', 'C', 'D'])],
        ]);

        $roundplay = Roundplay::where('id', $data['roundplay_id'])
            ->where('status', 'active')
            ->first();

        if (!$roundplay) {
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => 'الجولة غير مفعّلة حالياً.',
            ], 422);
        }

        $hasPermission = DB::table('user_roundplay')
            ->where([
                'user_id'      => $user->id,
                'roundplay_id' => $roundplay->id,
            ])->exists();

        if (!$hasPermission) {
            return response()->json([
                'success' => false,
                'message' => 'ليس لديك إذن بالإجابة في هذه الجولة.',
            ], 403);
        }

        $result = DB::transaction(function () use ($data, $user, $roundplay) {
            $question = Question::where('id', $data['question_id'])->lockForUpdate()->first();

            if (!$question) {
                return ['code' => 404, 'body' => ['success' => false, 'message' => 'السؤال غير موجود.']];
            }

            // منع الإجابة فور انتهاء الوقت أو إغلاق السؤال
            if ($question->closeIfExpired()) {
                return [
                    'code' => 422,
                    'body' => [
                        'success' => false,
                        'expired' => true,
                        'message' => 'انتهى وقت الإجابة على هذا السؤال.',
                    ],
                ];
            }

            $alreadyAnswered = Answer::where([
                'app'          => 'attendance',
                'roundplay_id' => $roundplay->id,
                'question_id'  => $question->id,
                'user_id'      => $user->id,
            ])->exists();

            if ($alreadyAnswered) {
                return [
                    'code' => 409,
                    'body' => [
                        'success' => false,
                        'already_answered' => true,
                        'message' => 'تم حفظ إجابتك على هذا السؤال مسبقاً.',
                    ],
                ];
            }

            $correct = $data['ans'] === $question->ans ? 1 : 0;

            Answer::create([
                'app'          => 'attendance',
                'roundplay_id' => $roundplay->id,
                'cate_id'      => $question->cate_id,
                'question_id'  => $question->id,
                'user_id'      => $user->id,
                'ans'          => $data['ans'],
                'correct'      => $correct,
            ]);

            if ($correct) {
                DB::table('user_roundplay')
                    ->where([
                        'user_id'      => $user->id,
                        'roundplay_id' => $roundplay->id,
                    ])
                    ->increment('mark', 1);
            }

            return [
                'code' => 200,
                'body' => [
                    'success' => true,
                    'message' => 'تم حفظ إجابتك بنجاح.',
                ],
            ];
        });

        return response()->json($result['body'], $result['code']);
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
