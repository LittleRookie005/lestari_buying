<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Simple role-checking middleware.
 *
 * Usage in routes:
 *   ->middleware('role:warehouse')
 *   ->middleware('role:ga-asset')
 *   ->middleware('role:warehouse,ga-asset')   // either role
 *
 * Assumes User model has a `role` attribute (string or enum).
 * Adjust hasRole() if you use Spatie or a pivot-based system.
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        // ── Adapt this block to your auth system ──
        // Option A: single `role` column on users table
        if (method_exists($user, 'hasRole')) {
            // Spatie or custom hasRole
            if (!$user->hasRole($roles)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }
        } else {
            // Fallback: check $user->role against allowed roles
            if (!in_array($user->role, $roles, true)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }
        }

        return $next($request);
    }
}
