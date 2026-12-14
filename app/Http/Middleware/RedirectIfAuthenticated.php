<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        

        foreach ($guards as $guard) {

            if ($guard === 'contestant') {
                if (Auth::guard('contestant')->check()) {
                    return redirect()->route('remote.home');
                }

                continue;
            }

            if (Auth::guard($guard)->check()) {

                $userApp = $request->user()->app;
                
                if ($userApp  == 'super-admin' || $userApp  == 'attendance-admin') {

                    return redirect()->intended(RouteServiceProvider::ADMIN_HOME);
            
                } elseif ($userApp == 'remote-admin') {

                    return redirect()->intended(route('admin.remote.questions.index'));

                } elseif ($userApp  == 'attendance') {

                    return redirect()->intended(RouteServiceProvider::ATTENDANCE_HOME);
                }
            }
        }

        return $next($request);
    }
}
