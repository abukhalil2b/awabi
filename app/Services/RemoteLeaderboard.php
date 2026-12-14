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
 *  3. تساوي النقاط والإجابات الصحيحة يُحسم بالقرعة في لوحة الفائزين.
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
                COUNT(*) as answered_count')
            ->orderByDesc('total_points')
            ->orderByDesc('correct_count')
            ->orderBy('c.id')
            ->get();

        return $rows->values()->map(function ($row, $index) {
            $row->rank = $index + 1;
            $row->total_points = (int) $row->total_points;
            $row->correct_count = (int) $row->correct_count;
            $row->answered_count = (int) $row->answered_count;
            $row->masked_phone = self::maskPhone((string) $row->phone);

            return $row;
        });
    }

    public static function maskPhone(string $phone): string
    {
        $len = mb_strlen($phone);
        if ($len >= 6) {
            return mb_substr($phone, 0, 2) . str_repeat('*', $len - 4) . mb_substr($phone, -2);
        }
        if ($len >= 4) {
            return mb_substr($phone, 0, 1) . str_repeat('*', $len - 2) . mb_substr($phone, -1);
        }

        return str_repeat('*', $len);
    }

    /**
     * تقسيم المتصدرين لنظام القرعة (10 فائزين):
     * نأخذ من الأعلى ترتيباً، فإذا كفى مستوى النقاط دون زيادة يتأهلون مباشرة،
     * وإذا زاد عدد المتعادلين في مستوى عن المقاعد المتبقية يدخل هذا المستوى وحده القرعة.
     *
     * @return array{confirmed: Collection, pool: Collection, slots: int, start_rank: int, pool_points: ?int, pool_correct: ?int}
     */
    public static function raffle(Collection $board, int $target = 10): array
    {
        $eligible = $board
            ->filter(fn ($row) => $row->total_points > 0)
            ->unique('id')
            ->values();

        $confirmed = collect();
        $pool = collect();
        $seenIds = [];
        $slots = 0;
        $poolPoints = null;
        $poolCorrect = null;
        $remaining = $target;

        $tiers = $eligible->groupBy(fn ($row) => $row->total_points);

        foreach ($tiers as $tierMembers) {
            if ($remaining <= 0) {
                break;
            }

            $uniqueTier = $tierMembers
                ->reject(fn ($row) => isset($seenIds[$row->id]))
                ->unique('id')
                ->values();

            $count = $uniqueTier->count();
            if ($count === 0) {
                continue;
            }

            if ($count <= $remaining) {
                foreach ($uniqueTier as $member) {
                    $seenIds[$member->id] = true;
                }
                $confirmed = $confirmed->concat($uniqueTier);
                $remaining -= $count;
            } else {
                $pool = $uniqueTier->values();
                $slots = $remaining;
                $first = $uniqueTier->first();
                $poolPoints = $first->total_points;
                $poolCorrect = $first->correct_count;
                break;
            }
        }

        return [
            'confirmed' => $confirmed->values(),
            'pool' => $pool->values(),
            'slots' => $slots,
            'start_rank' => $confirmed->count() + 1,
            'pool_points' => $poolPoints,
            'pool_correct' => $poolCorrect,
        ];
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
