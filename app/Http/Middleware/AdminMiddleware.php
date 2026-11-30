<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Please login to access the admin panel.');
        }

        $user = Auth::user();

        // If specific roles passed, check them
        if (!empty($roles)) {
            if (!$user->hasRole($roles)) {
                abort(403, 'Unauthorized access to this resource.');
            }
        } else {
            // Default: must be superadmin, admin, or editor
            if (!in_array($user->role, ['superadmin', 'admin', 'editor'])) {
                abort(403, 'Unauthorized access to admin area.');
            }
        }

        return $next($request);
    }
}
