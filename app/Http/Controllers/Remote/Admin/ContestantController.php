<?php

namespace App\Http\Controllers\Remote\Admin;

use App\Http\Controllers\Controller;
use App\Models\RemoteAnswer;
use App\Models\RemoteContestant;
use App\Models\RemoteQuestion;
use App\Models\State;
use App\Services\RemoteLeaderboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
        $this->clearLeaderboardCaches();

        return back()->with('status', 'تم حذف المتسابق «' . $name . '» وجميع إجاباته.');
    }

    /**
     * تصفير جميع إجابات ونقاط المتسابقين مع الإبقاء على المتسابقين والأسئلة (للإدارة العليا فقط).
     */
    public function resetScores(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        DB::transaction(function () {
            RemoteAnswer::query()->delete();
        });

        $this->clearLeaderboardCaches();

        return back()->with('status', 'تم تصفير جميع الإجابات والنقاط بنجاح، مع الإبقاء على المتسابقين والأسئلة كما هي.');
    }

    /**
     * حذف جميع المتسابقين وإجاباتهم مع الإبقاء على الأسئلة (للإدارة العليا فقط).
     */
    public function destroyAll(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        DB::transaction(function () {
            RemoteAnswer::query()->delete();
            RemoteContestant::query()->delete();
        });

        $this->clearLeaderboardCaches();

        return back()->with('status', 'تم حذف جميع المتسابقين وإجاباتهم بنجاح، مع الإبقاء على الأسئلة.');
    }

    private function authorizeSuperAdmin(Request $request): void
    {
        $user = $request->user('web');
        if (!$user || ($user->id !== 1 && $user->app !== 'super-admin')) {
            abort(403, 'هذا الإجراء متاح للإدارة العليا للنظام فقط.');
        }
    }

    private function clearLeaderboardCaches(): void
    {
        Cache::forget('home_stats');
        RemoteLeaderboard::forget();

        RemoteQuestion::whereNotNull('opened_at')
            ->pluck('opened_at')
            ->map(fn ($dt) => $dt->format('Y-m'))
            ->unique()
            ->each(fn ($month) => Cache::forget(RemoteLeaderboard::cacheKey($month)));
    }
}
