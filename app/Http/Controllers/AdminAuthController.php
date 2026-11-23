<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    /**
     * Tentukan dashboard berdasarkan role aktif pengguna.
     */
    private function dashboardRoute(): string
    {
        $user = Auth::user();

        if ($user->roles()
            ->where('roles.code', 'super_admin')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists()) {
            return 'admin.dashboard';
        }

        if ($user->roles()
            ->where('roles.code', 'admin_hmi')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists()) {
            return 'admin.dashboard';
        }

        if ($user->roles()
            ->where('roles.code', 'admin_komisariat')
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists()) {
            return 'admin.commissariate.dashboard';
        }

        abort(403, 'Akun tidak memiliki role admin yang sesuai.');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute());
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($request->input('email'))
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (! Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        $user = Auth::user();

        if ($user->status !== 'active') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi administrator.',
            ]);
        }

        $hasActiveRole = $user->roles()
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if (! $hasActiveRole) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda belum memiliki hak akses admin.',
            ]);
        }

        $request->session()->regenerate();

        RateLimiter::clear($key);

        $user->last_login_at = now();
        $user->save();

        return redirect()->route($this->dashboardRoute());
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil keluar.');
    }
}
