<?php

namespace App\Services;

use App\Models\RemoteAnswer;
use App\Models\RemoteQuestion;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * الترتيب الشهري للمسابقة عن بُعد.
 *
 * قواعد الترتيب (بالأولوية):
 *  1. مجموع النقاط في الشهر (من الأسئلة المغلقة فقط).
 *  2. عدد الإجابات الصحيحة.
 *  3. مجموع زمن الاستجابة (الأسرع يتقدّم).
 *  4. أسبقية التسجيل.
 */
class RemoteLeaderboard
{
    public static function monthRange(string $month): array
    {
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        return [$start, $start->copy()->endOfMonth()];
    }

    public static function currentMonth(): string
    {
        return now()->format('Y-m');
    }

    public static function cacheKey(string $month): string
    {
        return 'remote_leaderboard_' . $month;
    }

    public static function forget(?Carbon $date = null): void
    {
        Cache::forget(self::cacheKey(($date ?? now())->format('Y-m')));
    }

    /**
     * @return Collection<int, object> مرتبة، مع حقل rank
     */
    public static function forMonth(string $month, ?int $stateId = null): Collection
    {
        [$start, $end] = self::monthRange($month);

        $rows = RemoteAnswer::query()
            ->join('remote_questions as q', 'q.id', '=', 'remote_answers.remote_question_id')
            ->join('remote_contestants as c', 'c.id', '=', 'remote_answers.remote_contestant_id')
            ->leftJoin('states as s', 's.id', '=', 'c.state_id')
            ->where('q.status', RemoteQuestion::CLOSED)
            ->whereBetween('q.opened_at', [$start, $end])
            ->when($stateId, fn ($query) => $query->where('c.state_id', $stateId))
            ->groupBy('c.id', 'c.name', 'c.phone', 'c.created_at', 's.name')
            ->selectRaw('c.id, c.name, c.phone, c.created_at, s.name as state_name,
                SUM(remote_answers.points) as total_points,
                SUM(CASE WHEN remote_answers.is_correct = 1 THEN 1 ELSE 0 END) as correct_count,
                COUNT(*) as answered_count,
                SUM(remote_answers.response_seconds) as total_seconds')
            ->orderByDesc('total_points')
            ->orderByDesc('correct_count')
            ->orderBy('total_seconds')
            ->orderBy('c.created_at')
            ->get();

        return $rows->values()->map(function ($row, $index) {
            $row->rank = $index + 1;
            $row->total_points = (int) $row->total_points;
            $row->correct_count = (int) $row->correct_count;
            $row->answered_count = (int) $row->answered_count;
            $row->total_seconds = (int) $row->total_seconds;

            return $row;
        });
    }

    /**
     * ترتيب ونقاط متسابق واحد في الشهر الحالي (مع تخزين مؤقت يُمسح عند إغلاق أي سؤال).
     */
    public static function standingFor(int $contestantId, ?string $month = null): array
    {
        $month = $month ?? self::currentMonth();

        $board = Cache::remember(self::cacheKey($month), now()->addMinutes(30), function () use ($month) {
            return self::forMonth($month)
                ->mapWithKeys(fn ($row) => [$row->id => [
                    'rank' => $row->rank,
                    'points' => $row->total_points,
                    'correct' => $row->correct_count,
                ]])
                ->all();
        });

        return [
            'rank' => $board[$contestantId]['rank'] ?? null,
            'points' => $board[$contestantId]['points'] ?? 0,
            'correct' => $board[$contestantId]['correct'] ?? 0,
            'total' => count($board),
        ];
    }
}
