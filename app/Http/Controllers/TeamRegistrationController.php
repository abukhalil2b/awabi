<?php

namespace App\Http\Controllers;

use App\Models\TeamRegistration;
use Illuminate\Http\Request;

class TeamRegistrationController extends Controller
{
    private function announcementPath(): string
    {
        return storage_path('app/join_announcement.txt');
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

        return view('team_registration.create', compact('confirmedTeam', 'announcement'));
    }

    public function store(Request $request)
    {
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

        return view('admin.team_registrations.index', compact('registrations', 'announcement'));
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

        return back()->with('status', 'تم حذف تسجيل الفريق بنجاح.');
    }
}
