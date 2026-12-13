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
        $question->update(['status' => 'open']);

        return view('attendance.question.show', compact('question'));
    }

    public function close(Question $question)
    {
        $question->update(['status' => 'close']);
        return response()->json([
            'status' => 'close',
        ]);
    }

    public function edit(Question $question)
    {
        return view('admin.attendance.question.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $fields = $request->validate([
            'content' => 'required',
            'A' => 'required',
            'B' => 'required',
            'C' => 'required',
            'D' => 'required',
            'ans' => 'required',
            'status' => 'required'
        ]);

        $question->update($fields);

        return back();
    }

    public function archive(Question $question)
    {
        $question->update(['status' => 'archive']);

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
        $question->update(['status' => 'ready']);

        return back()->with('status', 'تمت استعادة السؤال بنجاح');
    }
}
