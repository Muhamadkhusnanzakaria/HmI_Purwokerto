<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Pastikan pengguna sudah login.
        if (! $user) {
            return redirect()->route('admin.login');
        }

        // Pastikan akun masih aktif.
        if ($user->status !== 'active') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
                ]);
        }

        // Pastikan pengguna memiliki penugasan role yang masih aktif
        // dan belum dicabut.
        $hasActiveRole = $user->roles()
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if (! $hasActiveRole) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'email' => 'Akun Anda tidak memiliki hak akses admin yang aktif.',
                ]);
        }

        return $next($request);
    }
}
