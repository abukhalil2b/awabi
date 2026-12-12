<?php

namespace App\Http\Controllers;

use App\Models\Cate;
use App\Models\Question;
use Illuminate\Http\Request;

class CateController extends Controller
{
    public function index()
    {
        $cates = Cate::where('app','attendance')
        ->where('status','active')
        ->get();

        return view('attendance.cate.index',compact('cates'));
    }

    public function create()
    {
        $cates = Cate::where('app','attendance')
        ->with('questions')
        ->get();

        $questions = Question::where(['status'=>'open'])->get();

        return view('admin.attendance.cate.create',compact('cates','questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Cate::create([
            'title' => $request->title,
            'app' => 'attendance',
            'status' => 'active',
        ]);

        return back();
    }

    public function update(Request $request, Cate $cate)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        $cate->update(['title' => $data['title']]);

        return response()->json([
            'status' => true,
            'title' => $cate->title,
        ]);
    }

    public function toggleStatus(Request $request, Cate $cate)
    {
        $newStatus = $cate->status === 'disable' ? 'active' : 'disable';
        $cate->status = $newStatus;
        $cate->save();

        return response()->json([
            'status' => true,
            'cate_status' => $cate->status,
        ]);
    }
}
