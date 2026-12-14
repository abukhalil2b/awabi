<?php

namespace App\Http\Controllers\Remote\Admin;

use App\Http\Controllers\Controller;
use App\Models\RemoteQuestion;
use App\Models\State;
use App\Services\RemoteLeaderboard;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        [$month, $stateId, $limit] = $this->filters($request);

        $board = RemoteLeaderboard::forMonth($month, $stateId);
        $rows = $limit ? $board->take($limit) : $board;

        [$start, $end] = RemoteLeaderboard::monthRange($month);
        $questionsCount = RemoteQuestion::where('status', RemoteQuestion::CLOSED)
            ->whereBetween('opened_at', [$start, $end])
            ->count();
        $openInMonth = RemoteQuestion::where('status', RemoteQuestion::OPEN)
            ->whereBetween('opened_at', [$start, $end])
            ->exists();

        $states = State::orderBy('name')->get(['id', 'name']);

        return view('admin.remote.leaderboard', compact(
            'rows', 'board', 'month', 'stateId', 'limit', 'states', 'questionsCount', 'openInMonth', 'start'
        ));
    }

    public function export(Request $request)
    {
        [$month, $stateId, $limit] = $this->filters($request);

        $board = RemoteLeaderboard::forMonth($month, $stateId);
        $rows = $limit ? $board->take($limit) : $board;

        $filename = 'remote-leaderboard-' . $month . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM لعرض العربية بشكل صحيح في Excel
            fputcsv($out, ['الترتيب', 'الاسم', 'الهاتف', 'الولاية', 'النقاط', 'الإجابات الصحيحة', 'عدد المشاركات']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->rank,
                    $row->name,
                    $row->phone,
                    trim((string) $row->state_name),
                    $row->total_points,
                    $row->correct_count,
                    $row->answered_count,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function raffle(Request $request)
    {
        [$month, $stateId] = $this->filters($request);

        $board = RemoteLeaderboard::forMonth($month, $stateId);
        $raffle = RemoteLeaderboard::raffle($board, 10);

        [$start, $end] = RemoteLeaderboard::monthRange($month);
        $questionsCount = RemoteQuestion::where('status', RemoteQuestion::CLOSED)
            ->whereBetween('opened_at', [$start, $end])
            ->count();
        $openInMonth = RemoteQuestion::where('status', RemoteQuestion::OPEN)
            ->whereBetween('opened_at', [$start, $end])
            ->exists();

        $states = State::orderBy('name')->get(['id', 'name']);

        return view('admin.remote.raffle', compact(
            'raffle', 'board', 'month', 'stateId', 'states', 'questionsCount', 'openInMonth', 'start'
        ));
    }

    private function filters(Request $request): array
    {
        $month = (string) $request->query('month', '');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = RemoteLeaderboard::currentMonth();
        }

        $stateId = $request->integer('state_id') ?: null;
        $limit = $request->has('limit') ? max(0, $request->integer('limit')) : 10;

        return [$month, $stateId, $limit];
    }
}
