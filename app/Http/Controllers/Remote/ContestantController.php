<?php

namespace App\Http\Controllers\Remote;

use App\Http\Controllers\Controller;
use App\Models\RemoteAnswer;
use App\Models\RemoteQuestion;
use App\Services\RemoteLeaderboard;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ContestantController extends Controller
{
    public function dashboard(Request $request)
    {
        $contestant = $request->user('contestant')->load('state');

        $question = RemoteQuestion::current();

        $myAnswer = $question
            ? RemoteAnswer::where('remote_question_id', $question->id)
                ->where('remote_contestant_id', $contestant->id)
                ->first()
            : null;

        // آخر سؤال مغلق (نتيجة الأمس)
        $lastClosed = RemoteQuestion::where('status', RemoteQuestion::CLOSED)
            ->latest('closed_at')
            ->first();

        $lastClosedAnswer = $lastClosed
            ? RemoteAnswer::where('remote_question_id', $lastClosed->id)
                ->where('remote_contestant_id', $contestant->id)
                ->first()
            : null;

        // سجل الشهر الحالي
        [$start, $end] = RemoteLeaderboard::monthRange(RemoteLeaderboard::currentMonth());

        $history = RemoteQuestion::where('status', RemoteQuestion::CLOSED)
            ->whereBetween('opened_at', [$start, $end])
            ->latest('opened_at')
            ->get();

        $myHistoryAnswers = RemoteAnswer::where('remote_contestant_id', $contestant->id)
            ->whereIn('remote_question_id', $history->pluck('id'))
            ->get()
            ->keyBy('remote_question_id');

        $standing = RemoteLeaderboard::standingFor($contestant->id);

        return view('remote.dashboard', compact(
            'contestant',
            'question',
            'myAnswer',
            'lastClosed',
            'lastClosedAnswer',
            'history',
            'myHistoryAnswers',
            'standing'
        ));
    }

    public function answer(Request $request, RemoteQuestion $question)
    {
        $contestant = $request->user('contestant');

        if (!$question->isOpen()) {
            return redirect()->route('remote.home')
                ->with('error', 'انتهى وقت الإجابة على هذا السؤال.');
        }

        $data = $request->validate([
            'choice' => ['required', Rule::in(array_keys($question->options()))],
        ], [
            'choice.required' => 'يرجى اختيار إجابة قبل الإرسال.',
            'choice.in' => 'الإجابة المختارة غير صحيحة.',
        ]);

        try {
            $saved = DB::transaction(function () use ($question, $contestant, $data) {
                $lockedQuestion = RemoteQuestion::whereKey($question->id)->lockForUpdate()->first();

                if (!$lockedQuestion || !$lockedQuestion->isOpen()) {
                    return false;
                }

                RemoteAnswer::create([
                    'remote_question_id' => $lockedQuestion->id,
                    'remote_contestant_id' => $contestant->id,
                    'choice' => $data['choice'],
                    'response_seconds' => $lockedQuestion->opened_at
                        ? (int) max(0, $lockedQuestion->opened_at->diffInSeconds(now()))
                        : 0,
                ]);

                return true;
            });

            if (!$saved) {
                return redirect()->route('remote.home')
                    ->with('error', 'انتهى وقت الإجابة على هذا السؤال.');
            }
        } catch (QueryException $e) {
            // القيد الفريد يمنع الإجابة مرتين
            return redirect()->route('remote.home')
                ->with('error', 'سبق أن أرسلت إجابتك على سؤال اليوم.');
        }

        return redirect()->route('remote.home')
            ->with('status', 'تم استلام إجابتك بنجاح. تظهر النتيجة عند إغلاق السؤال نهاية اليوم.');
    }

    public function editPassword(Request $request)
    {
        $contestant = $request->user('contestant');

        return view('remote.password', compact('contestant'));
    }

    public function updatePassword(Request $request)
    {
        $contestant = $request->user('contestant');

        $data = $request->validate([
            'current_password' => ['required', 'current_password:contestant'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'يرجى إدخال كلمة المرور الحالية.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'password.min' => 'كلمة المرور يجب ألا تقل عن 6 أحرف.',
        ]);

        $contestant->update([
            'password' => $data['password'],
            'password_changed' => true,
        ]);

        return redirect()->route('remote.home')
            ->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}
