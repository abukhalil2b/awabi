<?php

namespace App\Http\Controllers;

use App\Models\RemoteContestant;
use App\Models\RemoteQuestion;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke()
    {
        // مستخدمو المسابقة الحضورية والإدارة يُوجَّهون للوحاتهم كما كان سابقاً
        if ($user = auth('web')->user()) {
            return match ($user->app) {
                'attendance' => redirect()->route('attendance_dashboard'),
                'attendance-admin', 'super-admin' => redirect()->route('admin.dashboard'),
                default => view('home', $this->data()),
            };
        }

        return view('home', $this->data());
    }

    private function data(): array
    {
        $stats = Cache::remember('home_stats', now()->addMinutes(10), fn () => [
            'contestants' => RemoteContestant::count(),
            'questions' => RemoteQuestion::where('status', RemoteQuestion::CLOSED)->count(),
            'states' => RemoteContestant::whereNotNull('state_id')->distinct()->count('state_id'),
        ]);

        $now = now();
        $monthEnd = $now->copy()->endOfMonth();

        return [
            'stats' => $stats,
            'openQuestion' => RemoteQuestion::current(),
            'contestant' => auth('contestant')->user(),
            'daysLeft' => (int) $now->copy()->startOfDay()->diffInDays($monthEnd->copy()->startOfDay()),
            'monthProgress' => (int) round($now->day * 100 / $now->daysInMonth),
            'monthEndIso' => $monthEnd->toIso8601String(),
            'monthName' => $now->locale('ar')->translatedFormat('F'),
        ];
    }
}
