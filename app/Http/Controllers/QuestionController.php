<?php

namespace App\Http\Controllers;

use App\Models\Cate;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Cate $cate)
    {
        $questions = Question::where('cate_id', $cate->id)
        ->whereNot('status','archive')
        ->get();

        return view('attendance.question.index', compact('questions', 'cate'));
    }

    public function create(Cate $cate)
    {
        $questions = Question::where('cate_id', $cate->id)
            ->whereNot('status', 'archive')
            ->orderby('status', 'desc')
            ->get();

        return view('admin.attendance.question.create', compact('cate', 'questions'));
    }

    public function store(Request $request, Cate $cate)
    {
        $fields = $request->validate([
            'content' => ['required', 'string'],
            'A' => ['required', 'string'],
            'B' => ['required', 'string'],
            'C' => ['required', 'string'],
            'D' => ['required', 'string'],
            'ans' => ['required', 'in:A,B,C,D'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        $question = Question::create([
            'content' => $fields['content'],
            'A' => $fields['A'],
            'B' => $fields['B'],
            'C' => $fields['C'],
            'D' => $fields['D'],
            'ans' => $fields['ans'],
            'duration' => $fields['duration'],
            'cate_id' => $cate->id,
        ]);

        return response()->json([
            'status' => true,
            'question' => $question,
        ]);
    }

    public function show(Question $question)
    {
        // إغلاق أي سؤال آخر ظل مفتوحاً سهواً
        Question::where('status', 'open')
            ->where('id', '!=', $question->id)
            ->update([
                'status' => 'close',
                'closes_at' => null,
                'paused_remaining' => null,
            ]);

        $duration = max(1, (int) ($question->duration ?: 30));

        $question->update([
            'status' => 'open',
            'closes_at' => now()->addSeconds($duration),
            'paused_remaining' => null,
        ]);

        return view('attendance.question.show', compact('question'));
    }

    public function pause(Request $request, Question $question)
    {
        $data = $request->validate([
            'paused' => ['required', 'boolean'],
            'remaining' => ['required', 'integer', 'min:0'],
        ]);

        if ($question->closeIfExpired()) {
            return response()->json([
                'status' => 'close',
                'remaining' => 0,
            ]);
        }

        $maxDuration = max(1, (int) ($question->duration ?: 30));

        if ($data['paused']) {
            $remaining = max(1, min($maxDuration, (int) $data['remaining']));
            $question->update([
                'paused_remaining' => $remaining,
                'closes_at' => null,
            ]);
        } else {
            $remaining = $question->paused_remaining ?: max(1, min($maxDuration, (int) $data['remaining']));
            $question->update([
                'closes_at' => now()->addSeconds($remaining),
                'paused_remaining' => null,
            ]);
        }

        return response()->json([
            'status' => 'open',
            'paused' => (bool) $data['paused'],
            'remaining' => $remaining,
        ]);
    }

    public function close(Question $question)
    {
        $question->update([
            'status' => 'close',
            'closes_at' => now(),
            'paused_remaining' => null,
        ]);

        return response()->json([
            'status' => 'close',
        ]);
    }

    public function edit(Question $question)
    {
        $cates = Cate::where('app', 'attendance')->get();

        return view('admin.attendance.question.edit', compact('question', 'cates'));
    }

    public function update(Request $request, Question $question)
    {
        $fields = $request->validate([
            'content' => ['required', 'string'],
            'A' => ['required', 'string'],
            'B' => ['required', 'string'],
            'C' => ['required', 'string'],
            'D' => ['required', 'string'],
            'ans' => ['required', 'in:A,B,C,D'],
            'status' => ['required', 'in:close,open,ready,archive'],
            'cate_id' => ['nullable', 'integer', 'exists:cates,id'],
        ]);

        if ($fields['status'] === 'open') {
            $fields['closes_at'] = now()->addSeconds(max(1, (int) ($question->duration ?: 30)));
            $fields['paused_remaining'] = null;
        } else {
            $fields['closes_at'] = null;
            $fields['paused_remaining'] = null;
        }

        $question->update($fields);

        return back();
    }

    public function archive(Question $question)
    {
        $question->update([
            'status' => 'archive',
            'closes_at' => null,
            'paused_remaining' => null,
        ]);

        return back();
    }

    public function archiveIndex()
    {
        $questions = Question::where('status', 'archive')
            ->with('cate')
            ->latest('id')
            ->get();

        return view('questions_archive', compact('questions'));
    }

    public function restore(Question $question)
    {
        $question->update([
            'status' => 'ready',
            'closes_at' => null,
            'paused_remaining' => null,
        ]);

        return back()->with('status', 'تمت استعادة السؤال بنجاح');
    }
}
