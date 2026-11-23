<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$allowedPermissions
    ): Response {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        $hasPermission = $user->roles()
            ->wherePivot('status', 'active')
            ->wherePivotNull('revoked_at')
            ->whereHas('permissions', function ($query) use ($allowedPermissions) {
                $query->whereIn('permissions.code', $allowedPermissions);
            })
            ->exists();

        if (! $hasPermission) {
            abort(403, 'Anda tidak memiliki izin untuk melakukan tindakan ini.');
        }

        return $next($request);
    }
}
