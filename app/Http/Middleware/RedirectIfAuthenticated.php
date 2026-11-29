<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                if ($user && (int) $user->trang_thai === 0) {
                    Auth::guard($guard)->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return $next($request);
                }

                if ($user && method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                    return redirect()->route('superadmin.dashboard');
                }

                if ($user && (int) $user->trang_thai === 2) {
                    return redirect()->route('hoso.index');
                }

                return redirect()->route('dashboard.index');
            }
        }

        return $next($request);
    }
}
