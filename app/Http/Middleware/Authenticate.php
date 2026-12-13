<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // صفحات المسابقة عن بُعد لها صفحة دخول مستقلة
        if ($request->is('remote') || $request->is('remote/*')) {
            return route('remote.login');
        }

        return route('login');
    }
}
