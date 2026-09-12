<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Firebase\FirebaseTokenVerifier;
use App\Services\Membership\MembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class FirebaseAuthController extends Controller
{
    public function login(Request $request, FirebaseTokenVerifier $verifier, MembershipService $membership): JsonResponse
    {
        $request->validate(['id_token' => ['required', 'string', 'max:10000']]);

        try {
            $claims = $verifier->verify($request->string('id_token')->toString());
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Authentication failed.'], 401);
        }

        $uid = (string) ($claims['user_id'] ?? $claims['sub']);
        $email = strtolower((string) ($claims['email'] ?? ''));
        $name = trim((string) ($claims['name'] ?? ''));
        $picture = $claims['picture'] ?? null;

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['message' => 'Firebase account has no valid email.'], 422);
        }

        $user = User::where('firebase_uid', $uid)->first();
        if (!$user) {
            $user = User::where('email', $email)->first();
        }

        if ($user) {
            $updates = ['firebase_uid' => $uid];
            if ($name !== '' && $user->name !== $name) $updates['name'] = $name;
            if (is_string($picture) && filter_var($picture, FILTER_VALIDATE_URL)) $updates['avatar'] = $picture;
            if (($claims['email_verified'] ?? false) && !$user->email_verified_at) $updates['email_verified_at'] = now();
            $user->forceFill($updates)->save();
        } else {
            $user = User::create([
                'name' => $name !== '' ? $name : Str::before($email, '@'),
                'email' => $email,
                'firebase_uid' => $uid,
                'avatar' => is_string($picture) && filter_var($picture, FILTER_VALIDATE_URL) ? $picture : null,
                'email_verified_at' => ($claims['email_verified'] ?? false) ? now() : null,
                'password' => null,
            ]);
        }

        // Membership is initialized exactly once. Existing users keep their current lifecycle.
        if (!$user->trial_started_at && !$user->premium_started_at && !$user->premium_expires_at) {
            $membership->initializeTrial($user);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json(['ok' => true, 'redirect' => route('dashboard')]);
    }
}
