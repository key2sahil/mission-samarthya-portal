<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Only applies to Center Coordinators
        if ($user->isCenterCoordinator() && ! $user->profile_completed) {
            // Allow access to profile completion and logout routes
            if (! $request->routeIs('profile.*') && ! $request->routeIs('logout')) {
                return redirect()->route('profile.complete')
                    ->with('warning', 'Please complete your profile before accessing the portal.');
            }
        }

        return $next($request);
    }
}
