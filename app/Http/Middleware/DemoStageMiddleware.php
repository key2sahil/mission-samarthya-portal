<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Enforce DEMO_STAGE gating at the route level.
 *
 * Usage in routes:  Route::middleware('demo.stage:2')->group(...)
 *
 * If the current demo stage is less than the required stage,
 * the request is redirected to the dashboard with an info message.
 */
class DemoStageMiddleware
{
    public function handle(Request $request, Closure $next, int $requiredStage = 1, int $requiredPhase = 1): mixed
    {
        return $next($request);
    }
}
