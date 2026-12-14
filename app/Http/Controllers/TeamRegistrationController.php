<?php

namespace App\Http\Controllers;

use App\Models\TeamRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TeamRegistrationController extends Controller
{
    private function announcementPath(): string
    {
        return storage_path('app/join_announcement.txt');
    }

    private static function registrationStatusPath(): string
    {
        return storage_path('app/join_registration_open.txt');
    }

    public static function isRegistrationOpen(): bool
    {
        $path = self::registrationStatusPath();
        if (!file_exists($path)) {
            return true;
        }

        return trim((string) file_get_contents($path)) !== '0';
    }

    private function getAnnouncement(): string
    {
        $path = $this->announcementPath();
        return file_exists($path) ? trim((string) file_get_contents($path)) : '';
    }

    public function create(Request $request)
    {
        $confirmedTeam = null;
        if ($request->session()->has('registered_team_id')) {
            $confirmedTeam = TeamRegistration::find($request->session()->get('registered_team_id'));
        }

        $announcement = $this->getAnnouncement();
        $registrationOpen = self::isRegistrationOpen();
        $teamsCount = TeamRegistration::count();

        return view('team_registration.create', compact('confirmedTeam', 'announcement', 'registrationOpen', 'teamsCount'));
    }

    public function store(Request $request)
    {
        if (!self::isRegistrationOpen()) {
            return redirect()
                ->route('team.register.create')
                ->with('closed_error', 'عذراً، باب تسجيل الفرق مغلق حالياً من قِبل الإدارة.');
        }
        $data = $request->validate([
            'leader_name' => ['required', 'string', 'max:255'],
            'leader_phone' => ['required', 'string', 'min:8', 'max:20'],
            'leader_age' => ['required', 'integer', 'min:10', 'max:99'],
            'member_1' => ['required', 'string', 'max:255'],
            'member_2' => ['required', 'string', 'max:255'],
            'member_3' => ['nullable', 'string', 'max:255'],
            'agreed_terms' => ['accepted'],
        ], [
            'leader_name.required' => 'يرجى إدخال اسم رئيس الفريق.',
            'leader_phone.required' => 'يرجى إدخال رقم هاتف رئيس الفريق.',
            'leader_phone.min' => 'رقم الهاتف غير مكتمل.',
            'leader_age.required' => 'يرجى إدخال العمر.',
            'leader_age.integer' => 'يجب أن يكون العمر رقماً صحيحاً.',
            'leader_age.min' => 'العمر المدخل غير صحيح.',
            'member_1.required' => 'يرجى إدخال اسم العضو الأول.',
            'member_2.required' => 'يرجى إدخال اسم العضو الثاني.',
            'agreed_terms.accepted' => 'يجب الموافقة على شروط المسابقة وسياسة حفظ وجمع البيانات قبل الحفظ.',
        ]);

        $registration = TeamRegistration::create([
            'leader_name' => trim($data['leader_name']),
            'leader_phone' => trim($data['leader_phone']),
            'leader_age' => (int) $data['leader_age'],
            'member_1' => trim($data['member_1']),
            'member_2' => trim($data['member_2']),
            'member_3' => !empty($data['member_3']) ? trim($data['member_3']) : null,
            'agreed_terms' => true,
            'agreed_at' => now(),
        ]);

        Cache::forget('home_stats');

        return redirect()
            ->route('team.register.create')
            ->with('registered_team_id', $registration->id);
    }

    public function adminIndex(Request $request)
    {
        if (!in_array($request->user()->app, ['super-admin', 'attendance-admin']) && $request->user()->id !== 1) {
            abort(403);
        }

        $registrations = TeamRegistration::latest('id')->get();
        $announcement = $this->getAnnouncement();
        $registrationOpen = self::isRegistrationOpen();

        return view('admin.team_registrations.index', compact('registrations', 'announcement', 'registrationOpen'));
    }

    public function toggleStatus(Request $request)
    {
        if (!in_array($request->user()->app, ['super-admin', 'attendance-admin']) && $request->user()->id !== 1) {
            abort(403);
        }

        $newState = !self::isRegistrationOpen();
        file_put_contents(self::registrationStatusPath(), $newState ? '1' : '0');
        Cache::forget('home_stats');

        return back()->with('status', $newState ? 'تم فتح باب تسجيل الفرق بنجاح.' : 'تم إغلاق باب تسجيل الفرق بنجاح.');
    }

    public function updateAnnouncement(Request $request)
    {
        if (!in_array($request->user()->app, ['super-admin', 'attendance-admin']) && $request->user()->id !== 1) {
            abort(403);
        }

        $text = trim((string) $request->input('announcement', ''));
        file_put_contents($this->announcementPath(), $text);

        return back()->with('status', 'تم حفظ نص الإعلان بنجاح.');
    }

    public function destroy(Request $request, TeamRegistration $teamRegistration)
    {
        if (!in_array($request->user()->app, ['super-admin', 'attendance-admin']) && $request->user()->id !== 1) {
            abort(403);
        }

        $teamRegistration->delete();
        Cache::forget('home_stats');

        return back()->with('status', 'تم حذف تسجيل الفريق بنجاح.');
    }
}
