<?php

namespace App\Http\Controllers;

use App\Models\RemoteContestant;
use App\Models\RemoteQuestion;
use App\Models\TeamRegistration;
use Carbon\Carbon;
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
                'remote-admin' => redirect()->route('admin.remote.questions.index'),
                default => view('home', $this->data()),
            };
        }

        return view('home', $this->data());
    }

    private function data(): array
    {
        $stats = Cache::remember('home_stats', now()->addMinutes(10), fn () => [
            'contestants' => RemoteContestant::count(),
            'teams' => TeamRegistration::count(),
            'questions' => RemoteQuestion::where('status', RemoteQuestion::CLOSED)->count(),
            'states' => RemoteContestant::whereNotNull('state_id')->distinct()->count('state_id'),
        ]);

        $now = now();
        $seasonAnnounce = Carbon::create(2026, 12, 1, 0, 0, 0, config('app.timezone'));
        $ramadanStart = Carbon::create(2027, 2, 8, 0, 0, 0, config('app.timezone'));
        $ramadanEnd = Carbon::create(2027, 3, 10, 0, 0, 0, config('app.timezone'));

        if ($now->lt($ramadanStart)) {
            $target = $ramadanStart;
            $countdownLabel = 'على انطلاق مسابقتي رمضان (المتوقع الإثنين 8 فبراير)';
            $totalSpan = max(1, $seasonAnnounce->diffInSeconds($ramadanStart));
            $elapsed = max(0, $seasonAnnounce->diffInSeconds($now, false));
            $countdownProgress = (int) min(100, max(5, round($elapsed * 100 / $totalSpan)));
        } elseif ($now->lt($ramadanEnd)) {
            $target = $ramadanEnd;
            $countdownLabel = 'على ختام شهر رمضان وإعلان الفائزين';
            $totalSpan = max(1, $ramadanStart->diffInSeconds($ramadanEnd));
            $elapsed = max(0, $ramadanStart->diffInSeconds($now));
            $countdownProgress = (int) min(100, max(5, round($elapsed * 100 / $totalSpan)));
        } else {
            $target = $ramadanEnd;
            $countdownLabel = 'انتهى الموسم الرمضاني — تقبّل الله طاعاتكم';
            $countdownProgress = 100;
        }

        return [
            'stats' => $stats,
            'registrationOpen' => TeamRegistrationController::isRegistrationOpen(),
            'openQuestion' => RemoteQuestion::current(),
            'contestant' => auth('contestant')->user(),
            'daysLeft' => max(0, (int) $now->copy()->startOfDay()->diffInDays($target->copy()->startOfDay(), false)),
            'countdownProgress' => $countdownProgress,
            'countdownTargetIso' => $target->toIso8601String(),
            'countdownLabel' => $countdownLabel,
        ];
    }
}
