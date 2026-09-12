<?php

namespace App\Http\Controllers;

use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    public function index(Request $request)
    {
        $webhooks = Webhook::where('user_id', $request->user()->id)->get();

        $logs = WebhookLog::whereHas('webhook', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->orderByDesc('created_at')->take(20)->get();

        return view('webhooks', compact('webhooks', 'logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => ['required', 'url', 'max:255'],
        ]);

        $url = trim((string) $request->input('url'));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if ($scheme === '' || $host === '' || !in_array($scheme, ['http', 'https'], true)) {
            return back()->withErrors(['url' => 'Webhook URL must use http:// or https://.'])->withInput();
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false && filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return back()->withErrors(['url' => 'Webhook URLs cannot target private or reserved IP addresses.'])->withInput();
        }

        // Signed secrets are confidential credentials. Never send them over plain
        // HTTP in production. Local development may still use HTTP endpoints.
        if (app()->environment('production') && $scheme !== 'https') {
            return back()->withErrors(['url' => 'Webhook URLs must use HTTPS in production.'])->withInput();
        }

        $blockedHosts = ['localhost', 'localhost.localdomain', 'ip6-localhost'];
        if (in_array($host, $blockedHosts, true)
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.local')) {
            return back()->withErrors(['url' => 'Webhook URLs cannot target local hostnames.'])->withInput();
        }

        $user = $request->user();

        if (Webhook::where('user_id', $user->id)->count() >= 5) {
            return back()->with('error', 'You can only have up to 5 webhooks.');
        }

        $secret = 'whsec_' . Str::random(48);

        Webhook::create([
            'user_id' => $user->id,
            'url' => $url,
            'secret' => $secret,
            'is_active' => true,
        ]);

        return back()
            ->with('success', 'Webhook endpoint added successfully. Copy the signing secret now; it will not be shown again.')
            ->with('new_webhook_secret', $secret);
    }

    public function destroy(Request $request, Webhook $webhook)
    {
        abort_unless($webhook->user_id === $request->user()->id, 403);

        $webhook->delete();
        return back()->with('success', 'Webhook deleted successfully.');
    }

    public function toggle(Request $request, Webhook $webhook)
    {
        abort_unless($webhook->user_id === $request->user()->id, 403);

        $webhook->update(['is_active' => !$webhook->is_active]);

        $status = $webhook->is_active ? 'resumed' : 'paused';
        return back()->with('success', "Webhook {$status} successfully.");
    }
}
