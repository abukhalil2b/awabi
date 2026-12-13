<?php

namespace App\Http\Controllers\Remote\Admin;

use App\Http\Controllers\Controller;
use App\Models\RemoteAnswer;
use App\Models\RemoteContestant;
use App\Models\RemoteQuestion;
use App\Services\RemoteLeaderboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $questions = RemoteQuestion::withCount('answers')
            ->when(in_array($status, [RemoteQuestion::DRAFT, RemoteQuestion::OPEN, RemoteQuestion::CLOSED]), fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'draft' THEN 1 ELSE 2 END")
            ->orderByDesc('opened_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $current = RemoteQuestion::current();
        if ($current) {
            $current->loadCount('answers');
        }

        $stats = [
            'contestants' => RemoteContestant::count(),
            'today_registered' => RemoteContestant::whereDate('created_at', today())->count(),
            'drafts' => RemoteQuestion::where('status', RemoteQuestion::DRAFT)->count(),
            'closed_month' => RemoteQuestion::where('status', RemoteQuestion::CLOSED)
                ->whereBetween('opened_at', RemoteLeaderboard::monthRange(RemoteLeaderboard::currentMonth()))
                ->count(),
        ];

        return view('admin.remote.questions.index', compact('questions', 'current', 'stats', 'status'));
    }

    public function create()
    {
        return view('admin.remote.questions.form', ['question' => new RemoteQuestion(['points' => 10])]);
    }

    public function store(Request $request)
    {
        $question = RemoteQuestion::create($this->validated($request) + ['status' => RemoteQuestion::DRAFT]);

        if ($request->boolean('publish_now')) {
            return $this->open($question);
        }

        return redirect()->route('admin.remote.questions.index')
            ->with('status', 'تم حفظ السؤال كمسودة.');
    }

    public function edit(RemoteQuestion $question)
    {
        if (!$question->isDraft()) {
            return redirect()->route('admin.remote.questions.show', $question)
                ->with('error', 'لا يمكن تعديل سؤال بعد إرساله للمتسابقين.');
        }

        return view('admin.remote.questions.form', compact('question'));
    }

    public function update(Request $request, RemoteQuestion $question)
    {
        if (!$question->isDraft()) {
            return redirect()->route('admin.remote.questions.show', $question)
                ->with('error', 'لا يمكن تعديل سؤال بعد إرساله للمتسابقين.');
        }

        $question->update($this->validated($request));

        return redirect()->route('admin.remote.questions.index')
            ->with('status', 'تم تحديث السؤال.');
    }

    public function destroy(RemoteQuestion $question)
    {
        if (!$question->isDraft()) {
            return back()->with('error', 'يمكن حذف المسودات فقط.');
        }

        $question->delete();

        return redirect()->route('admin.remote.questions.index')
            ->with('status', 'تم حذف السؤال.');
    }

    public function show(RemoteQuestion $question)
    {
        $question->loadCount('answers');

        $distribution = RemoteAnswer::where('remote_question_id', $question->id)
            ->select('choice', DB::raw('COUNT(*) as total'))
            ->groupBy('choice')
            ->pluck('total', 'choice');

        $answers = RemoteAnswer::with('contestant.state')
            ->where('remote_question_id', $question->id)
            ->orderBy('created_at')
            ->paginate(50);

        return view('admin.remote.questions.show', compact('question', 'distribution', 'answers'));
    }

    /** إرسال السؤال للمتسابقين (بداية اليوم) */
    public function open(RemoteQuestion $question)
    {
        if (!$question->isDraft()) {
            return back()->with('error', 'هذا السؤال أُرسل مسبقاً.');
        }

        $current = RemoteQuestion::current();
        if ($current) {
            return redirect()->route('admin.remote.questions.index')
                ->with('error', 'يوجد سؤال مفتوح حالياً (#' . $current->id . '). أغلقه وأظهر نتيجته أولاً ثم أرسل السؤال الجديد.');
        }

        $question->update([
            'status' => RemoteQuestion::OPEN,
            'opened_at' => now(),
        ]);

        return redirect()->route('admin.remote.questions.index')
            ->with('status', 'تم إرسال السؤال للمتسابقين. لا تنسَ إغلاقه نهاية اليوم لإظهار النتائج.');
    }

    /** إغلاق السؤال يدوياً واحتساب النتائج (نهاية اليوم) */
    public function close(RemoteQuestion $question)
    {
        if (!$question->isOpen()) {
            return back()->with('error', 'السؤال ليس مفتوحاً.');
        }

        DB::transaction(function () use ($question) {
            $question->update([
                'status' => RemoteQuestion::CLOSED,
                'closed_at' => now(),
            ]);

            RemoteAnswer::where('remote_question_id', $question->id)
                ->where('choice', $question->ans)
                ->update(['is_correct' => true, 'points' => $question->points]);

            RemoteAnswer::where('remote_question_id', $question->id)
                ->where('choice', '!=', $question->ans)
                ->update(['is_correct' => false, 'points' => 0]);
        });

        RemoteLeaderboard::forget($question->opened_at);

        return redirect()->route('admin.remote.questions.show', $question)
            ->with('status', 'تم إغلاق السؤال واحتساب النتائج، وأصبحت النتيجة ظاهرة للمتسابقين.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'A' => ['required', 'string', 'max:255'],
            'B' => ['required', 'string', 'max:255'],
            'C' => ['nullable', 'string', 'max:255'],
            'D' => ['nullable', 'string', 'max:255'],
            'ans' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            'points' => ['required', 'integer', 'min:1', 'max:1000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ], [
            'content.required' => 'يرجى إدخال نص السؤال.',
            'A.required' => 'الخيار A مطلوب.',
            'B.required' => 'الخيار B مطلوب.',
            'ans.required' => 'يرجى تحديد الإجابة الصحيحة.',
            'points.required' => 'يرجى تحديد نقاط السؤال.',
        ]);

        if (blank($data[$data['ans']] ?? null)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'ans' => 'الإجابة الصحيحة تشير إلى خيار فارغ.',
            ]);
        }

        return $data;
    }
}
