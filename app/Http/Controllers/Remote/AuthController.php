<?php

namespace App\Http\Controllers\Remote;

use App\Http\Controllers\Controller;
use App\Models\RemoteContestant;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** أرقام الهواتف العُمانية: 8 أرقام تبدأ بـ 7 أو 9 */
    private const PHONE_REGEX = '/^[79]\d{7}$/';

    public function showRegister()
    {
        $states = State::orderBy('name')->get(['id', 'name'])
            ->unique(fn ($state) => trim($state->name))
            ->values();

        return view('remote.auth.register', compact('states'));
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => RemoteContestant::normalizePhone($request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'phone' => ['required', 'regex:' . self::PHONE_REGEX, Rule::unique('remote_contestants', 'phone')],
            'state_id' => ['required', 'integer', Rule::exists('states', 'id')],
            'agreed_terms' => ['accepted'],
        ], [
            'name.required' => 'يرجى إدخال الاسم.',
            'name.min' => 'يرجى إدخال الاسم بشكل صحيح.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'phone.regex' => 'رقم الهاتف يجب أن يكون رقماً عُمانياً من 8 أرقام يبدأ بـ 7 أو 9.',
            'phone.unique' => 'رقم الهاتف مسجّل مسبقاً، يمكنك تسجيل الدخول مباشرة.',
            'state_id.required' => 'يرجى اختيار الولاية.',
            'state_id.exists' => 'الولاية المختارة غير صحيحة.',
            'agreed_terms.accepted' => 'يجب الموافقة على سياسة جمع وحفظ البيانات لإتمام التسجيل.',
        ]);

        $contestant = RemoteContestant::create([
            'name' => trim($data['name']),
            'phone' => $data['phone'],
            'password' => $data['phone'], // كلمة المرور الافتراضية = رقم الهاتف
            'state_id' => $data['state_id'],
            'agreed_terms_at' => now(),
        ]);

        Cache::forget('home_stats');

        Auth::guard('contestant')->login($contestant, true);
        $request->session()->regenerate();

        return redirect()->route('remote.home')
            ->with('welcome', true);
    }

    public function showLogin()
    {
        return view('remote.auth.login');
    }

    public function login(Request $request)
    {
        $rawInput = trim(strtr((string) $request->input('phone'), [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]));

        $request->merge(['phone' => $rawInput]);

        $data = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
        ]);

        $normalizedPhone = RemoteContestant::normalizePhone($data['phone']);

        if ($normalizedPhone !== '' && Auth::guard('contestant')->attempt([
            'phone' => $normalizedPhone,
            'password' => $data['password'],
        ], true)) {
            $request->session()->regenerate();

            return redirect()->intended(route('remote.home'));
        }

        // إن أدخل المشرف بيانات حساب الإدارة في هذه الصفحة، وجّهه مباشرة للوحة الإدارة
        $isAdminAccount = User::whereIn('app', ['super-admin', 'attendance-admin', 'remote-admin'])
            ->where('phone', $rawInput)
            ->exists();

        if ($isAdminAccount && Auth::guard('web')->attempt([
            'phone' => $rawInput,
            'password' => $data['password'],
        ], true)) {
            $request->session()->regenerate();

            if (Auth::guard('web')->user()?->app === 'remote-admin') {
                return redirect()->route('admin.remote.questions.index');
            }

            return redirect()->route('admin.dashboard');
        }

        throw ValidationException::withMessages([
            'phone' => 'رقم الهاتف أو كلمة المرور غير صحيحة.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('contestant')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('remote.login');
    }
}
