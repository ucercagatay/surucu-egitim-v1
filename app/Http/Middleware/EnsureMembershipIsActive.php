<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Logs out users who may no longer use the site: students whose membership has
 * expired, and anyone whose driving school is deactivated or past its licence.
 * A null membership_expires_at means the membership has no end date.
 */
class EnsureMembershipIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $message = $user?->accessBlockReason();

        if ($message === null) {
            return $next($request);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json(['message' => $message], 403);
        }

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
