<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$allowedRoles
    ): Response {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        $hasAllowedRole = $user->roles()
            ->whereIn('roles.code', $allowedRoles)
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->exists();

        if (! $hasAllowedRole) {
            abort(
                403,
                'Role ditolak. User ID: ' . $user->id .
                    ' | Email: ' . $user->email .
                    ' | Role yang diminta: ' . implode(', ', $allowedRoles)
            );
        }

        return $next($request);
    }
}
