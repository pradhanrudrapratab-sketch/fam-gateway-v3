<?php

namespace App\Http\Controllers;

use App\Models\PaymentLink;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentLinkController extends Controller
{
    public function index(Request $request)
    {
        $links = PaymentLink::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return view('payment-links', compact('links'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:10000000'],
            'redirect_url' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        do {
            $slug = 'pay_' . Str::lower(Str::random(32));
        } while (PaymentLink::where('slug', $slug)->exists());

        PaymentLink::create([
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'amount' => number_format((float) $validated['amount'], 2, '.', ''),
            'status' => 'active',
            'redirect_url' => $validated['redirect_url'] ?? null,
        ]);

        return back()->with('success', 'Payment Link created successfully!');
    }

    public function toggle(Request $request, PaymentLink $paymentLink)
    {
        abort_unless($paymentLink->user_id === $request->user()->id, 403);

        $paymentLink->update([
            'status' => $paymentLink->status === 'active' ? 'disabled' : 'active',
        ]);

        return back()->with('success', $paymentLink->status === 'active'
            ? 'Payment Link activated.'
            : 'Payment Link disabled.');
    }

    public function destroy(Request $request, PaymentLink $paymentLink)
    {
        abort_unless($paymentLink->user_id === $request->user()->id, 403);

        $paymentLink->delete();

        return back()->with('success', 'Payment Link deleted successfully.');
    }
}
