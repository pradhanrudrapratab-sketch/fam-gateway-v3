<?php

namespace App\Http\Controllers;

use App\Models\ApiUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $apiUser = ApiUser::where('user_id', $request->user()->id)->first();
        return view('integrations', compact('apiUser'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gmail_user' => 'required|email',
            'gmail_pass' => 'required|string',
            'fampay_upi' => 'nullable|string|max:100',
        ]);

        $user = $request->user();

        if (ApiUser::where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You already have an active API configuration. Please delete it first.');
        }

        $gmailUser = strtolower(trim($request->gmail_user));
        $gmailPass = str_replace([' ', "\xc2\xa0"], '', trim($request->gmail_pass));

        if (!function_exists('imap_open')) {
            return back()->with('error', 'PHP IMAP extension is missing on the server.');
        }

        // TLS certificate validation is enabled. Never use /novalidate-cert.
        $server = '{imap.gmail.com:993/imap/ssl}INBOX';
        $inbox = @imap_open($server, $gmailUser, $gmailPass, 0, 1, [
            'DISABLE_AUTHENTICATOR' => 'GSSAPI',
        ]);

        if (!$inbox) {
            Log::warning('Gmail IMAP credential validation failed', ['user_id' => $user->id]);
            return back()->with('error', 'Gmail login failed. Please verify the App Password and IMAP access.');
        }
        @imap_close($inbox);

        $apiKey = 'FAM_LIVE_sk_' . Str::random(32);

        // ApiUser::gmail_pass uses Laravel's encrypted cast, so the database
        // receives ciphertext rather than the Gmail App Password plaintext.
        ApiUser::create([
            'user_id' => $user->id,
            'api_key' => hash('sha256', $apiKey),
            'api_key_last4' => substr($apiKey, -4),
            'gmail_user' => $gmailUser,
            'gmail_pass' => $gmailPass,
            'fampay_upi' => $request->fampay_upi,
            'expires_at' => now()->addDays(30),
        ]);

        return back()->with('success', 'IMAP Configuration successful. Your API key was generated. Copy it now; it will not be shown again.')
            ->with('new_api_key', $apiKey);
    }

    public function rotate(Request $request)
    {
        $apiUser = ApiUser::where('user_id', $request->user()->id)->first();
        if (!$apiUser) {
            return back()->with('error', 'No active API configuration found.');
        }

        $apiKey = 'FAM_LIVE_sk_' . Str::random(32);
        $apiUser->forceFill([
            'api_key' => hash('sha256', $apiKey),
            'api_key_last4' => substr($apiKey, -4),
        ])->save();

        return back()->with('success', 'API key rotated. The previous key is now invalid.')
            ->with('new_api_key', $apiKey);
    }

    public function destroy(Request $request)
    {
        ApiUser::where('user_id', $request->user()->id)->delete();
        return back()->with('success', 'API Key and IMAP Configuration deleted successfully.');
    }
}
