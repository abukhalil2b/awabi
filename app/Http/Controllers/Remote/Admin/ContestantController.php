<?php

namespace App\Http\Controllers\Remote\Admin;

use App\Http\Controllers\Controller;
use App\Models\RemoteContestant;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContestantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $stateId = $request->integer('state_id') ?: null;

        $contestants = RemoteContestant::with('state')
            ->withCount('answers')
            ->withSum('answers as total_points', 'points')
            ->when($search !== '', function ($query) use ($search) {
                $phone = RemoteContestant::normalizePhone($search);
                $query->where(function ($q) use ($search, $phone) {
                    $q->where('name', 'like', "%{$search}%");
                    if ($phone !== '') {
                        $q->orWhere('phone', 'like', "%{$phone}%");
                    }
                });
            })
            ->when($stateId, fn ($query) => $query->where('state_id', $stateId))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        $states = State::orderBy('name')->get(['id', 'name']);

        return view('admin.remote.contestants.index', compact('contestants', 'states', 'search', 'stateId'));
    }

    public function resetPassword(RemoteContestant $contestant)
    {
        $contestant->update([
            'password' => $contestant->phone,
            'password_changed' => false,
        ]);

        return back()->with('status', 'تمت إعادة كلمة مرور «' . $contestant->name . '» إلى رقم هاتفه.');
    }

    public function destroy(RemoteContestant $contestant)
    {
        $name = $contestant->name;
        $contestant->delete();
        Cache::forget('home_stats');

        return back()->with('status', 'تم حذف المتسابق «' . $name . '» وجميع إجاباته.');
    }
}
