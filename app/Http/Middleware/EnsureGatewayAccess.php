<?php

namespace App\Http\Middleware;

use App\Services\Membership\MembershipService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGatewayAccess
{
    public function handle(Request $request, Closure $next, MembershipService $membership): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($membership->hasGatewayAccess($user)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Premium membership or an active free trial is required to use this gateway.',
                'code' => 'MEMBERSHIP_REQUIRED',
            ], 403);
        }

        return redirect()->route('subscription')->with('membership_locked', true);
    }
}
