<?php

namespace App\Http\Middleware;

use App\Models\ApiUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(\S+)$/i', trim($authHeader), $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Bearer token missing.',
            ], 401);
        }

        $presentedKey = $matches[1];
        $keyHash = hash('sha256', $presentedKey);

        // Phase 11 stores only a SHA-256 digest for newly-created keys. The
        // fallback keeps pre-Phase-11/test records working until migrated.
        $apiUser = ApiUser::query()->where('api_key', $keyHash)->with('user')->first();
        if (!$apiUser) {
            $apiUser = ApiUser::query()->where('api_key', $presentedKey)->with('user')->first();
            if ($apiUser) {
                $apiUser->forceFill([
                    'api_key_last4' => substr($presentedKey, -4),
                    'api_key' => $keyHash,
                ])->saveQuietly();
            }
        }

        if (!$apiUser || $apiUser->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or suspended API key.',
            ], 401);
        }

        if ($apiUser->expires_at && $apiUser->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'API key has expired.',
            ], 401);
        }

        $request->attributes->set('api_user', $apiUser);
        $request->setUserResolver(fn () => $apiUser->user);

        return $next($request);
    }
}
