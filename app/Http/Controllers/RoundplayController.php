<?php

namespace App\Http\Controllers;

use App\Models\Roundplay;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoundplayController extends Controller
{
    public function create()
    {
        $roundplays = Roundplay::withCount('users')->get();

        return view('admin.attendance.roundplay.create', compact('roundplays'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $roundplay = Roundplay::create([
            'title' => $data['title'],
            'status' => 'disable',
        ]);

        return response()->json([
            'status' => true,
            'roundplay' => [
                'id' => $roundplay->id,
                'title' => $roundplay->title,
                'status' => $roundplay->status,
                'status_label' => __($roundplay->status),
                'users_count' => 0,
                'show_url' => route('admin.attendance.roundplay.show', $roundplay->id),
                'users_url' => route('admin.attendance.user_roundplay', $roundplay->id),
            ],
        ]);
    }

    public function show(Roundplay $roundplay)
    {
        $roundplay = Roundplay::where('id', $roundplay->id)
            ->with('users')
            ->with('answers')
            ->first();

        $users = $roundplay->users;
        $answersCount = DB::table('answers')->where('roundplay_id', $roundplay->id)->count();
        $usersCount = DB::table('user_roundplay')->where('roundplay_id', $roundplay->id)->count();

        return view('admin.attendance.roundplay.show', compact('roundplay', 'users', 'answersCount', 'usersCount'));
    }

    public function update(Request $request, Roundplay $roundplay)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $roundplay->title = $data['title'];
        $roundplay->save();

        return response()->json([
            'status' => true,
            'title' => $roundplay->title,
        ]);
    }

    public function activate(Roundplay $roundplay)
    {
        Roundplay::where('status', 'active')->update(['status' => 'disable']);

        $roundplay->status = 'active';
        $roundplay->save();

        return response()->json([
            'status' => true,
            'roundplay_status' => $roundplay->status,
        ]);
    }

    public function deleteAnswers(Roundplay $roundplay)
    {
        DB::table('answers')->where('roundplay_id', $roundplay->id)->delete();

        $answersCount = DB::table('answers')->where('roundplay_id', $roundplay->id)->count();

        return response()->json([
            'status' => true,
            'answersCount' => $answersCount,
        ]);
    }

    public function deleteUsers(Roundplay $roundplay)
    {
        DB::table('user_roundplay')->where('roundplay_id', $roundplay->id)->delete();

        $usersCount = DB::table('user_roundplay')->where('roundplay_id', $roundplay->id)->count();

        return response()->json([
            'status' => true,
            'usersCount' => $usersCount,
        ]);
    }

    public function userRoundplay(Roundplay $roundplay)
    {
        $users = User::where('app', 'attendance')->get();
        $assignedIds = $roundplay->users()->pluck('users.id')->toArray();

        return view('admin.attendance.user_roundplay', compact('roundplay', 'users', 'assignedIds'));
    }

    public function toggleUser(Request $request, Roundplay $roundplay)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $userId = $data['user_id'];
        $subscribed = $roundplay->users()->where('user_id', $userId)->exists();

        if ($subscribed) {
            $roundplay->users()->detach($userId);
            $attached = false;
        } else {
            $roundplay->users()->attach($userId);
            $attached = true;
        }

        return response()->json([
            'status' => true,
            'attached' => $attached,
        ]);
    }

    public function roundplayResult()
    {
        $roundplay = Roundplay::orderby('id', 'desc')
            ->where('status', 'active')
            ->first();

        if (!$roundplay) {
            abort(403, 'لايوجد جولة مفعلة');
        }

        $roundplayUsers = $roundplay->users()->orderby('mark', 'DESC')->get();
        // return $roundplayUsers;
        return view('attendance.roundplay.result', compact('roundplay', 'roundplayUsers'));
    }


    public function updateMark(Request $request)
    {
        $request->validate([
            'roundplay_id' => ['required', 'exists:roundplays,id'],
            'user_id' => ['required', 'exists:users,id'],
            'mark' => ['nullable', 'integer', 'min:0'],
        ]);

        $roundplay = Roundplay::findOrFail($request->roundplay_id);

        // Ensure user belongs to this roundplay
        $exists = $roundplay->users()
            ->where('user_id', $request->user_id)
            ->exists();

        if (!$exists) {
            return response()->json([
                'status' => false,
                'message' => 'User not in this round'
            ], 422);
        }

        $roundplay->users()->updateExistingPivot(
            $request->user_id,
            ['mark' => $request->mark ?? 0]
        );

        return response()->json([
            'status' => true,
            'message' => 'updated'
        ]);
    }
}
